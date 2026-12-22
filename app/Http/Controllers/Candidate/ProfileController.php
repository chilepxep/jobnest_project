<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\District;
use App\Models\Industry;
use App\Models\Province;
use App\Models\User;
use App\Models\CandidateEducation;
use App\Models\CandidateExperience;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->role !== 'candidate') {
            abort(403, 'Chỉ tài khoản Người tìm việc mới có quyền truy cập trang này.');
        }

        $candidate = Candidate::firstOrCreate(
            ['user_id' => $user->id],
            [
                'ho_ten'              => explode('@', $user->email)[0],
                'trang_thai_tim_viec' => 'dang_tim_viec',
            ]
        );

        $candidate->load([
            'user',
            'industries:id',
            'skills:id,ten_ky_nang',
            'experiences',
            'educations',
        ])->loadCount(['industries', 'skills', 'cvs', 'experiences', 'educations']);

        $selectedProvinceId = old('province_id', $candidate->province_id);

        $provinces = Province::orderBy('ten_tinh')->get(['id', 'ten_tinh']);
        $districts = $selectedProvinceId
            ? District::where('province_id', $selectedProvinceId)->orderBy('ten_quan_huyen')->get(['id', 'ten_quan_huyen'])
            : collect();
        $industries = Industry::orderBy('ten_nganh')->get(['id', 'ten_nganh']);

        $selectedIndustryIds = old(
            'industry_ids',
            $candidate->industries->pluck('id')->all()
        );

        $completion = $candidate->profileCompletion();

        $allSkills = Skill::orderBy('ten_ky_nang')->get(['id', 'ten_ky_nang']);

        return view('candidate.profile.edit', [
            'user'                => $user,
            'candidate'           => $candidate,
            'provinces'           => $provinces,
            'districts'           => $districts,
            'industries'          => $industries,
            'selectedIndustryIds' => array_map('intval', (array) $selectedIndustryIds),
            'allSkills'           => $allSkills,
            'completion'          => $completion,
            'genders'             => Candidate::GENDERS,
            'educationLabels'     => Candidate::EDUCATION_LABELS,
            'jobSearchStatuses'   => Candidate::JOB_SEARCH_STATUSES,
            'skillLevels'         => Candidate::SKILL_LEVELS,
        ]);
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->role !== 'candidate') {
            abort(403);
        }

        $candidate = Candidate::where('user_id', $user->id)->firstOrFail();

        $request->merge([
            'ho_ten'              => trim((string) $request->input('ho_ten')),
            'phone'               => trim((string) $request->input('phone')),
            'dia_chi_chi_tiet'    => trim((string) $request->input('dia_chi_chi_tiet')) ?: null,
            'muc_tieu_nghe_nghiep' => trim((string) $request->input('muc_tieu_nghe_nghiep')),
        ]);

        $validated = $request->validate([
            'ho_ten'               => ['required', 'string', 'max:150'],
            'phone'                => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{9,15}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'ngay_sinh'            => ['required', 'date', 'before:today', 'after:1940-01-01'],
            'gioi_tinh'            => ['required', Rule::in(array_keys(Candidate::GENDERS))],
            'province_id'          => ['required', 'integer', 'exists:provinces,id'],
            'district_id'          => [
                'required',
                'integer',
                Rule::exists('districts', 'id')->where(fn ($q) => $q->where('province_id', $request->input('province_id'))),
            ],
            'dia_chi_chi_tiet'     => ['nullable', 'string', 'max:255'],
            'trinh_do_hoc_van'     => ['required', Rule::in(array_keys(Candidate::EDUCATION_LABELS))],
            'so_nam_kinh_nghiem'   => ['required', 'numeric', 'min:0', 'max:50'],
            'muc_luong_mong_muon'  => ['required', 'integer', 'min:1000000', 'max:500000000'],
            'trang_thai_tim_viec'  => ['required', Rule::in(array_keys(Candidate::JOB_SEARCH_STATUSES))],
            'muc_tieu_nghe_nghiep' => ['required', 'string', 'min:20', 'max:2000'],
            'industry_ids'         => ['required', 'array', 'min:1', 'max:5'],
            'industry_ids.*'       => ['integer', 'exists:industries,id'],
            'avatar'               => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'ho_ten.required'               => 'Vui lòng nhập họ và tên.',
            'phone.required'                => 'Vui lòng nhập số điện thoại để nhà tuyển dụng liên hệ.',
            'phone.regex'                   => 'Số điện thoại không đúng định dạng.',
            'phone.unique'                  => 'Số điện thoại này đã được sử dụng bởi tài khoản khác.',
            'ngay_sinh.required'            => 'Vui lòng chọn ngày sinh.',
            'ngay_sinh.before'              => 'Ngày sinh phải nhỏ hơn ngày hiện tại.',
            'gioi_tinh.required'            => 'Vui lòng chọn giới tính.',
            'province_id.required'          => 'Vui lòng chọn Tỉnh/Thành phố.',
            'district_id.required'          => 'Vui lòng chọn Quận/Huyện.',
            'district_id.exists'            => 'Quận/Huyện không thuộc Tỉnh/Thành phố đã chọn.',
            'trinh_do_hoc_van.required'     => 'Vui lòng chọn trình độ học vấn.',
            'so_nam_kinh_nghiem.required'   => 'Vui lòng nhập số năm kinh nghiệm (nhập 0 nếu chưa có).',
            'muc_luong_mong_muon.required'  => 'Vui lòng nhập mức lương mong muốn.',
            'muc_luong_mong_muon.min'       => 'Mức lương mong muốn tối thiểu là 1.000.000 VNĐ.',
            'muc_tieu_nghe_nghiep.required' => 'Vui lòng viết mục tiêu nghề nghiệp của bạn.',
            'muc_tieu_nghe_nghiep.min'      => 'Mục tiêu nghề nghiệp nên có ít nhất 20 ký tự.',
            'industry_ids.required'         => 'Vui lòng chọn ít nhất 1 ngành nghề quan tâm.',
            'industry_ids.max'              => 'Bạn chỉ được chọn tối đa 5 ngành nghề quan tâm.',
            'avatar.image'                  => 'Tệp tải lên phải là hình ảnh.',
            'avatar.max'                    => 'Ảnh đại diện không được vượt quá 2MB.',
        ]);

        $newAvatarPath = null;
        $oldAvatarPath = $user->avatar_url;

        if ($request->hasFile('avatar')) {
            $newAvatarPath = $request->file('avatar')->store('avatars/candidates', 'public');
        }

        try {
            DB::transaction(function () use ($user, $candidate, $validated, $newAvatarPath) {
                $userData = ['phone' => $validated['phone']];
                if ($newAvatarPath !== null) {
                    $userData['avatar_url'] = $newAvatarPath;
                }
                $user->forceFill($userData)->save();

                $candidate->update([
                    'ho_ten'               => $validated['ho_ten'],
                    'ngay_sinh'            => $validated['ngay_sinh'],
                    'gioi_tinh'            => $validated['gioi_tinh'],
                    'province_id'          => $validated['province_id'],
                    'district_id'          => $validated['district_id'],
                    'dia_chi_chi_tiet'     => $validated['dia_chi_chi_tiet'],
                    'trinh_do_hoc_van'     => $validated['trinh_do_hoc_van'],
                    'so_nam_kinh_nghiem'   => $validated['so_nam_kinh_nghiem'],
                    'muc_luong_mong_muon'  => $validated['muc_luong_mong_muon'],
                    'trang_thai_tim_viec'  => $validated['trang_thai_tim_viec'],
                    'muc_tieu_nghe_nghiep' => $validated['muc_tieu_nghe_nghiep'],
                ]);

                $candidate->industries()->sync($validated['industry_ids']);
            });
        } catch (\Throwable $e) {
            if ($newAvatarPath) {
                Storage::disk('public')->delete($newAvatarPath);
            }
            throw $e;
        }

        if ($newAvatarPath && $oldAvatarPath && Storage::disk('public')->exists($oldAvatarPath)) {
            Storage::disk('public')->delete($oldAvatarPath);
        }

        return redirect()
            ->route('candidate.profile.edit')
            ->with('success', 'Đã lưu thông tin hồ sơ cá nhân thành công!');
    }

    public function removeAvatar(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->role !== 'candidate') {
            abort(403);
        }

        if ($user->avatar_url && Storage::disk('public')->exists($user->avatar_url)) {
            Storage::disk('public')->delete($user->avatar_url);
        }

        $user->forceFill(['avatar_url' => null])->save();

        return redirect()
            ->route('candidate.profile.edit')
            ->with('success', 'Đã gỡ ảnh đại diện.');
    }

    private function resolveCandidate(Request $request): Candidate
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->role !== 'candidate') {
            abort(403, 'Chỉ tài khoản Người tìm việc mới có quyền thực hiện thao tác này.');
        }

        return Candidate::where('user_id', $user->id)->firstOrFail();
    }

    private function normalizeMonthToDate(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        return preg_match('/^\d{4}-\d{2}$/', $value) ? $value . '-01' : $value;
    }

    // ==================== KỸ NĂNG CHUYÊN MÔN ====================

    public function storeSkill(Request $request)
    {
        $candidate = $this->resolveCandidate($request);

        $validated = $request->validate([
            'skill_id' => ['required', 'integer', 'exists:skills,id'],
            'muc_do'   => ['required', Rule::in(array_keys(Candidate::SKILL_LEVELS))],
        ], [
            'skill_id.required' => 'Vui lòng chọn kỹ năng.',
            'skill_id.exists'   => 'Kỹ năng không hợp lệ.',
            'muc_do.required'   => 'Vui lòng chọn mức độ thành thạo.',
        ]);

        // Thêm mới hoặc cập nhật mức độ nếu kỹ năng đã tồn tại (không xóa các kỹ năng khác)
        $candidate->skills()->syncWithoutDetaching([
            $validated['skill_id'] => ['muc_do' => $validated['muc_do']],
        ]);

        return redirect()
            ->to(route('candidate.profile.edit') . '#section-skills')
            ->with('success', 'Đã cập nhật kỹ năng chuyên môn.');
    }

    public function destroySkill(Request $request, Skill $skill)
    {
        $candidate = $this->resolveCandidate($request);
        $candidate->skills()->detach($skill->id);

        return redirect()
            ->to(route('candidate.profile.edit') . '#section-skills')
            ->with('success', 'Đã gỡ kỹ năng khỏi hồ sơ.');
    }

    // ==================== KINH NGHIỆM LÀM VIỆC ====================

    public function storeExperience(Request $request)
    {
        $candidate = $this->resolveCandidate($request);
        $data = $this->validateExperience($request);

        $candidate->experiences()->create($data);

        return redirect()
            ->to(route('candidate.profile.edit') . '#section-experiences')
            ->with('success', 'Đã thêm kinh nghiệm làm việc.');
    }

    public function updateExperience(Request $request, CandidateExperience $experience)
    {
        $candidate = $this->resolveCandidate($request);

        if ($experience->candidate_id !== $candidate->id) {
            abort(403);
        }

        $data = $this->validateExperience($request);
        $experience->update($data);

        return redirect()
            ->to(route('candidate.profile.edit') . '#section-experiences')
            ->with('success', 'Đã cập nhật kinh nghiệm làm việc.');
    }

    public function destroyExperience(Request $request, CandidateExperience $experience)
    {
        $candidate = $this->resolveCandidate($request);

        if ($experience->candidate_id !== $candidate->id) {
            abort(403);
        }

        $experience->delete();

        return redirect()
            ->to(route('candidate.profile.edit') . '#section-experiences')
            ->with('success', 'Đã xóa kinh nghiệm làm việc.');
    }

    private function validateExperience(Request $request): array
    {
        $dangLamViec = $request->boolean('dang_lam_viec');

        $request->merge([
            'ten_cong_ty'      => trim((string) $request->input('ten_cong_ty')),
            'vi_tri_cong_viec' => trim((string) $request->input('vi_tri_cong_viec')),
            'tu_thang'         => $this->normalizeMonthToDate($request->input('tu_thang')),
            'den_thang'        => $dangLamViec ? null : $this->normalizeMonthToDate($request->input('den_thang')),
            'mo_ta_cong_viec'  => trim((string) $request->input('mo_ta_cong_viec')) ?: null,
        ]);

        $validated = $request->validate([
            'ten_cong_ty'      => ['required', 'string', 'max:255'],
            'vi_tri_cong_viec' => ['required', 'string', 'max:255'],
            'tu_thang'         => ['required', 'date', 'before_or_equal:today'],
            'den_thang'        => [$dangLamViec ? 'nullable' : 'required', 'nullable', 'date', 'after_or_equal:tu_thang'],
            'mo_ta_cong_viec'  => ['nullable', 'string', 'max:3000'],
        ], [
            'ten_cong_ty.required'      => 'Vui lòng nhập tên công ty.',
            'vi_tri_cong_viec.required' => 'Vui lòng nhập vị trí công việc.',
            'tu_thang.required'         => 'Vui lòng chọn thời gian bắt đầu.',
            'tu_thang.before_or_equal'  => 'Thời gian bắt đầu không được lớn hơn hiện tại.',
            'den_thang.required'        => 'Vui lòng chọn thời gian kết thúc hoặc tích "Đang làm việc tại đây".',
            'den_thang.after_or_equal'  => 'Thời gian kết thúc phải lớn hơn hoặc bằng thời gian bắt đầu.',
        ]);

        $validated['dang_lam_viec'] = $dangLamViec;

        return $validated;
    }

    // ==================== QUÁ TRÌNH HỌC VẤN ====================

    public function storeEducation(Request $request)
    {
        $candidate = $this->resolveCandidate($request);
        $data = $this->validateEducation($request);

        $candidate->educations()->create($data);

        return redirect()
            ->to(route('candidate.profile.edit') . '#section-educations')
            ->with('success', 'Đã thêm quá trình học vấn.');
    }

    public function updateEducation(Request $request, CandidateEducation $education)
    {
        $candidate = $this->resolveCandidate($request);

        if ($education->candidate_id !== $candidate->id) {
            abort(403);
        }

        $data = $this->validateEducation($request);
        $education->update($data);

        return redirect()
            ->to(route('candidate.profile.edit') . '#section-educations')
            ->with('success', 'Đã cập nhật quá trình học vấn.');
    }

    public function destroyEducation(Request $request, CandidateEducation $education)
    {
        $candidate = $this->resolveCandidate($request);

        if ($education->candidate_id !== $candidate->id) {
            abort(403);
        }

        $education->delete();

        return redirect()
            ->to(route('candidate.profile.edit') . '#section-educations')
            ->with('success', 'Đã xóa quá trình học vấn.');
    }

    private function validateEducation(Request $request): array
    {
        $dangHoc = $request->boolean('dang_hoc');
        $currentYear = (int) now()->year;

        $request->merge([
            'ten_truong'   => trim((string) $request->input('ten_truong')),
            'chuyen_nganh' => trim((string) $request->input('chuyen_nganh')) ?: null,
            'bang_cap'     => trim((string) $request->input('bang_cap')) ?: null,
            'den_nam'      => $dangHoc ? null : $request->input('den_nam'),
            'mo_ta'        => trim((string) $request->input('mo_ta')) ?: null,
        ]);

        $validated = $request->validate([
            'ten_truong'   => ['required', 'string', 'max:255'],
            'chuyen_nganh' => ['nullable', 'string', 'max:255'],
            'bang_cap'     => ['nullable', 'string', 'max:100'],
            'tu_nam'       => ['required', 'integer', 'min:1950', 'max:' . ($currentYear + 1)],
            'den_nam'      => [$dangHoc ? 'nullable' : 'required', 'nullable', 'integer', 'gte:tu_nam', 'max:' . ($currentYear + 10)],
            'mo_ta'        => ['nullable', 'string', 'max:2000'],
        ], [
            'ten_truong.required' => 'Vui lòng nhập tên trường / cơ sở đào tạo.',
            'tu_nam.required'     => 'Vui lòng nhập năm bắt đầu.',
            'tu_nam.min'          => 'Năm bắt đầu không hợp lệ.',
            'den_nam.required'    => 'Vui lòng nhập năm tốt nghiệp hoặc tích "Đang theo học".',
            'den_nam.gte'         => 'Năm kết thúc phải lớn hơn hoặc bằng năm bắt đầu.',
        ]);

        $validated['dang_hoc'] = $dangHoc;

        return $validated;
    }
}