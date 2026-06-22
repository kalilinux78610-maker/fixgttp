<?php

namespace App\Filament\Resources\Courses\Infolists;

use App\Models\Course;
use App\Models\Submodule;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make(heading: 'Course Details')
                    ->schema([
                        ImageEntry::make('cover_image')
                            ->label('Cover image')
                            ->disk('public')
                            ->columnSpanFull(),
                        TextEntry::make('title')
                            ->label('Course Title')
                            ->size('lg')
                            ->weight(\Filament\Support\Enums\FontWeight::Bold),
                        TextEntry::make('description')
                            ->label('Course details')
                            ->html()
                            ->columnSpanFull()
                            ->placeholder('No description'),
                        TextEntry::make('course_details_pdf')
                            ->label('Course details (PDF)')
                            ->formatStateUsing(fn(?string $state): ?string => filled($state) ? 'Open PDF' : null)
                            ->url(fn(?string $state): ?string => filled($state) ? asset('storage/' . $state) : null)
                            ->openUrlInNewTab()
                            ->placeholder('No PDF uploaded'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make(heading: 'Settings')
                    ->schema([
                        TextEntry::make('start_date')
                            ->date(),
                        TextEntry::make('end_date')
                            ->date(),
                        TextEntry::make('enrollment_type')
                            ->label('Course Access Scope')
                            ->badge()
                            ->formatStateUsing(fn(?string $state): string => Course::enrollmentTypeLabel($state)),
                        TextEntry::make('institutes.name')
                            ->label('Institutes')
                            ->badge()
                            ->separator(',')
                            ->visible(fn(Course $record): bool => $record->enrollment_type === 'invite'),
                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn(string $state): string => ucfirst($state))
                            ->color(fn(string $state): string => match ($state) {
                                'published' => 'success',
                                'draft' => 'warning',
                                default => 'gray',
                            }),
                        TextEntry::make('is_enrollable')
                            ->label('Enrollable')
                            ->formatStateUsing(fn(bool $state) => $state ? 'Yes' : 'No')
                            ->badge()
                            ->color(fn(bool $state) => $state ? 'success' : 'gray'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make(heading: 'Course Units & Modules')
                    ->description('Each unit is either a single activity or a set of sessions.')
                    ->schema([
                        RepeatableEntry::make('modules')
                            ->label('Units')
                            ->schema([
                                TextEntry::make('title')
                                    ->label('Unit title')
                                    ->weight(\Filament\Support\Enums\FontWeight::Bold),
                                TextEntry::make('order')
                                    ->label('Order'),
                                TextEntry::make('use_submodules')
                                    ->label('Structure')
                                    ->formatStateUsing(fn(?bool $state): string => $state ? 'Multiple sessions' : 'Single unit'),
                                TextEntry::make('type')
                                    ->label('Content type')
                                    ->badge()
                                    ->formatStateUsing(fn(?string $state): string => $state ? (Submodule::typeOptions()[$state] ?? $state) : '—')
                                    ->visible(fn($record): bool => !$record->use_submodules),
                                TextEntry::make('overview')
                                    ->label(fn($record): string => match (true) {
                                        $record->type === Submodule::TYPE_LECTURE => 'Lecture overview',
                                        in_array($record->type, Submodule::studentSubmissionTypes(), true) => 'Activity instructions',
                                        default => 'Overview',
                                    })
                                    ->html()
                                    ->visible(fn($record): bool => !$record->use_submodules
                                        && filled($record->overview)
                                        && (
                                            $record->type === Submodule::TYPE_LECTURE
                                            || in_array($record->type, Submodule::studentSubmissionTypes(), true)
                                        ))
                                    ->columnSpanFull(),
                                TextEntry::make('external_url')
                                    ->label('URL')
                                    ->url(fn($state) => $state)
                                    ->visible(fn($record): bool => !$record->use_submodules && filled($record->external_url))
                                    ->columnSpanFull(),
                                TextEntry::make('file_path')
                                    ->label('Reference file')
                                    ->formatStateUsing(fn(?string $state): string => $state ? basename($state) : '—')
                                    ->url(fn($record): ?string => $record->file_path ? asset('storage/' . $record->file_path) : null, shouldOpenInNewTab: true)
                                    ->visible(fn($record): bool => !$record->use_submodules && filled($record->file_path))
                                    ->columnSpanFull(),
                                TextEntry::make('duration_hours')
                                    ->label('Duration')
                                    ->suffix(' hrs'),
                                TextEntry::make('scheduled_from')
                                    ->date()
                                    ->placeholder('—'),
                                TextEntry::make('scheduled_to')
                                    ->date()
                                    ->placeholder('—'),
                                TextEntry::make('scheduled_month')
                                    ->label('Scheduled month')
                                    ->placeholder('—'),
                                TextEntry::make('deadline_date')
                                    ->date()
                                    ->label('Deadline')
                                    ->placeholder('—'),
                                RepeatableEntry::make('submodules')
                                    ->label('Sessions / Submodules')
                                    ->schema([
                                        TextEntry::make('title')
                                            ->label('Session title')
                                            ->weight(\Filament\Support\Enums\FontWeight::SemiBold),
                                        TextEntry::make('order')
                                            ->label('Order'),
                                        TextEntry::make('type')
                                            ->badge()
                                            ->formatStateUsing(fn(string $state): string => Submodule::typeOptions()[$state] ?? $state),
                                        TextEntry::make('delivery_mode')
                                            ->badge()
                                            ->formatStateUsing(fn(string $state): string => Submodule::deliveryModeOptions()[$state] ?? $state),
                                        TextEntry::make('external_url')
                                            ->label('URL')
                                            ->url(fn($state) => $state)
                                            ->visible(fn($record): bool => filled($record->external_url))
                                            ->columnSpanFull(),
                                        TextEntry::make('overview')
                                            ->label(fn($record): string => match (true) {
                                                $record->type === Submodule::TYPE_LECTURE => 'Lecture overview',
                                                in_array($record->type, Submodule::studentSubmissionTypes(), true) => 'Activity instructions',
                                                default => 'Overview',
                                            })
                                            ->html()
                                            ->visible(fn($record): bool => filled($record->overview)
                                                && (
                                                    $record->type === Submodule::TYPE_LECTURE
                                                    || in_array($record->type, Submodule::studentSubmissionTypes(), true)
                                                ))
                                            ->columnSpanFull(),
                                        TextEntry::make('file_path')
                                            ->label('Uploaded file')
                                            ->formatStateUsing(fn(?string $state): string => $state ? basename($state) : '—')
                                            ->url(fn($record): ?string => $record->file_path ? asset('storage/' . $record->file_path) : null, shouldOpenInNewTab: true)
                                            ->visible(fn($record): bool => filled($record->file_path))
                                            ->columnSpanFull(),
                                    ])
                                    ->visible(fn($record): bool => (bool) $record->use_submodules)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
