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

        if ($user->hasRole('Super Admin')) {
            $schoolCount = School::count();
            $principalCount = User::role('Principal')->count();
        } else {
            $schoolCount = School::where('id', $user->school_id)->count();

            $principalCount = User::role('Principal')
                ->where('school_id', $user->school_id)
                ->count();
        }

        return [
            Stat::make('Total Schools', $schoolCount)
                ->description('All registered schools')
                ->icon('heroicon-o-academic-cap'),

            Stat::make('Total Principals', $principalCount)
                ->description('All assigned principals')
                ->icon('heroicon-o-user'),
        ];
    }
}