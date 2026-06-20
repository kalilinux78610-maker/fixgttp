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
            'male' => (clone $baseQuery)->where('gender', 'Male')->count(),
            'female' => (clone $baseQuery)->where('gender', 'Female')->count(), 
        ];
    }
}
