<?php

namespace App\Models\Concerns;

use App\Jobs\ProcessImageUpload;

trait DispatchesAsyncImageUploads
{
    public static function bootDispatchesAsyncImageUploads(): void
    {
        static::saved(function (self $model): void {
            $model->dispatchPendingImageUploads();
        });
    }

    public function dispatchPendingImageUploads(): void
    {
        $prefix = config('image-upload.temp_path_prefix');
        $modelConfig = config('image-upload.models')[static::class] ?? [];

        foreach ($modelConfig as $column => $settings) {
            $paths = $this->{$column};

            if (blank($paths)) {
                continue;
            }

            foreach (is_array($paths) ? $paths : [$paths] as $path) {
                if (! is_string($path) || ! str_starts_with($path, $prefix)) {
                    continue;
                }

                ProcessImageUpload::dispatch(
                    $this,
                    $column,
                    $path,
                    config('image-upload.final_disk'),
                    $settings['directory'] ?? '',
                    config('image-upload.temp_disk'),
                )->afterResponse();
            }
        }
    }
}
