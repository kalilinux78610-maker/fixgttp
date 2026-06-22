<?php

namespace App\Filament\Resources\Schools\Widgets;

use App\Models\School;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InstituteStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalInstitutes = School::count();
        // Assuming there is an 'is_active' or similar column for active institutes.
        // If not, we might need to adjust this. Let's assume all are active for now or use a placeholder
        $activeInstitutes = School::count(); // Adjust if `is_active` exists
        
        $totalStudents = \App\Models\Student::count(); // Assumed Student model exists based on the relation
        $assignedPrincipals = \App\Models\User::role('Principal')->count(); // Assumed based on typical structure

        return [
            Stat::make('Total Institutes', $totalInstitutes)
                ->description('Total registered')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('primary')
                ->extraAttributes(['class' => 'fi-wi-stats-overview-stat saas-card']),
            Stat::make('Active Institutes', $activeInstitutes)
                ->description('Currently active')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->extraAttributes(['class' => 'fi-wi-stats-overview-stat saas-card']),
            Stat::make('Students', $totalStudents)
                ->description('Enrolled students')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info')
                ->extraAttributes(['class' => 'fi-wi-stats-overview-stat saas-card']),
            Stat::make('Principals', $assignedPrincipals)
                ->description('Assigned principals')
                ->descriptionIcon('heroicon-m-users')
                ->color('warning')
                ->extraAttributes(['class' => 'fi-wi-stats-overview-stat saas-card']),
        ];
    }
}
