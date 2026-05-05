<?php

namespace App\Filament\Resources\Courses\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DatePicker;

class ModulesRelationManager extends RelationManager
{
    protected static string $relationship = 'modules';

    protected static ?string $recordTitleAttribute = 'title';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Select::make('type')
                    ->options([
                        'external_course' => 'External Course',
                        'report_upload' => 'Report Upload',
                        'industry_visit' => 'Industry Visit',
                        'test_case' => 'Test Case',
                        'video' => 'Video',
                        'assignment' => 'Assignment',
                        'live_session' => 'Live Session',
                        'custom' => 'Custom',
                    ])
                    ->required(),
                TextInput::make('order')
                    ->numeric()
                    ->default(1),
                TextInput::make('duration_hours')
                    ->numeric(),
                Toggle::make('is_sequential')
                    ->default(true),
                DatePicker::make('deadline_date'),
                
                Section::make('MCQ Settings')
                    ->schema([
                        Toggle::make('mcq_enabled'),
                        TextInput::make('mcq_pass_percent')
                            ->numeric()
                            ->suffix('%'),
                        TextInput::make('mcq_max_attempts')
                            ->numeric(),
                        Toggle::make('mcq_shuffle'),
                        TextInput::make('mcq_time_limit_minutes')
                            ->numeric(),
                        Select::make('mcq_show_answers')
                            ->options([
                                'immediately' => 'Immediately',
                                'after_attempts' => 'After Attempts',
                                'never' => 'Never',
                            ])
                            ->default('after_attempts'),
                    ])->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('order'),
                TextColumn::make('title'),
                TextColumn::make('type'),
                IconColumn::make('mcq_enabled')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
