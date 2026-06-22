<?php

namespace App\Filament\Resources\Notices\Infolists;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class NoticeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Grid::make(['default' => 1, 'md' => 3])->schema([
                    Grid::make(1)->schema([
                        Section::make('Notice Details')->schema([
                            TextEntry::make('title')
                                ->size('lg')
                                ->weight(\Filament\Support\Enums\FontWeight::Bold),
                            
                            Grid::make(2)->schema([
                                TextEntry::make('type')
                                    ->formatStateUsing(fn(string $state) => ucfirst($state))
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'news' => 'info',
                                        'event' => 'success',
                                        'announcement' => 'warning',
                                        'alert' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('target_audience')
                                    ->formatStateUsing(fn(string $state) => ucfirst($state))
                                    ->badge(),
                            ]),
                            
                            TextEntry::make('body')
                                ->html()
                                ->columnSpanFull(),
                        ]),

                        Section::make('Targeting Criteria')->schema([
                            Grid::make(2)->schema([
                                TextEntry::make('institute')
                                    ->label('Institute Type')
                                    ->formatStateUsing(fn(string $state) => ucfirst($state))
                                    ->badge(),
                                
                                TextEntry::make('school_ids')
                                    ->label('Target Schools')
                                    ->formatStateUsing(function ($state) {
                                        if (empty($state)) return 'All Schools';
                                        $ids = is_array($state) ? $state : json_decode($state, true);
                                        return \App\Models\School::whereIn('id', $ids)->pluck('name')->join(', ');
                                    })
                                    ->visible(fn ($record) => in_array($record->institute, ['school', 'both'])),
                                    
                                TextEntry::make('college_ids')
                                    ->label('Target Colleges')
                                    ->formatStateUsing(function ($state) {
                                        if (empty($state)) return 'All Colleges';
                                        $ids = is_array($state) ? $state : json_decode($state, true);
                                        return \App\Models\School::whereIn('id', $ids)->pluck('name')->join(', ');
                                    })
                                    ->visible(fn ($record) => in_array($record->institute, ['college', 'both'])),

                                // School Targets
                                TextEntry::make('target_class')
                                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : (is_string($state) ? implode(', ', json_decode($state, true) ?? []) : ''))
                                    ->visible(fn ($record) => !empty($record->target_class)),
                                TextEntry::make('target_section')
                                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : (is_string($state) ? implode(', ', json_decode($state, true) ?? []) : ''))
                                    ->visible(fn ($record) => !empty($record->target_section)),

                                // College Targets
                                TextEntry::make('target_program')
                                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : (is_string($state) ? implode(', ', json_decode($state, true) ?? []) : ''))
                                    ->visible(fn ($record) => !empty($record->target_program)),
                                TextEntry::make('target_department')
                                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : (is_string($state) ? implode(', ', json_decode($state, true) ?? []) : ''))
                                    ->visible(fn ($record) => !empty($record->target_department)),
                                TextEntry::make('target_semester')
                                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : (is_string($state) ? implode(', ', json_decode($state, true) ?? []) : ''))
                                    ->visible(fn ($record) => !empty($record->target_semester)),
                            ]),
                        ]),
                    ])->columnSpan(2),

                    Group::make([
                        Section::make('Scheduling')->schema([
                            TextEntry::make('publish_at')
                                ->dateTime('d/m/Y H:i'),
                            TextEntry::make('expires_at')
                                ->dateTime('d/m/Y H:i'),
                            TextEntry::make('createdBy.name')
                                ->label('Created By'),
                        ]),
                    ])->columnSpan(1),
                ]),
            ]);
    }
}
