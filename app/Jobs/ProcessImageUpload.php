<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Throwable;

class ProcessImageUpload implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(
        public Model $model,
        public string $column,
        public string $tempPath,
        public string $finalDisk = 'public',
        public string $finalDirectory = '',
        public string $tempDiskName = 'public',
    ) {}

    public function handle(): void
    {
        $tempDisk = Storage::disk($this->tempDiskName);
        $finalStorage = Storage::disk($this->finalDisk);

        if (! $tempDisk->exists($this->tempPath)) {
            return;
        }

        $manager = new ImageManager(new Driver());
        $finalPath = null;

        try {
            $image = $manager->read($tempDisk->get($this->tempPath));
            $image->scaleDown(width: 1200);
            $optimizedData = $image->toJpeg(80)->toString();

            $filename = uniqid('img_', true).'.jpg';
            $finalPath = trim($this->finalDirectory, '/').'/'.$filename;

            $finalStorage->put($finalPath, $optimizedData);

            DB::transaction(function () use ($finalPath): void {
                $model = $this->model->newQuery()
                    ->whereKey($this->model->getKey())
                    ->lockForUpdate()
                    ->first();

                if (! $model) {
                    return;
                }

                $value = $model->{$this->column};

                if (is_array($value)) {
                    $model->{$this->column} = array_values(array_map(
                        fn (mixed $path): mixed => $path === $this->tempPath ? $finalPath : $path,
                        $value,
                    ));
                } else {
                    $model->{$this->column} = $finalPath;
                }

                $model->saveQuietly();
            });

            $tempDisk->delete($this->tempPath);
        } catch (Throwable $e) {
            if ($finalPath && $finalStorage->exists($finalPath)) {
                $finalStorage->delete($finalPath);
            }

            Log::error('Image processing failed', [
                'model' => $this->model::class,
                'id' => $this->model->getKey(),
                'temp_path' => $this->tempPath,
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
