<?php

namespace App\Filament\Resources\Faculties\Pages;

use App\Filament\Resources\Faculties\FacultyResource;
use App\Models\Faculty;
use Filament\Resources\Pages\Page;
use Livewire\WithPagination;

class ListFaculties extends Page
{
    use WithPagination;

    protected static string $resource = FacultyResource::class;
    protected string $view = 'filament.resources.faculties.pages.custom-list-faculties';

    public $search = '';
    public $gender = '';
    public $status = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->gender = '';
        $this->status = '';
        $this->resetPage();
    }

    protected function getBaseQuery()
    {
        $query = Faculty::query();

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->whereHas('user', function($userQuery) {
                    $userQuery->where('name', 'like', "%{$this->search}%")
                              ->orWhere('email', 'like', "%{$this->search}%");
                })
                ->orWhere('roll_number', 'like', "%{$this->search}%");
            });
        }

        if (!empty($this->gender)) {
            $query->where('gender', $this->gender);
        }

        if ($this->status !== '') {
            $query->where('is_active', $this->status);
        }

        return $query;
    }

    public function getFacultiesProperty()
    {
        return $this->getBaseQuery()->with(['user', 'school'])->latest()->paginate(12);
    }

    public function getStatsProperty()
    {
        $baseQuery = Faculty::query(); 
        
        return [
            'total' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('is_active', true)->count(),
            'male' => (clone $baseQuery)->where('gender', 'Male')->count(),
            'female' => (clone $baseQuery)->where('gender', 'Female')->count(), 
        ];
    }
}
