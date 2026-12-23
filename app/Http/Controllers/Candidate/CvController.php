<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Cv;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CvController extends Controller
{
    public const MAX_CVS_PER_CANDIDATE = 10;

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

    private function authorizeOwner(Candidate $candidate, Cv $cv): void
    {
        if ($cv->candidate_id !== $candidate->id) {
            abort(403, 'Bạn không có quyền thao tác trên CV này.');
        }
    }

    /**
     * Trang quản lý tập trung toàn bộ CV (tải lên + tạo online)
     */
    public function index(Request $request)
    {
        $candidate = $this->resolveCandidate($request);

        $cvs = $candidate->cvs()
            ->withCount(['applications', 'cvViews'])
            ->orderByDesc('is_default')
            ->orderByDesc('updated_at')
            ->get();

        $candidate->load('user')
            ->loadCount(['industries', 'skills', 'cvs', 'experiences', 'educations']);

        $completion = $candidate->profileCompletion();

        return view('candidate.cvs.index', [
            'candidate'  => $candidate,
            'cvs'        => $cvs,
            'completion' => $completion,
            'maxCvs'     => self::MAX_CVS_PER_CANDIDATE,
        ]);
    }

    /**
     * Tải CV lên từ máy tính (PDF, DOC, DOCX - tối đa 5MB)
     */
    public function upload(Request $request)
    {
        $candidate = $this->resolveCandidate($request);

        $currentCount = $candidate->cvs()->count();
        if ($currentCount >= self::MAX_CVS_PER_CANDIDATE) {
            return back()->with('warning', 'Bạn đã đạt giới hạn tối đa ' . self::MAX_CVS_PER_CANDIDATE . ' CV. Vui lòng xóa bớt CV cũ trước khi tải thêm.');
        }

        $request->merge([
            'ten_cv' => trim((string) $request->input('ten_cv')),
        ]);

        $validated = $request->validate([
            'ten_cv'     => ['required', 'string', 'max:150'],
            'cv_file'    => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'cong_khai'  => ['nullable', 'boolean'],
            'is_default' => ['nullable', 'boolean'],
        ], [
            'ten_cv.required'  => 'Vui lòng đặt tên gợi nhớ cho CV.',
            'ten_cv.max'       => 'Tên CV tối đa 150 ký tự.',
            'cv_file.required' => 'Vui lòng chọn tệp CV từ máy tính.',
            'cv_file.mimes'    => 'Chỉ hỗ trợ tệp định dạng PDF, DOC hoặc DOCX.',
            'cv_file.max'      => 'Dung lượng tệp CV không được vượt quá 5MB.',
        ]);

        $file = $request->file('cv_file');
        $extension = strtolower($file->getClientOriginalExtension());
        $fileName = Str::slug(Str::limit($validated['ten_cv'], 60, '')) . '-' . time() . '.' . $extension;
        $storedPath = $file->storeAs('cvs/candidate_' . $candidate->id, $fileName, 'public');

        // Nếu là CV đầu tiên thì tự động đặt làm mặc định
        $shouldBeDefault = $currentCount === 0 || $request->boolean('is_default');
        $isPublic = $request->has('cong_khai') ? $request->boolean('cong_khai') : true;

        try {
            DB::transaction(function () use ($candidate, $validated, $storedPath, $isPublic, $shouldBeDefault) {
                if ($shouldBeDefault) {
                    Cv::where('candidate_id', $candidate->id)
                        ->where('is_default', true)
                        ->update(['is_default' => false]);
                }

                Cv::create([
                    'candidate_id'  => $candidate->id,
                    'ten_cv'        => $validated['ten_cv'],
                    'loai'          => 'tai_len',
                    'file_url'      => $storedPath,
                    'noi_dung_json' => null,
                    'cong_khai'     => $isPublic,
                    'is_default'    => $shouldBeDefault,
                ]);
            });
        } catch (\Throwable $e) {
            if ($storedPath && Storage::disk('public')->exists($storedPath)) {
                Storage::disk('public')->delete($storedPath);
            }
            throw $e;
        }

        return redirect()
            ->route('candidate.cvs.index')
            ->with('success', 'Đã tải CV "' . $validated['ten_cv'] . '" lên hệ thống thành công!');
    }

    /**
     * Đổi tên CV
     */
    public function rename(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOwner($candidate, $cv);

        $request->merge([
            'ten_cv' => trim((string) $request->input('ten_cv')),
        ]);

        $validated = $request->validate([
            'ten_cv' => ['required', 'string', 'max:150'],
        ], [
            'ten_cv.required' => 'Vui lòng nhập tên CV.',
            'ten_cv.max'      => 'Tên CV tối đa 150 ký tự.',
        ]);

        $cv->update(['ten_cv' => $validated['ten_cv']]);

        return back()->with('success', 'Đã cập nhật tên CV thành công.');
    }

    /**
     * Đặt CV mặc định (đảm bảo không đụng UNIQUE uq_cv_one_default_per_candidate)
     */
    public function setDefault(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOwner($candidate, $cv);

        if ($cv->is_default) {
            return back()->with('success', 'CV này hiện đang là CV mặc định.');
        }

        DB::transaction(function () use ($candidate, $cv) {
            // Reset toàn bộ CV mặc định cũ về 0 TRƯỚC khi gán CV mới
            Cv::where('candidate_id', $candidate->id)
                ->where('is_default', true)
                ->update(['is_default' => false]);

            $cv->update(['is_default' => true]);
        });

        return back()->with('success', 'Đã đặt "' . $cv->ten_cv . '" làm CV mặc định.');
    }

    /**
     * Bật / Tắt trạng thái cho phép nhà tuyển dụng tìm kiếm CV
     */
    public function togglePublic(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOwner($candidate, $cv);

        $cv->update(['cong_khai' => ! $cv->cong_khai]);

        $msg = $cv->cong_khai
            ? 'Đã bật công khai CV — nhà tuyển dụng có thể tìm thấy hồ sơ này.'
            : 'Đã chuyển CV sang chế độ riêng tư.';

        return back()->with('success', $msg);
    }

    /**
     * Xem trực tiếp CV (PDF mở inline; DOC/DOCX tải về; CV online chuyển sang trình xem mẫu)
     */
    public function preview(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOwner($candidate, $cv);

        if ($cv->loai === 'tao_tren_he_thong') {
            if (Route::has('candidate.cv-builder.preview')) {
                return redirect()->route('candidate.cv-builder.preview', $cv->id);
            }

            return back()->with('warning', 'Trình xem trước CV Online sẽ kích hoạt ở Giai đoạn 4.');
        }

        if (! $cv->file_url || ! Storage::disk('public')->exists($cv->file_url)) {
            return back()->with('error', 'Không tìm thấy tệp CV trên máy chủ.');
        }

        $absolutePath = Storage::disk('public')->path($cv->file_url);
        $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));
        $safeName = Str::slug($cv->ten_cv) . '.' . $extension;

        if ($extension === 'pdf') {
            return response()->file($absolutePath, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $safeName . '"',
            ]);
        }

        return response()->download($absolutePath, $safeName);
    }

    /**
     * Tải xuống tệp CV
     */
    public function download(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOwner($candidate, $cv);

        // Nếu đã có file lưu trên đĩa (cả CV tải lên lẫn CV online đã bấm Hoàn thành) -> tải trực tiếp
        if ($cv->file_url && Storage::disk('public')->exists($cv->file_url)) {
            $absolutePath = Storage::disk('public')->path($cv->file_url);
            $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION)) ?: 'pdf';
            $safeName = Str::slug($cv->ten_cv) . '.' . $extension;

            return response()->download($absolutePath, $safeName);
        }

        // Trường hợp CV online cũ chưa từng bấm Hoàn thành
        if ($cv->loai === 'tao_tren_he_thong' && Route::has('candidate.cv-builder.preview')) {
            return redirect()->route('candidate.cv-builder.preview', $cv->id);
        }

        return back()->with('error', 'Không tìm thấy tệp CV trên máy chủ.');
    }
    /**
     * Xóa CV (chặn xóa cứng nếu đã gắn với applications hoặc cv_views)
     */
    public function destroy(Request $request, Cv $cv)
    {
        $candidate = $this->resolveCandidate($request);
        $this->authorizeOwner($candidate, $cv);

        $hasApplications = DB::table('applications')->where('cv_id', $cv->id)->exists();
        $hasViews = DB::table('cv_views')->where('cv_id', $cv->id)->exists();

        if ($hasApplications || $hasViews) {
            return back()->with(
                'warning',
                'CV "' . $cv->ten_cv . '" đã từng được dùng để ứng tuyển hoặc đã có nhà tuyển dụng mở xem nên không thể xóa. Bạn có thể chuyển sang trạng thái Riêng tư để ẩn CV này.'
            );
        }

        $wasDefault = (bool) $cv->is_default;
        $filePath = $cv->file_url;

        DB::transaction(function () use ($candidate, $cv, $wasDefault) {
            $cv->delete();

            // Nếu vừa xóa CV mặc định thì tự động đôn CV mới nhất còn lại lên làm mặc định
            if ($wasDefault) {
                $nextCv = Cv::where('candidate_id', $candidate->id)
                    ->orderByDesc('updated_at')
                    ->first();

                if ($nextCv) {
                    $nextCv->update(['is_default' => true]);
                }
            }
        });

        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }

        return redirect()
            ->route('candidate.cvs.index')
            ->with('success', 'Đã xóa CV "' . $cv->ten_cv . '" thành công.');
    }
}