<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Cv;
use App\Models\User;
use App\Support\CvTemplateRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CvBuilderController extends Controller
{
    private function resolveCandidate(Request $request): Candidate
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->role !== 'candidate') {
            abort(403, 'Chỉ tài khoản Người tìm việc mới có quyền truy cập trang này.');
        }

        return Candidate::firstOrCreate(
            ['user_id' => $user->id],
            [
                'ho_ten'              => explode('@', $user->email)[0],
                'trang_thai_tim_viec' => 'dang_tim_viec',
            ]
        );
    }

    private function authorizeOnlineCv(Candidate $candidate, Cv $cv): void
    {
        if ($cv->candidate_id !== $candidate->id) {
            abort(403, 'Bạn không có quyền thao tác trên CV này.');
        }
        if ($cv->loai !== 'tao_tren_he_thong') {
            abort(404, 'CV này là tệp tải lên, không hỗ trợ trình chỉnh sửa online.');
        }
    }

    /**
     * Thư viện 5 mẫu CV để ứng viên chọn trước khi tạo
     */
    public function templates(Request $request)
    {
        $candidate = $this->resolveCandidate($request);
        $currentCount = $candidate->cvs()->count();

        return view('candidate.cv-builder.templates', [
            'templates'    => CvTemplateRegistry::TEMPLATES,
            'currentCount' => $currentCount,
            'maxCvs'       => CvController::MAX_CVS_PER_CANDIDATE,
            'fonts'        => CvTemplateRegistry::FONTS,
            'labelsMap'    => CvTemplateRegistry::LABELS,
            'samples'      => [
                'vi' => CvTemplateRegistry::sampleData('vi'),
                'en' => CvTemplateRegistry::sampleData('en'),
            ],
        ]);
    }

    /**
     * Mở trình tạo CV Online mới (tự đổ dữ liệu từ Hồ sơ cá nhân)
     */
    public function create(Request $request)
    {
        $candidate = $this->resolveCandidate($request);

        if ($candidate->cvs()->count() >= CvController::MAX_CVS_PER_CANDIDATE) {
            return redirect()
                ->route('candidate.cvs.index')
                ->with('warning', 'Bạn đã đạt giới hạn tối đa ' . CvController::MAX_CVS_PER_CANDIDATE . ' CV. Vui lòng xóa bớt CV cũ trước khi tạo mới.');
        }

        $template = (string) $request->query('template', 'modern');
        $lang = (string) $request->query('lang', 'vi');
        $color = (string) $request->query('color', '');

        $payload = CvTemplateRegistry::buildFromCandidate($candidate, $template, $lang);
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            $payload['settings']['color'] = $color;
        }
        $profileSnapshot = $payload;

        $defaultTitle = ($lang === 'en' ? 'CV - ' : 'CV ứng tuyển - ') . $candidate->ho_ten;

        return view('candidate.cv-builder.editor', [
            'mode'            => 'create',
            'cv'              => null,
            'tenCv'           => old('ten_cv', $defaultTitle),
            'congKhai'        => true,
            'isDefault'       => $candidate->cvs()->count() === 0,
            'payload'         => $payload,
            'profileSnapshot' => $profileSnapshot,
            'templates'       => CvTemplateRegistry::TEMPLATES,
            'colors'          => CvTemplateRegistry::COLORS,
            'fonts'           => CvTemplateRegistry::FONTS,
            'labelsMap'       => CvTemplateRegistry::LABELS,
        ]);
    }

    /**
     * Lưu CV Online mới vào bảng cvs
     */
    public function store(Request $request)
    {
        $candidate = $this->resolveCandidate($request);

        $currentCount = $candidate->cvs()->count();
        if ($currentCount >= CvController::MAX_CVS_PER_CANDIDATE) {
            return redirect()
                ->route('candidate.cvs.index')
                ->with('warning', 'Bạn đã đạt giới hạn tối đa ' . CvController::MAX_CVS_PER_CANDIDATE . ' CV.');
        }

        $request->merge([
            'ten_cv' => trim((string) $request->input('ten_cv')),
        ]);

        $validated = $request->validate([
            'ten_cv'        => ['required', 'string', 'max:150'],
            'payload_json'  => ['required', 'string'],
            'generated_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'cong_khai'     => ['nullable', 'boolean'],
            'is_default'    => ['nullable', 'boolean'],
            'after_save'    => ['nullable', 'in:edit,complete,list'],
        ], [
            'ten_cv.required'    => 'Vui lòng đặt tên cho CV.',
            'ten_cv.max'         => 'Tên CV tối đa 150 ký tự.',
            'generated_pdf.mimes' => 'Tệp PDF xuất ra không hợp lệ.',
        ]);

        $decoded = json_decode($validated['payload_json'], true);
        if (! is_array($decoded)) {
            return back()->withInput()->with('error', 'Dữ liệu nội dung CV không hợp lệ.');
        }

        $normalized = CvTemplateRegistry::normalizePayload($decoded);
        $shouldBeDefault = $currentCount === 0 || $request->boolean('is_default');
        $isPublic = $request->has('cong_khai') ? $request->boolean('cong_khai') : true;

        $storedPdfPath = null;
        if ($request->hasFile('generated_pdf')) {
            $fileName = Str::slug(Str::limit($validated['ten_cv'], 60, '')) . '-' . time() . '.pdf';
            $storedPdfPath = $request->file('generated_pdf')->storeAs('cvs/candidate_' . $candidate->id, $fileName, 'public');
        }

        try {
            $cv = DB::transaction(function () use ($candidate, $validated, $normalized, $storedPdfPath, $isPublic, $shouldBeDefault) {
                if ($shouldBeDefault) {
                    Cv::where('candidate_id', $candidate->id)
                        ->where('is_default', true)
                        ->update(['is_default' => false]);
                }

                return Cv::create([
                    'candidate_id'  => $candidate->id,
                    'ten_cv'        => $validated['ten_cv'],
                    'loai'          => 'tao_tren_he_thong',
                    'file_url'      => $storedPdfPath,
                    'noi_dung_json' => $normalized,
                    'cong_khai'     => $isPublic,
                    'is_default'    => $shouldBeDefault,
                ]);
            });
        } catch (\Throwable $e) {
            if ($storedPdfPath && Storage::disk('public')->exists($storedPdfPath)) {
                Storage::disk('public')->delete($storedPdfPath);
            }
            throw $e;
        }

        $afterSave = $validated['after_save'] ?? 'edit';
        if ($afterSave === 'complete') {
            return redirect()
                ->route('candidate.cv-builder.preview', $cv->id)
                ->with('success', 'Đã hoàn thành và lưu tệp PDF cho CV "' . $cv->ten_cv . '" thành công!');
        }
        if ($afterSave === 'list') {
            return redirect()
                ->route('candidate.cvs.index')
                ->with('success', 'Đã tạo CV "' . $cv->ten_cv . '" thành công!');
        }

        return redirect()
            ->route('candidate.cv-builder.edit', $cv->id)
            ->with('success', 'Đã lưu bản nháp CV "' . $cv->ten_cv . '" thành công!');
    }

    /**
     * Chỉnh sửa CV Online đã lưu
     */
    public function edit(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOnlineCv($candidate, $cv);

        $payload = CvTemplateRegistry::normalizePayload($cv->noi_dung_json);
        $profileSnapshot = CvTemplateRegistry::buildFromCandidate(
            $candidate,
            $payload['settings']['template'],
            $payload['settings']['lang']
        );

        return view('candidate.cv-builder.editor', [
            'mode'            => 'edit',
            'cv'              => $cv,
            'tenCv'           => old('ten_cv', $cv->ten_cv),
            'congKhai'        => (bool) $cv->cong_khai,
            'isDefault'       => (bool) $cv->is_default,
            'payload'         => $payload,
            'profileSnapshot' => $profileSnapshot,
            'templates'       => CvTemplateRegistry::TEMPLATES,
            'colors'          => CvTemplateRegistry::COLORS,
            'fonts'           => CvTemplateRegistry::FONTS,
            'labelsMap'       => CvTemplateRegistry::LABELS,
        ]);
    }

    /**
     * Cập nhật CV Online
     */
