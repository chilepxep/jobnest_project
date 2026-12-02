<?php

namespace App\Services\ApplicationExport;

use App\Models\Application;
use App\Models\Job;
use App\Services\ApplicationExport\DTO\ExportFilterDTO;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class CvArchiveService
{
    private const CV_DISK = 'local';

    /**
     * Nén CV theo cấu trúc: RootFolder / Ten_Tin_Tuyen_Dung / AppID_TenUngVien.pdf
     * Ném ValidationException nếu có bất kỳ tin nào không cho phép tải CV.
     *
     * @return array{path: string, download_name: string}
     */
    public function buildZip(ExportFilterDTO $filter): array
    {
        $query = Application::query()
            ->whereHas('job', fn ($q) => $q->where('company_id', $filter->companyId))
            ->with([
                'job:id,company_id,tieu_de,quyen_xem_cv_day_du',
                'candidate:id,ho_ten',
                'cv:id,ten_cv,loai,file_url',
            ]);

        if ($filter->isByApplications()) {
            $query->whereIn('id', $filter->applicationIds);
            $selectedJobs = Job::where('company_id', $filter->companyId)
                ->whereIn('id', (clone $query)->distinct()->pluck('job_id'))
                ->get(['id', 'tieu_de', 'quyen_xem_cv_day_du']);
        } else {
            if ($filter->jobIds === []) {
                throw ValidationException::withMessages(['job_ids' => 'Vui lòng chọn ít nhất 1 tin tuyển dụng.']);
            }
            $query->whereIn('job_id', $filter->jobIds);
            $selectedJobs = Job::where('company_id', $filter->companyId)
                ->whereIn('id', $filter->jobIds)
                ->get(['id', 'tieu_de', 'quyen_xem_cv_day_du']);
        }

        // CHỐT CHẶN NGHIÊM NGẶT: Phát hiện bất kỳ tin nào bị khóa -> chặn ngay và liệt kê rõ tên tin
        $blockedJobs = $selectedJobs->where('quyen_xem_cv_day_du', false);
        if ($blockedJobs->isNotEmpty()) {
            $names = $blockedJobs->pluck('tieu_de')->map(fn ($t) => "• {$t}")->implode("\n");

            throw ValidationException::withMessages([
                'blocked_jobs' => "Không thể tải CV vì các tin tuyển dụng sau chưa mở khóa xem Full CV. Vui lòng bỏ chọn:\n{$names}",
            ]);
        }

        if ($filter->statuses !== []) {
            $query->whereIn('trang_thai', $filter->statuses);
        }

        $applications = $query->orderBy('job_id')->get();
        if ($applications->isEmpty()) {
            throw ValidationException::withMessages(['cv' => 'Không có ứng viên nào khớp với bộ lọc để tải CV.']);
        }

        $timestamp  = now()->format('Ymd_His');
        $rootFolder = "CV_UngVien_{$timestamp}";
        $tempDir    = storage_path('app/private/temp_exports');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $zipPath = "{$tempDir}/{$rootFolder}_" . Str::random(6) . '.zip';
        $zip     = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Không thể khởi tạo tệp nén ZIP.');
        }

        $disk       = Storage::disk(self::CV_DISK);
        $addedCount = 0;

        foreach ($applications->groupBy('job_id') as $jobId => $apps) {
            $job       = $apps->first()->job;
            $subFolder = $rootFolder . '/' . $jobId . '_' . Str::limit(Str::slug($job->tieu_de, '_'), 50, '');
            $missing   = [];

            foreach ($apps as $app) {
                $cv = $app->cv;
                if (!$cv || $cv->loai !== 'tai_len' || !$cv->file_url || !$disk->exists($cv->file_url)) {
                    $missing[] = "- {$app->candidate?->ho_ten} (Hồ sơ #{$app->id}): Không có tệp CV tải lên.";
                    continue;
                }

                $ext      = pathinfo($cv->file_url, PATHINFO_EXTENSION) ?: 'pdf';
                $fileName = $app->id . '_' . (Str::slug($app->candidate?->ho_ten ?? 'ung_vien', '_') ?: 'cv') . ".{$ext}";
                $fullPath = storage_path('app/private/' . ltrim($cv->file_url, '/'));

                if (is_file($fullPath)) {
                    $zip->addFile($fullPath, "{$subFolder}/{$fileName}");
                    $addedCount++;
                }
            }

            if ($missing !== []) {
                $zip->addFromString("{$subFolder}/LUU_Y_THIEU_CV.txt", implode("\n", $missing));
            }
        }

        $zip->close();

        if ($addedCount === 0) {
            @unlink($zipPath);
            throw ValidationException::withMessages(['cv' => 'Các ứng viên đã chọn không có tệp CV tải lên nào hợp lệ.']);
        }

        return [
            'path'          => $zipPath,
            'download_name' => "{$rootFolder}.zip",
        ];
    }
}