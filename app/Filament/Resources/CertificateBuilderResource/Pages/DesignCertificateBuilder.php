<?php

namespace App\Filament\Resources\CertificateBuilderResource\Pages;

use App\Filament\Resources\CertificateBuilderResource;
use Filament\Resources\Pages\Page;
use Modules\CertificateBuilder\app\Models\CertificateBuilder;
use App\Models\Course;

class DesignCertificateBuilder extends Page
{
    protected static string $resource = CertificateBuilderResource::class;

    protected string $view = 'certificatebuilder::design';

    public $record;
    public $certificate;
    public $certificateItems;
    public $courses;
    public $selectedCourseIds;

    public function mount($record): void
    {
        $this->record = $record;
        $this->certificate = CertificateBuilder::findOrFail($record);
        $this->certificateItems = $this->certificate->items;
        $this->courses = Course::orderBy('title')->get();
        $this->selectedCourseIds = $this->certificate->courses->pluck('id')->toArray();
    }

    public function saveLayout($json, $thumbnail, $orientation)
    {
        $this->certificate->canvas_json = $json;
        $this->certificate->orientation = $orientation;
        
        if ($thumbnail) {
            $thumbnailData = $thumbnail;
            if (preg_match('/^data:image\/(\w+);base64,/', $thumbnailData, $type)) {
                $thumbnailData = substr($thumbnailData, strpos($thumbnailData, ',') + 1);
                $type = strtolower($type[1]);
                if (in_array($type, ['jpg', 'jpeg', 'gif', 'png', 'webp'])) {
                    $thumbnailData = base64_decode($thumbnailData);
                    $fileName = 'thumb_' . time() . '.' . $type;
                    $path = public_path('uploads/custom-images/');
                    if (!\File::isDirectory($path)) {
                        \File::makeDirectory($path, 0777, true, true);
                    }
                    \File::put($path . $fileName, $thumbnailData);
                    
                    if ($this->certificate->thumbnail && \File::exists(public_path($this->certificate->thumbnail))) {
                        \File::delete(public_path($this->certificate->thumbnail));
                    }
                    $this->certificate->thumbnail = 'uploads/custom-images/' . $fileName;
                }
            }
        }
        
        $this->certificate->save();
        
        \Filament\Notifications\Notification::make()
            ->title('Saved successfully')
            ->body('Certificate layout has been updated.')
            ->success()
            ->send();
    }
}
