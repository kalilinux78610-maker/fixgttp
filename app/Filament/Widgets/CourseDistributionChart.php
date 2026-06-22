<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use Filament\Widgets\ChartWidget;

/**
 * Row 3 RIGHT — Doughnut chart: Course status distribution.
 * columnSpan = 1 → sits at 50% on 2-column grid.
 */
class CourseDistributionChart extends ChartWidget
{
    protected ?string $heading = 'Course Distribution';

    protected ?string $description = 'Breakdown of courses by status';

    protected ?string $pollingInterval = null;

    protected static ?int $sort = 4;

    // 1 of 2 columns → right half
    protected int|string|array $columnSpan = 1;

    // Prevents the giant-doughnut trap — strict max canvas height
    protected ?string $maxHeight = '250px';

    protected function getData(): array
    {
        $published = Course::where('status', 'published')->count();
        $draft     = Course::where('status', 'draft')->count();
        $archived  = Course::where('status', 'archived')->count();

        return [
            'datasets' => [
                [
                    'data'            => [$published, $draft, $archived],
                    'backgroundColor' => ['#0AB780', '#FF7A00', '#A33AFF'], // Published=Green, Draft=Orange, Archived=Purple
                    'hoverOffset'     => 8,
                    'borderWidth'     => 0,
                    'borderRadius'    => 6,
                ],
            ],
            'labels' => ['Published', 'Draft', 'Archived'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels'   => [
                        'padding'   => 14,
                        'boxWidth'  => 12,
                        'boxHeight' => 12,
                        'font'      => ['size' => 12],
                    ],
                ],
            ],
            'cutout' => '80%',
        ];
    }
}
