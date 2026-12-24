<?php

namespace App\Services\ApplicationExport;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Job;
use App\Services\ApplicationExport\DTO\ExportFilterDTO;
use Illuminate\Support\Collection;

class ApplicationExportDataService
{
    /**
     * Trả về danh sách các nhóm (mỗi nhóm = 1 tin tuyển dụng kèm danh sách ứng viên đã format).
     *
     * @return Collection<int, array{job: Job, can_view_full: bool, rows: Collection}>
     */
    public function collectGroupedByJob(ExportFilterDTO $filter): Collection
    {
        $query = Application::query()
            ->whereHas('job', fn ($q) => $q->where('company_id', $filter->companyId))
            ->with([
                'job:id,company_id,tieu_de,quyen_xem_cv_day_du',
                'candidate.user:id,email,phone,avatar_url',
                'candidate.province:id,ten_tinh',
                'candidate.district:id,ten_quan_huyen',
                'candidate.skills:id,ten_ky_nang',
                'candidate.experiences',
                'candidate.educations',
            ])
            ->orderByDesc('ngay_ung_tuyen');

        if ($filter->isByApplications()) {
            $query->whereIn('id', $filter->applicationIds);
        } elseif ($filter->jobIds !== []) {
            $query->whereIn('job_id', $filter->jobIds);
        } else {
            return collect();
        }

        if ($filter->statuses !== []) {
            $query->whereIn('trang_thai', $filter->statuses);
        }

        $applications = $query->get();

        if (!$filter->isByApplications()) {
            $jobs = Job::where('company_id', $filter->companyId)
                ->whereIn('id', $filter->jobIds)
                ->orderByDesc('quyen_xem_cv_day_du')
                ->orderByDesc('created_at')
                ->get(['id', 'company_id', 'tieu_de', 'quyen_xem_cv_day_du']);

            $groupedApps = $applications->groupBy('job_id');

            return $jobs->map(function (Job $job) use ($groupedApps) {
                $apps = $groupedApps->get($job->id, collect());
                $allUnlocked = (bool) $job->quyen_xem_cv_day_du
                    || ($apps->isNotEmpty() && $apps->every(fn (Application $app) => $app->canViewFullContact()));

                return [
                    'job'           => $job,
                    'can_view_full' => $allUnlocked,
                    'rows'          => $apps->map(fn (Application $app) => $this->formatRow($app)),
                ];
            });
        }

        return $applications->groupBy('job_id')->map(function (Collection $apps) {
            /** @var Job $job */
            $job = $apps->first()->job;
            $allUnlocked = (bool) $job->quyen_xem_cv_day_du
                || $apps->every(fn (Application $app) => $app->canViewFullContact());

            return [
                'job'           => $job,
                'can_view_full' => $allUnlocked,
                'rows'          => $apps->map(fn (Application $app) => $this->formatRow($app)),
            ];
        })->values();
    }

    /**
     * Phân tích trước khi tải: trả về danh sách tin Full vs tin bị khóa để hiển thị thông báo cho HR.
     */
    public function inspectSelection(ExportFilterDTO $filter): array
    {
        $query = Application::query()
            ->whereHas('job', fn ($q) => $q->where('company_id', $filter->companyId))
            ->with('job:id,company_id,tieu_de,quyen_xem_cv_day_du');

        if ($filter->isByApplications()) {
            $query->whereIn('id', $filter->applicationIds);
        } elseif ($filter->jobIds !== []) {
            $query->whereIn('job_id', $filter->jobIds);
        } else {
            return ['full_jobs' => collect(), 'locked_jobs' => collect()];
        }

        if ($filter->statuses !== []) {
            $query->whereIn('trang_thai', $filter->statuses);
        }

        $applications = $query->get();

        // Xác định danh sách job cần kiểm tra
        $jobIds = $filter->isByApplications()
            ? $applications->pluck('job_id')->unique()->all()
            : $filter->jobIds;

        $jobs = Job::where('company_id', $filter->companyId)
            ->whereIn('id', $jobIds)
            ->orderByDesc('quyen_xem_cv_day_du')
            ->get(['id', 'tieu_de', 'quyen_xem_cv_day_du']);

        $appsByJob  = $applications->groupBy('job_id');
        $fullJobs   = collect();
        $lockedJobs = collect();

        foreach ($jobs as $job) {
            $jobApps = $appsByJob->get($job->id, collect());

            // Tin đã mở Full HOẶC tất cả ứng viên đang chọn trong tin này đều đã được mở khóa lẻ -> cho vào full_jobs
            $isEffectivelyFull = (bool) $job->quyen_xem_cv_day_du
                || ($jobApps->isNotEmpty() && $jobApps->every(fn (Application $app) => $app->canViewFullContact()));

            if ($isEffectivelyFull) {
                $fullJobs->push($job);
            } else {
                $lockedJobs->push($job);
            }
        }

        return [
            'full_jobs'   => $fullJobs->values(),
            'locked_jobs' => $lockedJobs->values(),
        ];
    }

