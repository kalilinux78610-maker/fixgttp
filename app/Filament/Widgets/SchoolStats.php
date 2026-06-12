<?php

namespace App\Filament\Widgets;

use App\Models\School;
use App\Models\User;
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
            $facultyCount = \App\Models\Faculty::count();
            $studentCount = \App\Models\Student::count();

            return [
                Stat::make('Total Institutes', $schoolCount)
                    ->icon('heroicon-o-building-library'),

                Stat::make('Total Principals', $principalCount)
                    ->icon('heroicon-o-user'),

                Stat::make('Total Faculty', $facultyCount)
                    ->icon('heroicon-o-users'),

                Stat::make('Total Students', $studentCount)
                    ->icon('heroicon-o-academic-cap'),
            ];
        }

        if ($user->hasRole('Principal')) {

            $schoolCount = School::where('id', $user->school_id)->count();

            $facultyCount = \App\Models\Faculty::where('school_id', $user->school_id)->count();

            $studentCount = \App\Models\Student::where('school_id', $user->school_id)->count();

            return [
                Stat::make('Total Institute', $schoolCount)
                    ->icon('heroicon-o-building-library'),

                Stat::make('Total Faculty', $facultyCount)
                    ->icon('heroicon-o-users'),

                Stat::make('Total Students', $studentCount)
                    ->icon('heroicon-o-academic-cap'),
            ];
        }

        if ($user->hasRole('National Coordinator')) {
            $schoolIds = $user->coordinatedSchools()->pluck('schools.id');

            $schoolCount = $schoolIds->count();

            $facultyCount = \App\Models\Faculty::whereIn('school_id', $schoolIds)->count();

            $studentCount = \App\Models\Student::whereIn('school_id', $schoolIds)->count();

            return [
                Stat::make('Allocated Institutes', $schoolCount)
                    ->icon('heroicon-o-building-library'),

                Stat::make('Total Faculty', $facultyCount)
                    ->icon('heroicon-o-users'),

                Stat::make('Total Students', $studentCount)
                    ->icon('heroicon-o-academic-cap'),
            ];
        }

        return [];
    }
}