<?php

namespace App\Services\ApplicationExport;

use App\Models\Application;
use App\Services\ApplicationExport\DTO\ExportFilterDTO;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Collection;
use ZipArchive;

class CvArchiveService
{
    private const CV_DISK = 'local';

    /**
     * Nén CV theo cấu trúc: RootFolder / Ten_Tin_Tuyen_Dung / AppID_TenUngVien.pdf
     * Chỉ chặn nếu trong danh sách đang chọn có hồ sơ chưa được mở khóa (cả cấp Tin lẫn mở khóa lẻ).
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
            if ($filter->applicationIds === []) {
                throw ValidationException::withMessages(['application_ids' => 'Vui lòng chọn ít nhất 1 ứng viên.']);
            }
            $query->whereIn('id', $filter->applicationIds);
        } else {
            if ($filter->jobIds === []) {
                throw ValidationException::withMessages(['job_ids' => 'Vui lòng chọn ít nhất 1 tin tuyển dụng.']);
            }
            $query->whereIn('job_id', $filter->jobIds);
        }

        if ($filter->statuses !== []) {
            $query->whereIn('trang_thai', $filter->statuses);
        }

        $applications = $query->orderBy('job_id')->get();
        if ($applications->isEmpty()) {
            throw ValidationException::withMessages(['cv' => 'Không có ứng viên nào khớp với bộ lọc để tải CV.']);
        }

        // CHỐT CHẶN THEO TỪNG HỒ SƠ: Cho phép nếu Tin mở Full HOẶC ứng viên đã mua lượt mở khóa lẻ
        $blockedApps = $applications->reject(fn (Application $app) => $app->canViewFullContact());

        if ($blockedApps->isNotEmpty()) {
            if ($filter->isByApplications()) {
                $names = $blockedApps
                    ->map(fn (Application $app) => "• {$app->candidate?->ho_ten} (Hồ sơ #{$app->id})")
                    ->implode("\n");

                throw ValidationException::withMessages([
                    'blocked_jobs' => "Không thể tải CV vì các hồ sơ sau chưa được mở khóa. Vui lòng bỏ chọn hoặc mở khóa trước:\n{$names}",
                ]);
            }

            $names = $blockedApps
                ->groupBy('job_id')
                ->map(fn (Collection $apps) => "• {$apps->first()->job?->tieu_de} (còn {$apps->count()} hồ sơ chưa mở khóa)")
                ->implode("\n");

            throw ValidationException::withMessages([
                'blocked_jobs' => "Không thể tải CV vì các tin sau còn hồ sơ chưa mở khóa. Bạn có thể chọn riêng từng ứng viên đã mở khóa ở cột bên phải:\n{$names}",
            ]);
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

        $addedCount = 0;

        foreach ($applications->groupBy('job_id') as $jobId => $apps) {
            $job       = $apps->first()->job;
            $subFolder = $rootFolder . '/' . $jobId . '_' . Str::limit(Str::slug($job->tieu_de, '_'), 50, '');
            $missing   = [];

            foreach ($apps as $app) {
                $cv       = $app->cv;
                $fullPath = $this->resolveCvFilePath($cv);

                if (!$fullPath) {
                    $reason = ($cv && $cv->loai === 'tao_tren_he_thong')
                        ? 'CV tạo trên hệ thống chưa xuất tệp PDF (vui lòng mở xem trực tiếp ở trang chi tiết hồ sơ).'
                        : 'Không tìm thấy tệp CV trên máy chủ.';
                    $missing[] = "- {$app->candidate?->ho_ten} (Hồ sơ #{$app->id}): {$reason}";
                    continue;
                }

                $ext      = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) ?: 'pdf';
                $fileName = $app->id . '_' . (Str::slug($app->candidate?->ho_ten ?? 'ung_vien', '_') ?: 'cv') . ".{$ext}";

                $zip->addFile($fullPath, "{$subFolder}/{$fileName}");
                $addedCount++;
            }

            if ($missing !== []) {
                $zip->addFromString("{$subFolder}/LUU_Y_THIEU_CV.txt", implode("\n", $missing));
            }
        }

        $zip->close();

        if ($addedCount === 0) {
            @unlink($zipPath);
            throw ValidationException::withMessages(['cv' => 'Các ứng viên đã chọn không có tệp CV hợp lệ nào để nén tải xuống.']);
        }

        return [
            'path'          => $zipPath,
            'download_name' => "{$rootFolder}.zip",
        ];
    }

    /**
     * Tìm đường dẫn vật lý thực tế của tệp CV trên cả disk 'public' và 'local'.
     */
    private function resolveCvFilePath($cv): ?string
    {
        if (!$cv || empty($cv->file_url)) {
            return null;
        }

        $rawPath        = ltrim((string) $cv->file_url, '/');
        $normalizedPath = ltrim(preg_replace('#^(storage|public)/#', '', $rawPath), '/');
        $pathsToTry     = array_unique(array_filter([$rawPath, $normalizedPath]));

        foreach (['public', self::CV_DISK] as $diskName) {
            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk($diskName);

            foreach ($pathsToTry as $candidatePath) {
                if ($disk->exists($candidatePath)) {
                    $fullPath = $disk->path($candidatePath);
                    if (is_file($fullPath)) {
                        return $fullPath;
                    }
                }
            }
        }

        return null;
    }
}