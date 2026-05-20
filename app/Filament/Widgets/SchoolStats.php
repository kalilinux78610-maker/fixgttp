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

        if ($user->hasRole('Super Admin') || $user->hasRole('National Coordinator') || $user->hasRole('Admin')) {

            $schoolCount = School::count();
            $principalCount = User::role('Principal')->count();
            $facultyCount = User::role('Faculty')->count();
            $studentCount = User::role('Student')->count();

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

            $facultyCount = User::role('Faculty')
                ->where('school_id', $user->school_id)
                ->count();

            $studentCount = User::role('Student')
                ->where('school_id', $user->school_id)
                ->count();

            return [
                Stat::make('Total Institute', $schoolCount)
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