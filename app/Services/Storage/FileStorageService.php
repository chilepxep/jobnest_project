<?php

namespace App\Services\Storage;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Filesystem\FilesystemAdapter;

class FileStorageService
{
    /**
     * Upload file mới và trả về đường dẫn tương đối lưu vào DB (VD: companies/logos/uuid.png).
     */
    public function upload(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $filename = Str::uuid()->toString() . '.' . $ext;
        $directory = trim($directory, '/');

        $path = $file->storeAs($directory, $filename, $disk);

        if ($path === false) {
            throw new \RuntimeException("Không thể lưu tệp vào thư mục [{$directory}].");
        }

        return $path;
    }

    /**
     * Thay thế file cũ bằng file mới:
     * - Upload file mới ngay để lấy đường dẫn lưu DB.
     * - Nếu đang ở trong DB::transaction(), đợi commit xong mới xóa file cũ (an toàn tuyệt đối).
     */
    public function replace(UploadedFile $newFile, ?string $oldPath, string $directory, string $disk = 'public'): string
    {
        $newPath = $this->upload($newFile, $directory, $disk);

        if ($oldPath) {
            if (DB::transactionLevel() > 0) {
                DB::afterCommit(fn () => $this->delete($oldPath, $disk));
            } else {
                $this->delete($oldPath, $disk);
            }
        }

        return $newPath;
    }

    /**
     * Xóa file an toàn (tự bỏ qua link ngoài http/https hoặc ảnh mặc định của hệ thống).
     */
    public function delete(?string $path, string $disk = 'public'): bool
    {
        $normalized = $this->normalizePath($path);

        if (!$normalized || str_starts_with($normalized, 'images/default-')) {
            return false;
        }

        if (Storage::disk($disk)->exists($normalized)) {
            return Storage::disk($disk)->delete($normalized);
        }

        return false;
    }

    /**
     * Chuyển đường dẫn lưu trong DB thành URL hiển thị trên web.
     */
   public function url(?string $path, ?string $defaultAsset = null, string $disk = 'public'): ?string
    {
        if (!$path) {
            return $defaultAsset ? asset($defaultAsset) : null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $normalized = $this->normalizePath($path);
        if (!$normalized) {
            return $defaultAsset ? asset($defaultAsset) : null;
        }

        /** @var FilesystemAdapter $adapter */
        $adapter = Storage::disk($disk);

        return $adapter->url($normalized);
    }

    /** Chuẩn hóa path nếu DB lỡ lưu kèm tiền tố /storage/ */
    private function normalizePath(?string $path): ?string
    {
        if (!$path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return null;
        }

        $clean = ltrim($path, '/');
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        return $clean !== '' ? $clean : null;
    }
}