<?php

namespace Modules\CertificateBuilder\App\Filament\Pages;

use Filament\Pages\Page;
use Modules\CertificateBuilder\App\Models\CertificateBuilder;
use App\Models\Course;

class CertificateBuilderEditor extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'certificatebuilder::filament.pages.certificate-builder-editor';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'certificate-builder/editor/{template?}';

    public $template;
    public $courses;
    public $isNewDraft = false;

    public function mount($template = null)
    {
        if ($template) {
            $this->template = CertificateBuilder::with('courses')->findOrFail($template);
            // Check if it's a fresh draft by looking at created_at and items count
            if ($this->template->title === 'New Certificate Template' && $this->template->items()->count() === 0) {
                $this->isNewDraft = true;
            }
        } else {
            $draft = new CertificateBuilder();
            $draft->title = 'New Certificate Template';
            $draft->save();
            $this->redirect(static::getUrl(['template' => $draft->id]));
        }
        
        $this->courses = Course::all();
    }
}
