<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\Courses\CourseResource;
use App\Models\Course;
use Filament\Resources\Pages\Page;
use Livewire\WithPagination;

class ListCourses extends Page
{
    use WithPagination;

    protected static string $resource = CourseResource::class;
    protected string $view = 'filament.resources.courses.pages.custom-list-courses';

    public $search = '';
    public $status = '';
    public $enrollmentType = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->status = '';
        $this->enrollmentType = '';
        $this->resetPage();
    }

    protected function getBaseQuery()
    {
        $query = Course::query();

        if (!empty($this->search)) {
            $query->where('title', 'like', "%{$this->search}%")
                  ->orWhere('description', 'like', "%{$this->search}%");
        }

        if (!empty($this->status)) {
            $query->where('status', $this->status);
        }

        if (!empty($this->enrollmentType)) {
            $query->where('enrollment_type', $this->enrollmentType);
        }

        return $query;
    }

    public function getCoursesProperty()
    {
        return $this->getBaseQuery()->latest()->paginate(12);
    }

    public function getStatsProperty()
    {
        $baseQuery = Course::query(); 
        
        return [
            'total' => (clone $baseQuery)->count(),
            'published' => (clone $baseQuery)->where('status', 'published')->count(),
            'draft' => (clone $baseQuery)->where('status', 'draft')->count(),
            'open' => (clone $baseQuery)->where('enrollment_type', 'open')->count(),
        ];
    }
}
