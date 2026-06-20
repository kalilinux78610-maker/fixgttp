<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestActivityWidget extends BaseWidget
{
    // TableWidget::$heading IS static in Filament 5 — keep static
    protected static ?string $heading = 'Recent Activity';

    // CanPoll::$pollingInterval is non-static — light 60s poll, 1 query
    protected ?string $pollingInterval = '60s';

    protected static ?int $sort = 5;

    // Widget::$columnSpan is non-static
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Student::query()
                    ->with(['user', 'school'])
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Student')
                    ->icon('phosphor-user-circle-fill')
                    ->iconColor('success')
                    ->weight(\Filament\Support\Enums\FontWeight::Medium)
                    ->searchable(false),

                Tables\Columns\TextColumn::make('school.name')
                    ->label('Institute')
                    ->icon('phosphor-buildings-fill')
                    ->iconColor('warning')
                    ->limit(30)
                    ->searchable(false),

                Tables\Columns\TextColumn::make('program')
                    ->label('Program')
                    ->placeholder('—')
                    ->badge()
                    ->color('warning')
                    ->searchable(false),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Enrolled')
                    ->since()
                    ->color('gray')
                    ->searchable(false),
            ])
            ->paginated(false)
            ->striped();
    }
}
