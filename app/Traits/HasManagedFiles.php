<?php

namespace App\Traits;

use App\Services\Storage\FileStorageService;
use Illuminate\Database\Eloquent\Model;

trait HasManagedFiles
{
    public static function bootHasManagedFiles(): void
    {
        call_user_func([static::class, 'deleted'], function (Model $model): void {
            if (method_exists($model, 'isForceDeleting') && !$model->isForceDeleting()) {
                return;
            }

            $storage = app(FileStorageService::class);
            $files = property_exists($model, 'managedFiles') ? $model->managedFiles : [];

            foreach ($files as $column => $disk) {
                $storage->delete($model->getRawOriginal($column), $disk);
            }
        });
    }

    protected function resolveManagedFileUrl(string $column, ?string $defaultAsset = null, string $disk = 'public'): ?string
    {
        return app(FileStorageService::class)->url(
            $this->attributes[$column] ?? null,
            $defaultAsset,
            $disk
        );
    }
}