    /** Chuẩn hóa 1 dòng dữ liệu ứng viên + Masking + Chống Formula Injection. */
    private function formatRow(Application $app): array
    {
        $candidate = $app->candidate;
        $full      = $app->canViewFullContact();
        $genders   = ['nam' => 'Nam', 'nu' => 'Nữ', 'khac' => 'Khác'];

        $email = $full
            ? ($candidate?->user?->email ?? 'Chưa cập nhật')
            : $this->maskEmail($candidate?->user?->email);

        $phone = $full
            ? ($candidate?->user?->phone ?? 'Chưa cập nhật')
            : $this->maskPhone($candidate?->user?->phone);

        $address = $this->formatAddress($candidate, $full);

        $experiencesText = ($candidate?->experiences ?? collect())
            ->map(fn ($e) => sprintf(
                '%s - %s (%s - %s)',
                $e->vi_tri_cong_viec,
                $e->ten_cong_ty,
                $e->tu_thang?->format('m/Y') ?? '?',
                $e->dang_lam_viec ? 'Hiện tại' : ($e->den_thang?->format('m/Y') ?? '?')
            ))
            ->implode("\n");

        $educationsText = ($candidate?->educations ?? collect())
            ->map(fn ($ed) => sprintf(
                '%s - %s (%s - %s)',
                $ed->ten_truong,
                $ed->chuyen_nganh ?? '',
                $ed->tu_nam,
                $ed->dang_hoc ? 'Hiện tại' : ($ed->den_nam ?? '?')
            ))
            ->implode("\n");

        $skillsText = ($candidate?->skills ?? collect())
            ->pluck('ten_ky_nang')
            ->implode(', ');

        return [
            'avatar_path'    => $this->resolveLocalAvatarPath($candidate?->user?->avatar_url),
            'ho_ten'         => $this->escapeFormula($candidate?->ho_ten ?? 'Ứng viên'),
            'trang_thai'     => Application::STATUSES[$app->trang_thai]['label'] ?? $app->trang_thai,
            'quyen_xem'      => $full ? 'Đầy đủ' : 'Đã che thông tin',
            'email'          => $this->escapeFormula($email),
            'phone'          => $this->escapeFormula($phone),
            'dia_chi'        => $this->escapeFormula($address),
            'gioi_tinh'      => $genders[$candidate?->gioi_tinh] ?? '—',
            'ngay_sinh'      => $candidate?->ngay_sinh?->format('d/m/Y') ?? '—',
            'kinh_nghiem'    => $candidate?->so_nam_kinh_nghiem !== null ? $candidate->so_nam_kinh_nghiem . ' năm' : 'Chưa rõ',
            'hoc_van'        => Candidate::EDUCATION_LABELS[$candidate?->trinh_do_hoc_van] ?? 'Chưa cập nhật',
            'luong_mong_muon'=> $candidate?->muc_luong_mong_muon ? number_format($candidate->muc_luong_mong_muon, 0, ',', '.') . ' ₫' : 'Thỏa thuận',
            'ky_nang'        => $this->escapeFormula($skillsText ?: '—'),
            'kinh_nghiem_ct' => $this->escapeFormula($experiencesText ?: '—'),
            'hoc_van_ct'     => $this->escapeFormula($educationsText ?: '—'),
            'thu_gioi_thieu' => $this->escapeFormula($full ? ($app->thu_gioi_thieu ?? '—') : '******** (Đã ẩn theo gói)'),
            'ghi_chu_noi_bo' => $this->escapeFormula($app->ghi_chu_noi_bo ?? ''),
            'ngay_ung_tuyen' => $app->ngay_ung_tuyen?->format('d/m/Y H:i') ?? '',
        ];
    }

    private function maskEmail(?string $email): string
    {
        if (!$email || !str_contains($email, '@')) {
            return '********@*****';
        }
        [$name, $domain] = explode('@', $email, 2);

        return mb_substr($name, 0, min(2, mb_strlen($name))) . '*****@' . $domain;
    }

    private function maskPhone(?string $phone): string
    {
        if (!$phone || strlen($phone) < 7) {
            return '**********';
        }

        return substr($phone, 0, 3) . '****' . substr($phone, -3);
    }

    private function formatAddress(?Candidate $candidate, bool $full): string
    {
        if (!$candidate) {
            return '—';
        }
        $area = collect([$candidate->district?->ten_quan_huyen, $candidate->province?->ten_tinh])->filter()->implode(', ');

        if (!$full) {
            return $area ? "****** ({$area})" : '********';
        }

        return collect([$candidate->dia_chi_chi_tiet, $area])->filter()->implode(', ') ?: 'Chưa cập nhật';
    }

    /** Tìm đường dẫn vật lý của ảnh đại diện; nếu không có hoặc lỗi -> dùng ảnh mặc định. */
    private function resolveLocalAvatarPath(?string $avatarUrl): string
    {
        $default = public_path('images/default-avatar.png');

        if (!$avatarUrl) {
            return $default;
        }

        // Hỗ trợ cả path tương đối trong storage/app/public hoặc public/
        $candidates = [
            public_path(ltrim($avatarUrl, '/')),
            storage_path('app/public/' . ltrim(str_replace('/storage/', '', $avatarUrl), '/')),
        ];

        foreach ($candidates as $path) {
            if (is_file($path) && @getimagesize($path) !== false) {
                return $path;
            }
        }

        return $default;
    }

    /** Chống lỗ hổng Excel Formula Injection (CSV/XLSX injection khi chuỗi bắt đầu bằng =, +, -, @). */
    private function escapeFormula(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'" . $value : $value;
    }
}