public function update(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOnlineCv($candidate, $cv);

        $request->merge([
            'ten_cv' => trim((string) $request->input('ten_cv')),
        ]);

        $validated = $request->validate([
            'ten_cv'        => ['required', 'string', 'max:150'],
            'payload_json'  => ['required', 'string'],
            'generated_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'cong_khai'     => ['nullable', 'boolean'],
            'is_default'    => ['nullable', 'boolean'],
            'after_save'    => ['nullable', 'in:edit,complete,list'],
        ], [
            'ten_cv.required' => 'Vui lòng đặt tên cho CV.',
            'ten_cv.max'      => 'Tên CV tối đa 150 ký tự.',
        ]);

        $decoded = json_decode($validated['payload_json'], true);
        if (! is_array($decoded)) {
            return back()->withInput()->with('error', 'Dữ liệu nội dung CV không hợp lệ.');
        }

        $normalized = CvTemplateRegistry::normalizePayload($decoded);
        $shouldBeDefault = $request->boolean('is_default');
        $isPublic = $request->has('cong_khai') ? $request->boolean('cong_khai') : (bool) $cv->cong_khai;

        $oldPdfPath = $cv->file_url;
        $newPdfPath = null;

        if ($request->hasFile('generated_pdf')) {
            $fileName = Str::slug(Str::limit($validated['ten_cv'], 60, '')) . '-' . time() . '.pdf';
            $newPdfPath = $request->file('generated_pdf')->storeAs('cvs/candidate_' . $candidate->id, $fileName, 'public');
        }

        try {
            DB::transaction(function () use ($candidate, $cv, $validated, $normalized, $newPdfPath, $isPublic, $shouldBeDefault) {
                if ($shouldBeDefault && ! $cv->is_default) {
                    Cv::where('candidate_id', $candidate->id)
                        ->where('is_default', true)
                        ->update(['is_default' => false]);
                }

                $updateData = [
                    'ten_cv'        => $validated['ten_cv'],
                    'noi_dung_json' => $normalized,
                    'cong_khai'     => $isPublic,
                    'is_default'    => $shouldBeDefault ? true : $cv->is_default,
                ];

                if ($newPdfPath !== null) {
                    $updateData['file_url'] = $newPdfPath;
                }

                $cv->update($updateData);
            });
        } catch (\Throwable $e) {
            if ($newPdfPath && Storage::disk('public')->exists($newPdfPath)) {
                Storage::disk('public')->delete($newPdfPath);
            }
            throw $e;
        }

        if ($newPdfPath && $oldPdfPath && Storage::disk('public')->exists($oldPdfPath)) {
            Storage::disk('public')->delete($oldPdfPath);
        }

        $afterSave = $validated['after_save'] ?? 'edit';
        if ($afterSave === 'complete') {
            return redirect()
                ->route('candidate.cv-builder.preview', $cv->id)
                ->with('success', 'Đã hoàn thành và cập nhật tệp PDF thành công!');
        }
        if ($afterSave === 'list') {
            return redirect()
                ->route('candidate.cvs.index')
                ->with('success', 'Đã cập nhật CV "' . $cv->ten_cv . '" thành công!');
        }

        return redirect()
            ->route('candidate.cv-builder.edit', $cv->id)
            ->with('success', 'Đã lưu thay đổi CV thành công!');
    }

    /**
     * Trang Xem trước khổ A4 sạch (hỗ trợ in & xuất PDF)
     */
    public function preview(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOnlineCv($candidate, $cv);

        $payload = CvTemplateRegistry::normalizePayload($cv->noi_dung_json);
        $autoPrint = $request->boolean('autoprint');

        return view('candidate.cv-builder.preview', [
            'cv'        => $cv,
            'payload'   => $payload,
            'fonts'     => CvTemplateRegistry::FONTS,
            'labelsMap' => CvTemplateRegistry::LABELS,
            'autoPrint' => $autoPrint,
        ]);
    }

    /**
     * Mở chế độ xuất PDF cho CV Online (tự mở hộp thoại In / Lưu PDF)
     */
    public function pdf(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOnlineCv($candidate, $cv);

        return redirect()->route('candidate.cv-builder.preview', [
            'cv'        => $cv->id,
            'autoprint' => 1,
        ]);
    }
}