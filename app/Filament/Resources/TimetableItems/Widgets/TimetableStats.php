<?php

namespace App\Filament\Resources\TimetableItems\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\TimetableItem;

class TimetableStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Periods', TimetableItem::count()),
            Stat::make('Total Teachers', TimetableItem::distinct('teacher_id')->count()),
            Stat::make('Total Classes', TimetableItem::distinct('class_id')->count()),
        ];
    }
}