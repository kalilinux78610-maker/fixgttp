<?php

namespace App\Filament\Resources\Courses;

use App\Filament\Resources\Courses\Schemas\CourseCurriculumSchema;
use App\Filament\Support\FileUploadLimits;
use App\Models\Course;
use App\Models\Submodule;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Schemas\Components\Wizard;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|BackedEnum|null $navigationIcon = 'phosphor-graduation-cap';

    protected static string|\UnitEnum|null $navigationGroup = 'Academics';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Wizard::make([
                    Wizard\Step::make('Course Details')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            TextInput::make('title')
                                ->label('Course Title')
                                ->required()
                                ->extraInputAttributes(['required' => false])
                                ->validationMessages([
                                    'required' => 'Course Title is required.',
                                ])
                                ->maxLength(255),
                            RichEditor::make('description')
                                ->label('Course details')
                                ->extraInputAttributes(['style' => 'min-height: 250px;'])
                                ->columnSpanFull(),
                            FileUpload::make('course_details_pdf')
                                ->label('Course details (PDF)')
                                ->acceptedFileTypes(['application/pdf'])
                                ->disk('public')
                                ->directory('courses/details')
                                ->maxSize(FileUploadLimits::PDF_KB)
                                ->helperText('Maximum file size: 10 MB')
                                ->validationMessages(FileUploadLimits::pdfMessages()),
                            FileUpload::make('cover_image')
                                ->label('Cover image')
                                ->image()
                                ->disk('public')
                                ->directory('courses')
                                ->helperText('Maximum file size: 2 MB')
                                ->maxSize(FileUploadLimits::IMAGE_KB)
                                ->validationMessages(FileUploadLimits::imageMessages()),
                        ])->columns(2),

                    Wizard\Step::make('Settings')
                        ->icon('heroicon-o-cog')
                        ->schema([
                            DatePicker::make('start_date')
                                ->label('Start Date')
                                ->required()
                                ->extraInputAttributes(['required' => false])
                                ->minDate(now()->subYears(10))
                                ->maxDate(now()->addYears(10))
                                ->beforeOrEqual('end_date')
                                ->live()
                                ->validationMessages([
                                    'required' => 'Start date is required.',
                                    'date' => 'Please enter a valid date.',
                                    'before_or_equal' => 'The start date must be on or before the end date.',
                                    'after_or_equal' => 'Please enter a valid date.',
                                ]),
                            DatePicker::make('end_date')
                                ->label('End Date')
                                ->required()
                                ->extraInputAttributes(['required' => false])
                                ->minDate(now()->subYears(10))
                                ->maxDate(now()->addYears(10))
                                ->afterOrEqual('start_date')
                                ->live()
                                ->validationMessages([
                                    'required' => 'End date is required.',
                                    'date' => 'Please enter a valid date.',
                                    'after_or_equal' => 'The end date must be on or after the start date.',
                                    'before_or_equal' => 'Please enter a valid date.',
                                ]),
                            Select::make('enrollment_type')
                                ->label('Course Access Scope')
                                ->options(Course::enrollmentTypeOptions())
                                ->helperText('Define which institutes can view and enroll in this course.')
                                ->required()
                                ->extraInputAttributes(['required' => false])
                                ->validationMessages([
                                    'required' => 'Course access scope is required.',
                                ])
                                ->live()
                                ->default('open'),
                            Select::make('institutes')
                                ->label('Select Institutes')
                                ->multiple()
                                ->relationship('institutes', 'name')
                                ->preload()
                                ->searchable()
                                ->visible(fn(Get $get): bool => $get('enrollment_type') === 'invite')
                                ->required(fn(Get $get): bool => $get('enrollment_type') === 'invite')
                                ->helperText('Select all institutes that should have access to this course.')
                                ->validationMessages([
                                    'required' => 'At least one institute is required.',
                                ]),
                            Select::make('status')
                                ->options([
                                    'draft' => 'Draft',
                                    'published' => 'Published',
                                ])
                                ->required()
                                ->extraInputAttributes(['required' => false])
                                ->validationMessages([
                                    'required' => 'Status is required.',
                                ])
                                ->default('draft'),
                            Toggle::make('is_enrollable')
                                ->label('Is Enrollable')
                                ->helperText('Turn this on to show the Enroll button in the mobile app.'),
                        ])->columns(3),

                    Wizard\Step::make('Curriculum')
                        ->icon('heroicon-o-academic-cap')
                        ->schema([
                            CourseCurriculumSchema::section(),
                        ]),
                ])->columnSpanFull()
                  ->skippable()
                  ->extraAttributes(['class' => 'bg-slate-50/50 dark:bg-slate-900/50 ring-1 ring-gray-900/5 shadow-sm rounded-xl']),
            ]);
    }

    public static function infolist(Schema $schema): Schema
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
                            ->label('Course Title'),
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
                                    ->label('Unit title'),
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
                                            ->label('Session title'),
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
                    ->label('Course Access Scope')
                    ->badge()
                    ->formatStateUsing(fn(?string $state): string => Course::enrollmentTypeLabel($state)),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),
                IconColumn::make('is_enrollable')
                    ->label('Enrollable')
                    ->boolean()
                    ->sortable(),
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
                ViewAction::make()
                    ->slideOver(),
                EditAction::make()->slideOver(),
                DeleteAction::make()->visible(function() { /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user(); return $u->can('delete_courses'); }),
                RestoreAction::make()->visible(function() { /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user(); return $u->can('delete_courses'); }),
                ForceDeleteAction::make()->visible(function() { /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user(); return $u->can('delete_courses'); }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(function() { /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user(); return $u->can('delete_courses'); }),
                    RestoreBulkAction::make()->visible(function() { /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user(); return $u->can('delete_courses'); }),
                    ForceDeleteBulkAction::make()->visible(function() { /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user(); return $u->can('delete_courses'); }),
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
        /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user();
        return $u->hasRole('Super Admin') || $u->hasPermissionTo('view_courses');
    }

    public static function canView(\Illuminate\Database\Eloquent\Model $record): bool
    {
        /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user();
        return $u->hasRole('Super Admin') || $u->hasPermissionTo('view_courses');
    }

    public static function canCreate(): bool
    {
        /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user();
        return $u->hasRole('Super Admin') || $u->hasPermissionTo('create_courses');
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user();
        return $u->hasRole('Super Admin') || $u->hasPermissionTo('edit_courses');
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        /** @var \App\Models\User $u */ $u = \Illuminate\Support\Facades\Auth::user();
        return $u->hasRole('Super Admin') || $u->hasPermissionTo('delete_courses');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'modules' => fn($q) => $q->orderBy('order'),
                'modules.submodules' => fn($q) => $q->orderBy('order'),
                'modules.submodules.mcqQuestions.options',
                'modules.mcqQuestions.options',
            ])
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
