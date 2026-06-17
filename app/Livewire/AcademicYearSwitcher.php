<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\AcademicYear;

class AcademicYearSwitcher extends Component
{
    public $academicYearId;

    public function mount()
    {
        // Try to get from session, otherwise fallback to the most recent active year
        $this->academicYearId = session('academic_year_id');

        if (!$this->academicYearId) {
            $defaultYear = AcademicYear::where('is_active', true)->latest()->first();
            if ($defaultYear) {
                $this->academicYearId = $defaultYear->id;
                session(['academic_year_id' => $this->academicYearId]);
            }
        }
    }

    public function updatedAcademicYearId($value)
    {
        session(['academic_year_id' => $value]);
        // Instruct Livewire/Filament to reload the page to apply the new scope
        $this->redirect(request()->header('Referer'));
    }

    public function render()
    {
        $years = AcademicYear::orderByDesc('start_date')->get();

        return view('livewire.academic-year-switcher', [
            'years' => $years
        ]);
    }
}
