<?php

namespace App\Filament\Widgets;

use App\Models\School;
use Filament\Widgets\ChartWidget;

/**
 * Row 3 LEFT — Bar chart: Students per Institute.
 * columnSpan = 1 → sits at 50% on 2-column grid.
 */
class StudentsPerInstituteChart extends ChartWidget
{
    protected ?string $heading = 'Platform Users';

    protected ?string $description = 'Distribution of registered users by role';

    protected ?string $pollingInterval = null;

    protected static ?int $sort = 3;

    // 1 of 2 columns → left half
    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $roles = \Spatie\Permission\Models\Role::all();
        $labels = [];
        $data = [];

        if ($roles->count() > 0) {
            foreach ($roles as $role) {
                // Formatting role name (e.g. super_admin -> Super Admin)
                $label = \Illuminate\Support\Str::title(str_replace('_', ' ', $role->name));
                $labels[] = $label;
                $data[] = \App\Models\User::role($role->name)->count();
            }
        } else {
            // Fallback if no roles exist yet
            $labels = ['Admin', 'Principal', 'Faculty', 'Student'];
            $data = [1, 0, 0, 0];
        }

        // Vibrant solid colors matching the premium stat cards
        $palette = ['#505DFF', '#0AB780', '#A33AFF', '#FF7A00'];
        $colors = collect($labels)->map(fn ($_, $i) => $palette[$i % 4])->toArray();

        return [
            'datasets' => [
                [
                    'label'           => 'Users',
                    'data'            => $data,
                    'backgroundColor' => $colors,
                    'borderRadius'    => 6,
                    'borderSkipped'   => false,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => ['display' => false],
            ],
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'ticks'       => ['stepSize' => 1],
                    'grid'        => ['color' => 'rgba(0,0,0,0.05)'],
                ],
                'y' => [
                    'grid' => ['display' => false],
                ],
            ],
        ];
    }
}
