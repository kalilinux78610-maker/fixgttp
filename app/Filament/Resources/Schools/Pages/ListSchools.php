<?php

namespace App\Filament\Resources\Schools\Pages;

use App\Filament\Resources\Schools\SchoolResource;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Filament\Resources\Pages\Page;
use Livewire\WithPagination;

class ListSchools extends Page
{
    use WithPagination;

    protected static string $resource = SchoolResource::class;
    protected string $view = 'filament.resources.schools.pages.custom-list-schools';
    protected ?string $heading = 'Institutes';
    protected static ?string $title = 'Institutes';

    public $search = '';
    public $type = '';
    public $status = '';
    public $viewMode = 'grid'; // grid or list

    // Export configuration properties
    public $showExportModal = false;
    public $exportFormat = 'xlsx';
    public $exportColumns = [
        'institute', 'name', 'address', 'phone', 'email', 'principals.name', 'nationalCoordinators.name'
    ];

    public function downloadExport()
    {
        $exportParams = array_filter([
            'format' => $this->exportFormat,
            'search' => $this->search,
            'filters' => json_encode(array_filter([
                'institute' => $this->type !== '' ? ['value' => $this->type] : null,
                'is_active' => $this->status !== '' ? ['value' => $this->status] : null,
            ])),
            'columns' => implode(',', $this->exportColumns),
        ]);
        
        $this->showExportModal = false;
        
        // Return a redirect to the standard export controller
        return redirect()->route('export.schools', $exportParams);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingType()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'type', 'status']);
        $this->resetPage();
    }

    public function getSchoolsProperty()
    {
        $query = static::getResource()::getEloquentQuery();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%')
                  ->orWhere('institute', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->type)) {
            $query->where('institute', $this->type);
        }

        if ($this->status !== '') {
            $query->where('is_active', $this->status === '1');
        }

        return $query->paginate(12);
    }
    
    public function getStatsProperty()
    {
        $baseQuery = static::getResource()::getEloquentQuery();
        $schoolIds = (clone $baseQuery)->pluck('id');
        
        return [
            'total' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('is_active', true)->count(),
            'schools' => (clone $baseQuery)->where('institute', 'school')->count(),
            'colleges' => (clone $baseQuery)->where('institute', 'college')->count(), 
        ];
    }

    public function getMaxContentWidth(): \Filament\Support\Enums\Width | string | null
    {
        return '1440px';
    }
}
