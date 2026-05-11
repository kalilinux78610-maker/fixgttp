<?php

namespace App\Filament\Resources\Courses;

use App\Filament\Resources\Courses\Pages;
use App\Filament\Resources\Courses\RelationManagers;
use App\Models\Course;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Textarea;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static string|\UnitEnum|null $navigationGroup = 'Academics';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Course Details')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        RichEditor::make('description')
                            ->columnSpanFull(),
                        FileUpload::make('cover_image')
                            ->image()
                            ->disk('public')
                            ->directory('courses')
                            ->helperText('Max 2 mb image size')
                            ->maxSize(20000),
                    ])->columns(2),

                Section::make('Settings')
                    ->schema([
                        DatePicker::make('start_date')
                            ->required()
                            ->live(),
                        DatePicker::make('end_date')
                            ->required()
                            ->afterOrEqual('start_date'),
                        TextInput::make('total_hours')
                            ->numeric(),
                        Select::make('enrollment_type')
                            ->options([
                                'open' => 'Open',
                                'invite' => 'Invite Only',
                                'batch' => 'Batch Based',
                            ])
                            ->required()
                            ->default('open'),
                        Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Published',
                                'archived' => 'Archived',
                            ])
                            ->required()
                            ->default('draft'),
                        TextInput::make('pass_percentage')
                            ->numeric()
                            ->default(70)
                            ->suffix('%'),
                    ])->columns(3),
                Section::make('Course Models (Modules)')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('modules')
                            ->relationship('modules')
                            ->label('Modules')
                            ->addActionLabel('Add Course Model')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(2),
                                Select::make('type')
                                    ->options([
                                        'external_course' => 'External Course',
                                        'report_upload' => 'Report Upload',
                                        'industry_visit' => 'Industry Visit',
                                        'test_case' => 'Case Study',
                                        'video' => 'Video',
                                        'assignment' => 'Assignment',
                                        'live_session' => 'Live Session',
                                    ])
                                    ->required()
                                    ->live()
                                    ->columnSpan(1),
                                
                 

                                TextInput::make('order')
                                    ->numeric()
                                    ->default(1)
                                    ->columnSpan(1),

                                TextInput::make('duration_hours')
                                    ->label('Duration (Hours)')
                                    ->numeric()
                                    ->columnSpan(1),

                                Toggle::make('is_sequential')
                                    ->label('Sequential')
                                    ->default(true)
                                    ->columnSpan(1),

                                TextInput::make('reminder_days_before')
                                    ->label('Reminder (Days Before)')
                                    ->numeric()
                                    ->default(3)
                                    ->columnSpan(1),

                                TextInput::make('external_url')
                                    ->label(fn ($get) => match ($get('type')) {
                                        'video' => 'Video URL',
                                        'live_session' => 'Live Session Link',
                                        default => 'External URL',
                                    })
                                    ->url()
                                    ->required()
                                    ->visible(fn ($get) => in_array($get('type'), ['external_course', 'video', 'live_session']))
                                    ->columnSpanFull(),

                                FileUpload::make('file_path')
                                    ->label(fn ($get) => match ($get('type')) {
                                        'report_upload' => 'Upload Report (PDF)',
                                        'test_case' => 'Upload Case Study (PDF)',
                                        'assignment' => 'Upload Assignment (PDF)',
                                        default => 'Upload PDF',
                                    })
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->disk('public')
                                    ->required()
                                    ->visible(fn ($get) => in_array($get('type'), ['report_upload', 'test_case', 'assignment']))
                                    ->columnSpanFull(),

                                FileUpload::make('file_path')
                                    ->label('Upload Image')
                                    ->image()
                                    ->disk('public')
                                    ->required()
                                    ->visible(fn ($get) => $get('type') === 'industry_visit')
                                    ->columnSpanFull(),
                                
                                Section::make('MCQ Settings')
                                    ->schema([
                                        Toggle::make('mcq_enabled')
                                            ->label('Enable MCQ')
                                            ->live(),
                                        TextInput::make('mcq_pass_percent')
                                            ->label('Pass %')
                                            ->numeric()
                                            ->suffix('%'),
                                        TextInput::make('mcq_max_attempts')
                                            ->label('Max Attempts')
                                            ->numeric(),
                                        Toggle::make('mcq_shuffle')
                                            ->label('Shuffle Questions'),
                                        TextInput::make('mcq_time_limit_minutes')
                                            ->label('Time Limit (Min)')
                                            ->numeric(),
                                        Select::make('mcq_show_answers')
                                            ->label('Show Answers')
                                            ->options([
                                                'immediately' => 'Immediately',
                                                'after_attempts' => 'After Attempts',
                                                'never' => 'Never',
                                            ])
                                            ->default('after_attempts'),

                                        Repeater::make('mcqQuestions')
                                            ->relationship('mcqQuestions')
                                            ->label('Questions')
                                            ->addActionLabel('Add Question')
                                            ->schema([
                                                Textarea::make('question_text')
                                                    ->required()
                                                    ->columnSpanFull(),
                                                FileUpload::make('question_image')
                                                    ->image()
                                                    ->disk('public')
                                                    ->directory('mcq-questions'),
                                                TextInput::make('points')
                                                    ->numeric()
                                                    ->default(1),
                                                TextInput::make('order')
                                                    ->numeric()
                                                    ->default(1),
                                                Textarea::make('explanation')
                                                    ->columnSpanFull(),

                                                Repeater::make('options')
                                                    ->relationship('options')
                                                    ->label('Answers/Options')
                                                    ->addActionLabel('Add Option')
                                                    ->schema([
                                                        TextInput::make('option_text')
                                                            ->required()
                                                            ->columnSpan(3),
                                                        Toggle::make('is_correct')
                                                            ->label('Correct?')
                                                            ->columnSpan(1),
                                                        TextInput::make('order')
                                                            ->numeric()
                                                            ->default(1)
                                                            ->columnSpan(1),
                                                    ])
                                                    ->columns(5)
                                                    ->defaultItems(4)
                                                    ->columnSpanFull()
                                                    ->reorderable('order'),
                                            ])
                                            ->visible(fn ($get) => $get('mcq_enabled'))
                                            ->columnSpanFull()
                                            ->collapsed()
                                            ->collapsible()
                                            ->reorderable('order'),
                                    ])
                                    ->columns(3)
                                    ->collapsed()
                                    ->columnSpanFull(),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->reorderable('order')
                            ->collapsible()
                            ->collapsed(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image'),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('enrollment_type')
                    ->badge(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        'archived' => 'danger',
                    }),
                TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('pass_percentage')
                    ->numeric()
                    ->suffix('%'),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
