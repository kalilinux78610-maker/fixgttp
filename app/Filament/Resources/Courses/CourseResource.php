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
use PhpParser\Node\Stmt\Label;
use Filament\Actions\ViewAction;
use App\Models\School;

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
                            ->extraInputAttributes(['required' => false])
                            ->label('Course Title')
                            ->maxLength(255),
                        RichEditor::make('description')
                            ->label('Course details')
                            ->columnSpanFull(),
                       FileUpload::make('course_details_pdf')
                            ->label('Course details (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->disk('public')
                            ->directory('courses/details')
                            ->maxSize(10240) 
                            ->validationMessages([
                                'max' => 'PDF file size 10 MB thi vadhu na hovi joie.',
                                'mimes' => 'Only PDF file allowed.',
                            ]),
                       FileUpload::make('cover_image')
                            ->image()
                            ->disk('public')
                            ->directory('courses')
                            ->helperText('Max 2 MB image size')
                            ->maxSize(2048) // 2 MB
                            ->validationMessages([
                                'max' => 'Image size 2 MB thi vadhu na hovi joie.',
                                'image' => 'Only image files allowed.',
                            ])
                    ])->columns(2),

                Section::make('Settings')
                    ->schema([
                        DatePicker::make('start_date')
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->live(),
                        DatePicker::make('end_date')
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->afterOrEqual('start_date'),
                        Select::make('enrollment_type')
                            ->options([
                                'open' => 'Open',
                                'invite' => 'Invite Only',
                            ])
                            ->required()    
                            ->extraInputAttributes(['required' => false])
                            ->live()
                            ->default('open'),
                        Select::make('school_id')
                            ->label('Select Institute')
                            ->options(School::all()->pluck('name', 'id'))
                            ->visible(fn ($get) => $get('enrollment_type') === 'invite')
                            ->required(fn ($get) => $get('enrollment_type') === 'invite')
                            ->extraInputAttributes(['required' => false]),
                        Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Published',
                            ])
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->default('draft'),
                    ])->columns(3),
                Section::make('Course Unit (Modules)')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('modules')
                            ->relationship('modules')
                            ->label('Modules')
                            ->addActionLabel('Add Course Model')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->extraInputAttributes(['required' => false])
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
                                        'mcq_test' => 'MCQ Test',
                                    ])
                                    ->required()
                                    ->extraInputAttributes(['required'=> false])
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
                                        'video' => 'Video URL(Youtube)',
                                        'live_session' => 'Live Session Link',
                                        default => 'External URL',
                                    })
                                    ->url()
                                    ->required(fn ($get) => $get('type') !== 'live_session')
                                    ->extraInputAttributes(['required' => false])
                                    ->visible(fn ($get) => in_array($get('type'), ['external_course', 'video', 'live_session']))
                                    ->columnSpanFull(),

                                TextInput::make('link_visible_time')
                                    ->label('Link Visible Time')
                                    ->visible(fn ($get) => $get('type') === 'live_session')
                                    ->columnSpanFull(),
                                
                                Toggle::make('requires_proof_upload')
                                    ->label('Upload proof for completion (Student Side)')
                                    ->visible(fn ($get) => $get('type') === 'external_course')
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
                                    ->extraInputAttributes(['required' => false])
                                    ->visible(fn ($get) => in_array($get('type'), ['report_upload', 'test_case', 'assignment']))
                                    ->columnSpanFull(),

                                FileUpload::make('file_path')
                                    ->label('Upload Image')
                                    ->image()
                                    ->disk('public')
                                    ->required()
                                    ->extraInputAttributes(['required' => false])
                                    ->visible(fn ($get) => $get('type') === 'industry_visit')
                                    ->columnSpanFull(),
                                
                                Section::make('MCQ Settings')
                                    ->schema([
                                        Toggle::make('mcq_enabled')
                                            ->label('Enable MCQ')
                                            ->live()
                                            ->hidden(fn ($get) => $get('type') === 'mcq_test'),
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
                                                    ->extraInputAttributes(['required' => false])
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
                                                            ->extraInputAttributes(['required' => false])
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
                                            ->visible(fn ($get) => $get('mcq_enabled') || $get('type') === 'mcq_test')
                                            ->columnSpanFull()
                                            ->collapsed()
                                            ->collapsible()
                                            ->reorderable('order'),
                                    ])
                                    ->columns(3)
                                    ->collapsed()
                                    ->columnSpanFull(),
                                
                                Section::make('Certificates')
                                    ->schema([
                                        Toggle::make('provide_participation_certificate')
                                            ->label('Provide Participation Certificate after complete this module')
                                            ->live()
                                            ->hidden(function ($get) {
                                                $allModules = $get('../../modules') ?? [];
                                                $anybodyHasIt = collect($allModules)->contains('provide_participation_certificate', true);
                                                return $anybodyHasIt && !($get('provide_participation_certificate'));
                                            }),
                                        Toggle::make('provide_completion_certificate')
                                            ->label('Provide Completion Certificate after complete this module')
                                            ->live()
                                            ->hidden(function ($get) {
                                                $allModules = $get('../../modules') ?? [];
                                                $anybodyHasIt = collect($allModules)->contains('provide_completion_certificate', true);
                                                return $anybodyHasIt && !($get('provide_completion_certificate'));
                                            }),
                                        
                                        Select::make('certificate_issue_condition')
                                            ->label('Issue Certificate')
                                            ->options([
                                                'immediate' => 'Immediately after approval',
                                                'completion' => 'After completion of module',
                                                'specific_date' => 'On specific date',
                                            ])
                                            ->visible(fn ($get) => $get('provide_participation_certificate') || $get('provide_completion_certificate'))
                                            ->required(fn ($get) => $get('provide_participation_certificate') || $get('provide_completion_certificate'))
                                              ->extraInputAttributes(['required' => false]),
                                        
                                        DatePicker::make('certificate_issue_date')
                                            ->label('Specific Issue Date')
                                            ->visible(fn ($get) => $get('certificate_issue_condition') === 'specific_date')
                                            ->required(fn ($get) => $get('certificate_issue_condition') === 'specific_date')
                                              ->extraInputAttributes(['required' => false]),
                                    ])
                                    ->columns(2)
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
                ImageColumn::make('cover_image')
                ->disk('public'),
                TextColumn::make('title')
                    ->label('Course Title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('enrollment_type')
                    ->label('Enrollment Type')
                    ->badge(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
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

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('Super Admin') || auth()->user()->hasPermissionTo('view_courses');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('Super Admin') || auth()->user()->hasPermissionTo('create_courses');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasRole('Super Admin') || auth()->user()->hasPermissionTo('edit_courses');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('Super Admin') || auth()->user()->hasPermissionTo('delete_courses');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
