<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Employer;
use App\Models\Job;
use App\Services\ApplicationExport\ApplicationExportDataService;
use App\Services\ApplicationExport\ApplicationExportManager;
use App\Services\ApplicationExport\CvArchiveService;
use App\Services\ApplicationExport\DTO\ExportFilterDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ApplicationExportController extends Controller
{
    public function __construct(
        private readonly ApplicationExportDataService $dataService,
        private readonly ApplicationExportManager $exportManager,
        private readonly CvArchiveService $cvArchiveService,
    ) {}

    public function index()
    {
        Gate::authorize('viewAny', Application::class);
        $employer = $this->employer();

        // Ưu tiên tin được xem Full CV lên đầu, sau đó mới tới tin bị khóa
        $companyJobs = Job::where('company_id', $employer->company_id)
            ->withCount('applications')
            ->orderByDesc('quyen_xem_cv_day_du')
            ->orderByDesc('created_at')
            ->get(['id', 'tieu_de', 'quyen_xem_cv_day_du', 'trang_thai']);

        return view('employer.applications.export', compact('companyJobs'));
    }

    /** API: Kiểm tra trước khi tải (trả về danh sách tin Full vs tin Khóa để UI cảnh báo rõ cho HR). */
    public function precheck(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Application::class);
        $filter = ExportFilterDTO::fromRequest($request, $this->employer()->company_id);

        return response()->json($this->dataService->inspectSelection($filter));
    }

    /** Xuất danh sách ứng viên (mặc định Excel, sẵn sàng mở rộng PDF/DOCX qua ?format=...). */
    public function exportList(Request $request)
    {
        Gate::authorize('viewAny', Application::class);

        $request->validate([
            'job_ids'           => 'nullable|array',
            'job_ids.*'         => 'integer',
            'application_ids'   => 'nullable|array',
            'application_ids.*' => 'integer',
            'statuses'          => 'nullable|array',
            'statuses.*'        => 'in:' . implode(',', array_keys(Application::STATUSES)),
            'format'            => 'nullable|in:' . implode(',', $this->exportManager->supportedFormats()),
        ]);

        $filter = ExportFilterDTO::fromRequest($request, $this->employer()->company_id);
        $groups = $this->dataService->collectGroupedByJob($filter);

        if ($groups->isEmpty()) {
            return back()->with('error', 'Vui lòng chọn ít nhất 1 tin tuyển dụng hoặc 1 ứng viên để tải xuống.');
        }

        $exporter = $this->exportManager->driver($filter->format);

        return $exporter->download($groups, 'Danh_sach_ung_vien_' . now()->format('Ymd_His'));
    }

    /** Tải file ZIP chứa CV ứng viên (chặn ngay nếu chọn dính tin bị khóa). */
    public function exportCvs(Request $request)
    {
        Gate::authorize('viewAny', Application::class);

        $request->validate([
            'job_ids'           => 'nullable|array',
            'job_ids.*'         => 'integer',
            'application_ids'   => 'nullable|array',
            'application_ids.*' => 'integer',
            'statuses'          => 'nullable|array',
            'statuses.*'        => 'in:' . implode(',', array_keys(Application::STATUSES)),
        ]);

        $filter = ExportFilterDTO::fromRequest($request, $this->employer()->company_id);
        $result = $this->cvArchiveService->buildZip($filter);

        return response()
            ->download($result['path'], $result['download_name'])
            ->deleteFileAfterSend(true);
    }

    /** API cho cột phải của giao diện 2 cột: lấy danh sách ứng viên theo 1 tin tuyển dụng. */
public function jobApplications(Request $request, Job $job): JsonResponse
    {
        Gate::authorize('manage', $job);

        $query = $job->applications()
            ->with([
                'candidate:id,user_id,ho_ten,so_nam_kinh_nghiem,trinh_do_hoc_van,muc_luong_mong_muon,province_id',
                'candidate.user:id,avatar_url',
                'candidate.province:id,ten_tinh',
            ])
            ->latest('ngay_ung_tuyen');

        $validStatuses = array_keys(Application::STATUSES);
        $statuses      = array_intersect((array) $request->input('statuses', []), $validStatuses);
        if ($statuses !== []) {
            $query->whereIn('trang_thai', $statuses);
        }

        $apps = $query->get()->map(function (Application $app) use ($job) {
            $app->setRelation('job', $job);
            $canViewFull = $app->canViewFullContact();

            return [
                'id'              => $app->id,
                'ho_ten'          => $app->candidate?->ho_ten ?? 'Ứng viên',
                'avatar_url'      => $app->candidate?->user?->avatar_url ?: asset('images/default-avatar.png'),
                'kinh_nghiem'     => $app->candidate?->so_nam_kinh_nghiem !== null ? $app->candidate->so_nam_kinh_nghiem . ' năm' : 'Chưa rõ',
                'luong'           => $app->candidate?->muc_luong_mong_muon ? number_format($app->candidate->muc_luong_mong_muon, 0, ',', '.') . ' ₫' : 'Thỏa thuận',
                'tinh'            => $app->candidate?->province?->ten_tinh ?? '—',
                'trang_thai'      => $app->trang_thai,
                'trang_thai_meta' => Application::STATUSES[$app->trang_thai] ?? null,
                'ngay_ung_tuyen'  => $app->ngay_ung_tuyen?->format('d/m/Y H:i'),
                'can_view_full'   => $canViewFull,
                'detail_url'      => route('employer.applications.show', $app),
                'popup_url'       => route('employer.applications.popup', $app),
            ];
        });

        return response()->json([
            'job' => [
                'id'            => $job->id,
                'tieu_de'       => $job->tieu_de,
                'can_view_full' => (bool) $job->quyen_xem_cv_day_du,
            ],
            'applications' => $apps,
        ]);
    }

    /** API cho Popup chi tiết ứng viên (chỉ trả dữ liệu được phép xem). */
    public function applicationPopup(Application $application): JsonResponse
    {
        $application->loadMissing('job');
        Gate::authorize('manage', $application);

        $full = $application->canViewFullContact();

        $application->load([
            'candidate.province:id,ten_tinh',
            'candidate.district:id,ten_quan_huyen',
            'candidate.experiences',
            'candidate.educations',
            'candidate.skills:id,ten_ky_nang',
            $full ? 'cv:id,ten_cv,loai' : 'cv:id,ten_cv,loai',
            $full ? 'candidate.user:id,email,phone,avatar_url' : 'candidate.user:id,avatar_url',
        ]);

        return response()->json([
            'id'             => $application->id,
            'can_view_full'  => $full,
            'ho_ten'         => $application->candidate?->ho_ten,
            'avatar_url'     => $application->candidate?->user?->avatar_url ?: asset('images/default-avatar.png'),
            'email'          => $application->display_email,
            'phone'          => $application->display_phone,
            'address'        => $application->display_address,
            'trang_thai'     => Application::STATUSES[$application->trang_thai] ?? null,
            'thu_gioi_thieu' => $full ? $application->thu_gioi_thieu : '******** (Đã ẩn theo gói)',
            'experiences'    => $application->candidate?->experiences ?? [],
            'educations'     => $application->candidate?->educations ?? [],
            'skills'         => ($application->candidate?->skills ?? collect())->pluck('ten_ky_nang'),
            'cv_url'         => $full ? route('employer.applications.cv', $application) : null,
            'show_url'       => route('employer.applications.show', $application),
        ]);
    }

    private function employer(): Employer
    {
        $employer = Auth::user()?->employer;
        abort_if(!$employer, 403, 'Tài khoản chưa liên kết với công ty.');

        return $employer;
    }
}