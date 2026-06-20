<?php

namespace App\Filament\Resources\SchoolClasses\Pages;

use App\Filament\Resources\SchoolClasses\SchoolClassResource;
use App\Models\SchoolClass;
use Filament\Resources\Pages\Page;
use Livewire\WithPagination;

class ListSchoolClasses extends Page
{
    use WithPagination;

    protected static string $resource = SchoolClassResource::class;
    protected string $view = 'filament.resources.school-classes.pages.custom-list-classes';

    public $search = '';
    public $instituteType = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->instituteType = '';
        $this->resetPage();
    }

    protected function getBaseQuery()
    {
        $query = SchoolClass::query();

        if (!empty($this->search)) {
            $query->where('name', 'like', "%{$this->search}%")
                  ->orWhere('section', 'like', "%{$this->search}%")
                  ->orWhere('department', 'like', "%{$this->search}%")
                  ->orWhere('program', 'like', "%{$this->search}%");
        }

        if (!empty($this->instituteType)) {
            $query->where('institute', $this->instituteType);
        }

        return $query;
    }

    public function getClassesProperty()
    {
        return $this->getBaseQuery()->with(['school'])->latest()->paginate(12);
    }

    public function getStatsProperty()
    {
        $baseQuery = SchoolClass::query(); 
        
        return [
            'total' => (clone $baseQuery)->count(),
            'school' => (clone $baseQuery)->where('institute', 'school')->count(),
            'college' => (clone $baseQuery)->where('institute', 'college')->count(),
        ];
    }
}
