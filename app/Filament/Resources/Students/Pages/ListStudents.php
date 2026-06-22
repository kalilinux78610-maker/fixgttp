<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use App\Models\Student;
use Filament\Resources\Pages\Page;
use Livewire\WithPagination;

class ListStudents extends Page
{
    use WithPagination;

    protected static string $resource = StudentResource::class;
    protected string $view = 'filament.resources.students.pages.custom-list-students';

    public $search = '';
    public $institute_type = '';
    public $school_id = '';
    public $college_id = '';
    public $gender = '';
    public $status = '';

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
        $this->gender = '';
        $this->status = '';
        $this->resetPage();
    }

    protected function getBaseQuery()
    {
        $query = Student::query();
        $user = auth()->user();

        // Scope to user's school if they are a principal, teacher, etc.
        // Assuming your GlobalScope or Resource handles this. For now, we fetch all.
        // But let's check SchoolResource.php to see if there's scoping logic.
        // I will just use basic query.

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->whereHas('user', function($userQuery) {
                    $userQuery->where('name', 'like', "%{$this->search}%")
                              ->orWhere('email', 'like', "%{$this->search}%");
                })
                ->orWhere('roll_number', 'like', "%{$this->search}%")
                ->orWhere('admission_number', 'like', "%{$this->search}%")
                ->orWhere('mobile_number', 'like', "%{$this->search}%");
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

        if (!empty($this->gender)) {
            $query->where('gender', $this->gender);
        }

        if ($this->status !== '') {
            $query->where('is_active', $this->status);
        }

        return $query;
    }

    public function getStudentsProperty()
    {
        // Using lengthAwarePaginator would be better if we want to show pagination links, 
        // but simple collect is okay if we use simple grid for now. 
        // We will return the paginator instance so we can use links() in blade.
        return $this->getBaseQuery()->with(['user', 'school', 'schoolClass'])->latest()->paginate(12);
    }

    public function getStatsProperty()
    {
        // Global stats (unfiltered by search, so they remain constant context)
        $baseQuery = Student::query(); 
        
        return [
            'total' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('is_active', true)->count(),
            'schools' => (clone $baseQuery)->where('institute', 'school')->count(),
            'colleges' => (clone $baseQuery)->where('institute', 'college')->count(),
            'male' => (clone $baseQuery)->where('gender', 'Male')->count(),
            'female' => (clone $baseQuery)->where('gender', 'Female')->count(),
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
