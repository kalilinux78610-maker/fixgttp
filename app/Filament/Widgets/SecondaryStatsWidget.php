<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use App\Models\Module;
use App\Models\Event;
use App\Models\Notice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Row 2 — Secondary system metrics.
 * Proper StatsOverviewWidget (NOT raw blade HTML).
 * Full-width, 4 compact stats: Courses, Modules, Events, Notices.
 */
class SecondaryStatsWidget extends BaseWidget
{
    protected ?string $pollingInterval = null;

    protected static ?int $sort = 2;

    protected string $view = 'filament.widgets.custom-stats-overview';

    // Full width — sits on its own row
    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $published = Course::where('status', 'published')->count();
        $total     = Course::count();

        return [
            Stat::make('Courses', $total)
                ->description($published . ' published')
                ->descriptionIcon('phosphor-book-open-fill')
                ->color('info')
                ->icon('phosphor-book-open'),

            Stat::make('Modules', Module::count())
                ->description('Across all courses')
                ->descriptionIcon('phosphor-stack-fill')
                ->color('cyan')
                ->icon('phosphor-stack'),

            Stat::make('Events', Event::count())
                ->description('Scheduled on platform')
                ->descriptionIcon('phosphor-calendar-fill')
                ->color('danger')
                ->icon('phosphor-calendar'),

            Stat::make('Notices', Notice::count())
                ->description('Published notices')
                ->descriptionIcon('phosphor-megaphone-fill')
                ->color('gray')
                ->icon('phosphor-megaphone'),
        ];
    }
}
