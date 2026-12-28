<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Candidate;
use App\Models\Job;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use App\Models\ApplicationStatusHistory;
use App\Models\Notification;

class ApplicationController extends Controller
{
    public const INITIAL_STATUS = 'da_nop';

    public const STATUS_META = [
        'da_nop'        => ['label' => 'Đã nộp',        'class' => 'bg-secondary bg-opacity-10 text-secondary'],
        'dang_xem_xet'  => ['label' => 'Đang xem xét',  'class' => 'bg-info bg-opacity-10 text-info'],
        'phu_hop'       => ['label' => 'Phù hợp',       'class' => 'bg-warning bg-opacity-10 text-warning'],
        'moi_phong_van' => ['label' => 'Mời phỏng vấn', 'class' => 'bg-primary bg-opacity-10 text-primary'],
        'da_tuyen'      => ['label' => 'Trúng tuyển',   'class' => 'bg-success bg-opacity-10 text-success'],
        'tu_choi'       => ['label' => 'Chưa phù hợp',  'class' => 'bg-danger bg-opacity-10 text-danger'],
    ];

    private function resolveCandidate(Request $request): Candidate
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->role !== 'candidate') {
            abort(403, 'Chỉ tài khoản Người tìm việc mới có quyền thực hiện thao tác này.');
        }

        return Candidate::firstOrCreate(
            ['user_id' => $user->id],
            [
                'ho_ten'              => explode('@', $user->email)[0],
                'trang_thai_tim_viec' => 'dang_tim_viec',
            ]
        );
    }

    /**
     * Nộp hồ sơ ứng tuyển vào tin tuyển dụng
     */
    public function store(Request $request, Job $job)
    {
        $candidate = $this->resolveCandidate($request);

        // 1. Kiểm tra tin tuyển dụng còn hiệu lực hay không
        $isExpired = $job->han_nop_ho_so && Carbon::parse($job->han_nop_ho_so)->endOfDay()->isPast();
        if ($isExpired || (isset($job->trang_thai) && $job->trang_thai !== 'dang_tuyen')) {
            return back()->with('error', 'Tin tuyển dụng này đã hết hạn hoặc tạm đóng nhận hồ sơ.');
        }

        // 2. Chặn cứng phía backend nếu chưa hoàn thiện đủ hồ sơ bắt buộc
        $candidate->load('user')
            ->loadCount(['industries', 'skills', 'cvs', 'experiences', 'educations']);
        $completion = $candidate->profileCompletion();

        if (! $completion['can_apply']) {
            return back()->with(
                'warning',
                'Hồ sơ của bạn chưa đủ điều kiện ứng tuyển. Còn thiếu: ' . implode(', ', $completion['missing_required']) . '.'
            );
        }

        // 3. Chặn nộp đơn trùng vào cùng 1 tin
        $alreadyApplied = Application::where('job_id', $job->id)
            ->where('candidate_id', $candidate->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('warning', 'Bạn đã ứng tuyển vào vị trí này trước đó rồi.');
        }

        // 4. Validate CV thuộc quyền sở hữu của ứng viên & thư giới thiệu
        $request->merge([
            'thu_gioi_thieu' => trim((string) $request->input('thu_gioi_thieu')) ?: null,
        ]);

        $validated = $request->validate([
            'cv_id' => [
                'required',
                'integer',
                Rule::exists('cvs', 'id')->where(fn ($q) => $q->where('candidate_id', $candidate->id)),
            ],
            'thu_gioi_thieu' => ['nullable', 'string', 'max:3000'],
        ], [
            'cv_id.required' => 'Vui lòng chọn 1 CV để ứng tuyển.',
            'cv_id.exists'   => 'CV đã chọn không hợp lệ hoặc không thuộc tài khoản của bạn.',
            'thu_gioi_thieu.max' => 'Thư giới thiệu không được vượt quá 3000 ký tự.',
        ]);

        // 5. Lưu đơn ứng tuyển + ghi lịch sử trạng thái + tăng lượt ứng tuyển
        DB::transaction(function () use ($request, $job, $candidate, $validated) {
            $application = Application::create([
                'job_id'         => $job->id,
                'candidate_id'   => $candidate->id,
                'cv_id'          => $validated['cv_id'],
                'thu_gioi_thieu' => $validated['thu_gioi_thieu'],
                'trang_thai'     => self::INITIAL_STATUS,
            ]);

            if (Schema::hasTable('application_status_history')) {
            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'trang_thai_cu'  => null,
                'trang_thai_moi' => self::INITIAL_STATUS,
                'employer_id'    => null,
                'ghi_chu'        => 'Ứng viên nộp hồ sơ ứng tuyển',
            ]);
            }

            if (Schema::hasColumn('jobs', 'luot_ung_tuyen')) {
                $job->increment('luot_ung_tuyen');
            }

            // Gửi thông báo cho Nhà tuyển dụng sở hữu tin
            $this->notifyEmployerNewApplication($job, $candidate, $application);
        });

        return redirect()
            ->route('candidate.jobs.show', $job->slug)
            ->with('success', 'Nộp hồ sơ ứng tuyển thành công! Chúc bạn sớm nhận được phản hồi từ nhà tuyển dụng.');
    }

    /**
     * Trang danh sách việc làm đã ứng tuyển
     */
    public function index(Request $request)
    {
        $candidate = $this->resolveCandidate($request);
        $status = (string) $request->query('trang_thai', '');

        $query = $candidate->applications()
            ->with([
                'job.company',
                'job.locations.province',
                'cv',
                'statusHistories' => fn ($q) => $q->latest('created_at'),
            ])
            ->latest('ngay_ung_tuyen');

        if ($status !== '' && array_key_exists($status, self::STATUS_META)) {
            $query->where('trang_thai', $status);
        }

        $applications = $query->paginate(10)->withQueryString();

        return view('candidate.applications.index', [
            'applications'  => $applications,
            'statusMeta'    => self::STATUS_META,
            'currentStatus' => $status,
        ]);
    }

    /**
     * Gửi thông báo cho tất cả tài khoản HR thuộc công ty khi có ứng viên mới nộp hồ sơ
     */
    private function notifyEmployerNewApplication(Job $job, Candidate $candidate, Application $application): void
    {
        $employerUserIds = $job->company?->employers()
            ->pluck('user_id')
            ->filter()
            ->unique() ?? collect();

        if ($employerUserIds->isEmpty()) {
            return;
        }

        $candidateName = $candidate->ho_ten ?: 'Một ứng viên';
        $link          = route('employer.applications.show', $application->id, false);

        foreach ($employerUserIds as $empUserId) {
            Notification::send(
                userId: (int) $empUserId,
                loai: 'ho_so_cap_nhat',
                tieuDe: "Ứng viên mới: {$candidateName}",
                noiDung: "{$candidateName} vừa nộp hồ sơ ứng tuyển vào vị trí \"{$job->tieu_de}\".",
                lienKet: $link,
            );
        }
    }
}