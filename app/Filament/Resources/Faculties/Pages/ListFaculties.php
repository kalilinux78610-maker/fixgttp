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
    public $institute_type = '';
    public $school_id = '';
    public $college_id = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->institute_type = '';
        $this->school_id = '';
        $this->college_id = '';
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

        if (!empty($this->institute_type)) {
            $query->where('institute', $this->institute_type);
            
            if ($this->institute_type === 'school' && !empty($this->school_id)) {
                $query->where('school_id', $this->school_id);
            }
            if ($this->institute_type === 'college' && !empty($this->college_id)) {
                $query->where('school_id', $this->college_id);
            }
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
            'schools' => (clone $baseQuery)->where('institute', 'school')->count(),
            'colleges' => (clone $baseQuery)->where('institute', 'college')->count(), 
        ];
    }

    public function getSchoolsProperty()
    {
        $user = auth()->user();
        $query = \App\Models\School::query()->where('institute', 'school');
        if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
            //
        } elseif ($user->coordinatedSchools()->exists()) {
            $query->where('national_coordinator_id', $user->id);
        } elseif ($user->school_id) {
            $query->where('id', $user->school_id);
        }
        return $query->pluck('name', 'id');
    }

    public function getCollegesProperty()
    {
        $user = auth()->user();
        $query = \App\Models\School::query()->where('institute', 'college');
        if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
            //
        } elseif ($user->coordinatedSchools()->exists()) {
            $query->where('national_coordinator_id', $user->id);
        } elseif ($user->school_id) {
            $query->where('id', $user->school_id);
        }
        return $query->pluck('name', 'id');
    }
}
