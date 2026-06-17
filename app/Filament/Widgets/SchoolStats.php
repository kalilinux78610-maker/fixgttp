<?php

namespace App\Filament\Widgets;

use App\Models\School;
use App\Models\User;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\Course;
use App\Models\Module;
use App\Models\Event;
use App\Models\Notice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolStats extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();

        if ($user->hasRole('Super Admin')  || $user->hasRole('Admin')) {

            $schoolCount = School::count();
            $principalCount = User::role('Principal')->count();
            $facultyCount = Faculty::count();
            $studentCount = Student::count();
            $courseCount = Course::count();
            $moduleCount = Module::count();
            $eventCount = Event::count();
            $noticeCount = Notice::count();

            return [
                Stat::make('Institutes', $schoolCount)->icon('heroicon-o-building-library'),
                Stat::make('Principals', $principalCount)->icon('heroicon-o-user'),
                Stat::make('Faculties', $facultyCount)->icon('heroicon-o-users'),
                Stat::make('Students', $studentCount)->icon('heroicon-o-academic-cap'),
                Stat::make('Courses', $courseCount)->icon('heroicon-o-book-open'),
                Stat::make('Modules', $moduleCount)->icon('heroicon-o-square-3-stack-3d'),
                Stat::make('Events', $eventCount)->icon('heroicon-o-calendar'),
                Stat::make('Notices', $noticeCount)->icon('heroicon-o-megaphone'),
            ];
        }

        if ($user->hasRole('Principal')) {

            $schoolCount = School::where('id', $user->school_id)->count();
            $facultyCount = Faculty::where('school_id', $user->school_id)->count();
            $studentCount = Student::where('school_id', $user->school_id)->count();
            $courseCount = Course::count();
            $moduleCount = Module::count();
            $eventCount = Event::count();
            $noticeCount = Notice::count();

            return [
                Stat::make('Institute', $schoolCount)->icon('heroicon-o-building-library'),
                Stat::make('Faculties', $facultyCount)->icon('heroicon-o-users'),
                Stat::make('Students', $studentCount)->icon('heroicon-o-academic-cap'),
                Stat::make('Courses', $courseCount)->icon('heroicon-o-book-open'),
                Stat::make('Modules', $moduleCount)->icon('heroicon-o-square-3-stack-3d'),
                Stat::make('Events', $eventCount)->icon('heroicon-o-calendar'),
                Stat::make('Notices', $noticeCount)->icon('heroicon-o-megaphone'),
            ];
        }

        if ($user->hasRole('National Coordinator')) {
            $schoolIds = $user->coordinatedSchools()->pluck('schools.id');

            $schoolCount = $schoolIds->count();
            $facultyCount = Faculty::whereIn('school_id', $schoolIds)->count();
            $studentCount = Student::whereIn('school_id', $schoolIds)->count();
            $courseCount = Course::count();
            $moduleCount = Module::count();
            $eventCount = Event::count();
            $noticeCount = Notice::count();

            return [
                Stat::make('Allocated Institutes', $schoolCount)->icon('heroicon-o-building-library'),
                Stat::make('Faculties', $facultyCount)->icon('heroicon-o-users'),
                Stat::make('Students', $studentCount)->icon('heroicon-o-academic-cap'),
                Stat::make('Courses', $courseCount)->icon('heroicon-o-book-open'),
                Stat::make('Modules', $moduleCount)->icon('heroicon-o-square-3-stack-3d'),
                Stat::make('Events', $eventCount)->icon('heroicon-o-calendar'),
                Stat::make('Notices', $noticeCount)->icon('heroicon-o-megaphone'),
            ];
        }

        return [];
    }
}