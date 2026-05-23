<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProcessImageUpload implements ShouldQueue
{
    use Queueable;

    public $model;
    public $column;
    public $tempPath;
    public $tempDiskName;
    public $finalDisk;
    public $finalDirectory;

    /**
     * Create a new job instance.
     */
    public function __construct($model, string $column, string $tempPath, string $finalDisk = 'public', string $finalDirectory = '', string $tempDiskName = 'local')
    {
        $this->model = $model;
        $this->column = $column;
        $this->tempPath = $tempPath;
        $this->finalDisk = $finalDisk;
        $this->finalDirectory = $finalDirectory;
        $this->tempDiskName = $tempDiskName;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $tempDisk = Storage::disk($this->tempDiskName);
        $finalStorage = Storage::disk($this->finalDisk);

        // If the temporary file doesn't exist, we can't do anything
        if (!$tempDisk->exists($this->tempPath)) {
            return;
        }

        // Prepare ImageManager
        $manager = new ImageManager(new Driver());

        try {
            $imageContents = $tempDisk->get($this->tempPath);
            $image = $manager->read($imageContents);

            // Optimization logic: resize if larger than 1200px width, encode to jpg 80% quality
            $image->scaleDown(width: 1200);
            $optimizedData = $image->toJpeg(80)->toString();

            // Generate a final filename
            $extension = 'jpg';
            $filename = uniqid('img_', true) . '.' . $extension;
            $finalPath = trim($this->finalDirectory, '/') . '/' . $filename;

            // Store optimized image
            $finalStorage->put($finalPath, $optimizedData);

            // Update model
            $this->model->{$this->column} = $finalPath;
            $this->model->saveQuietly(); // Use saveQuietly to prevent triggering observers again if any

            // Clean up temporary file
            $tempDisk->delete($this->tempPath);

        } catch (\Exception $e) {
            // Log the error or handle it
            \Log::error('Image processing failed: ' . $e->getMessage());
        }
    }
}
