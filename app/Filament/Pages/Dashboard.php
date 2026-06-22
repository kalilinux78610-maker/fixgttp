<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use App\Filament\Widgets\SchoolStats;
use App\Filament\Widgets\SecondaryStatsWidget;
use App\Filament\Widgets\StudentsPerInstituteChart;
use App\Filament\Widgets\CourseDistributionChart;
use App\Filament\Widgets\LatestActivityWidget;

class Dashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected string $view = 'filament.pages.dashboard';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('view_dashboard') ?? false;
    }

    /**
     * 2-column grid:
     *   - Hero stats (SchoolStats)    → full width (columnSpan = full)
     *   - Secondary stats             → full width (columnSpan = full)
     *   - Bar chart  (left)           → span 1  (50%)
     *   - Doughnut   (right)          → span 1  (50%)
     *   - Latest activity             → full width (columnSpan = full)
     */
    public function getColumns(): int|string|array
    {
        return 2;
    }

    protected function getHeaderWidgets(): array
    {
        return [
            SchoolStats::class,
            SecondaryStatsWidget::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            StudentsPerInstituteChart::class,
            CourseDistributionChart::class,
            LatestActivityWidget::class,
        ];
    }
}