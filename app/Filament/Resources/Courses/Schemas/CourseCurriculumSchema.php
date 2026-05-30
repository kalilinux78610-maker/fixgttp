<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Filament\Support\FileUploadLimits;
use App\Models\Submodule;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\Rule;

class CourseCurriculumSchema
{
    public static function section(): Section
    {
        return Section::make('Course Units & Modules')
            ->description('Build the course step by step. Each **unit** is one topic in the calendar. A unit is either one piece of content, or several **sessions** (e.g. Session 1, Session 2).')
            ->columnSpanFull()
            ->schema([
                self::modulesRepeater(),
            ]);
    }

    protected static function modulesRepeater(): Repeater
    {
        return Repeater::make('modules')
            ->relationship('modules')
            ->label('Units')
            ->addActionLabel('Add unit')
            ->schema([
                self::unitStepSection('1. Unit name & order', 'Give this unit a clear title and where it appears in the course.', [
                    TextInput::make('title')
                        ->label('Unit title')
                        ->placeholder('e.g. Introduction to Tourism')
                        ->required()
                        ->extraInputAttributes(['required' => false])
                        ->validationMessages(['required' => 'Unit title is required.'])
                        ->maxLength(255)
                        ->columnSpan(2),
                    TextInput::make('order')
                        ->label('Order')
                        ->numeric()
                        ->default(1)
                        ->helperText('Lower numbers appear first.')
                        ->columnSpan(1),
                ]),

                self::unitStepSection('2. How is this unit structured?', 'This choice controls what you see in step 4 (Content).', [
                    Toggle::make('use_submodules')
                        ->label('This unit has multiple sessions')
                        ->helperText('Off → step 4 is one content form for the whole unit. On → step 4 hides that form; you add Session 1, Session 2, … each with its own type and files.')
                        ->live()
                        ->default(false)
                        ->columnSpanFull(),
                ]),

                self::unitStepSection('3. Unit settings', 'Optional rules that apply to the whole unit.', [
                    TextInput::make('duration_hours')
                        ->label('Estimated duration (hours)')
                        ->numeric()
                        ->columnSpan(1),
                    Toggle::make('is_sequential')
                        ->label('Students must complete in order')
                        ->default(true)
                        ->columnSpan(1),
                    TextInput::make('reminder_days_before')
                        ->label('Reminder before deadline (days)')
                        ->numeric()
                        ->default(3)
                        ->columnSpan(1),
                ]),

                self::moduleScheduleSection(),

                self::contentStepSection(),

                self::moduleCertificatesSection(),
            ])
            ->columns(3)
            ->defaultItems(0)
            ->itemLabel(function (array $state): ?string {
                $title = $state['title'] ?? 'New unit';

                if (! empty($state['use_submodules'])) {
                    $count = count($state['submodules'] ?? []);

                    return $count > 0
                        ? "{$title} ({$count} sessions)"
                        : "{$title} (sessions — add below)";
                }

                $type = $state['type'] ?? null;
                $typeLabel = $type ? (Submodule::typeOptions()[$type] ?? $type) : 'single unit';

                return "{$title} · {$typeLabel}";
            })
            ->reorderable('order')
            ->collapsible()
            ->collapsed();
    }

    /**
     * @param  array<int, mixed>  $schema
     */
    protected static function unitStepSection(string $heading, string $description, array $schema): Section
    {
        return Section::make($heading)
            ->description($description)
            ->schema($schema)
            ->columns(3)
            ->columnSpanFull();
    }

    /**
     * Step 4 — one block, two modes (mutually exclusive) based on step 2.
     */
    protected static function contentStepSection(): Section
    {
        $isStandalone = fn (Get $get): bool => ! (bool) $get('use_submodules');
        $isSessions = fn (Get $get): bool => (bool) $get('use_submodules');

        return Section::make('4. Content')
            ->description(fn (Get $get): string => $isSessions($get)
                ? 'Multiple sessions are enabled. Add each session below. The single-unit content form is not used for this unit.'
                : 'Single unit: pick one content type for the whole unit, then complete the fields that appear.')
            ->schema([
                Section::make('Single-unit content')
                    ->description('One activity for the entire unit (video, PDF, lecture, MCQ, etc.).')
                    ->visible($isStandalone)
                    ->schema([
                        ...self::moduleDirectContentFields($isStandalone),
                        self::moduleMcqSection($isStandalone),
                    ])
                    ->columnSpanFull(),

                Section::make('Sessions')
                    ->description('Each session has its own title, type, delivery mode, and content. Students complete them in the mobile app.')
                    ->visible($isSessions)
                    ->schema([
                        self::submodulesRepeater(),
                    ])
                    ->columnSpanFull(),
            ])
            ->columnSpanFull();
    }

    /**
     * @return array<int, mixed>
     */
    protected static function moduleDirectContentFields(callable $visibleWhenStandalone): array
    {
        return [
            Select::make('type')
                ->label('Content type')
                ->options(Submodule::typeOptions())
                ->required(fn (Get $get): bool => ! (bool) $get('use_submodules'))
                ->extraInputAttributes(['required' => false])
                ->validationMessages(['required' => 'Content type is required.'])
                ->rules([Rule::in(array_keys(Submodule::typeOptions()))])
                ->live()
                ->dehydrated($visibleWhenStandalone)
                ->columnSpanFull(),

            RichEditor::make('overview')
                ->label('Lecture overview')
                ->visible(fn (Get $get): bool => $visibleWhenStandalone($get) && $get('type') === 'lecture')
                ->required(fn (Get $get): bool => $visibleWhenStandalone($get) && $get('type') === 'lecture')
                ->extraInputAttributes(['required' => false])
                ->validationMessages(['required' => 'Lecture overview is required.'])
                ->dehydrated($visibleWhenStandalone)
                ->columnSpanFull(),

            TextInput::make('external_url')
                ->label(fn (Get $get) => match ($get('type')) {
                    'video' => 'Video URL (YouTube)',
                    'live_session' => 'Live session link',
                    default => 'External URL',
                })
                ->url()
                ->required(fn (Get $get): bool => $visibleWhenStandalone($get) && $get('type') !== 'live_session' && in_array($get('type'), ['external_course', 'video', 'live_session'], true))
                ->extraInputAttributes(['required' => false])
                ->validationMessages(['required' => 'This URL is required.'])
                ->visible(fn (Get $get): bool => $visibleWhenStandalone($get) && in_array($get('type'), ['external_course', 'video', 'live_session'], true))
                ->dehydrated($visibleWhenStandalone)
                ->columnSpanFull(),

            TextInput::make('link_visible_time')
                ->label('Link visible from (date & time)')
                ->visible(fn (Get $get): bool => $visibleWhenStandalone($get) && $get('type') === 'live_session')
                ->dehydrated($visibleWhenStandalone)
                ->columnSpanFull(),

            Toggle::make('requires_proof_upload')
                ->label('Student must upload proof of completion')
                ->visible(fn (Get $get): bool => $visibleWhenStandalone($get) && $get('type') === 'external_course')
                ->dehydrated($visibleWhenStandalone)
                ->columnSpanFull(),

            FileUpload::make('file_path')
                ->label(fn (Get $get) => match ($get('type')) {
                    'report_upload' => 'Report (PDF)',
                    'test_case' => 'Case study (PDF)',
                    'assignment' => 'Assignment (PDF)',
                    default => 'Document (PDF)',
                })
                ->acceptedFileTypes(['application/pdf'])
                ->disk('public')
                ->maxSize(FileUploadLimits::PDF_KB)
                ->required(fn (Get $get): bool => $visibleWhenStandalone($get) && in_array($get('type'), ['report_upload', 'test_case', 'assignment'], true))
                ->extraInputAttributes(['required' => false])
                ->validationMessages([
                    'required' => 'PDF upload is required.',
                    ...FileUploadLimits::pdfMessages(),
                ])
                ->visible(fn (Get $get): bool => $visibleWhenStandalone($get) && in_array($get('type'), ['report_upload', 'test_case', 'assignment'], true))
                ->dehydrated($visibleWhenStandalone)
                ->columnSpanFull(),

            FileUpload::make('file_path')
                ->label('Image')
                ->image()
                ->disk('public')
                ->maxSize(FileUploadLimits::IMAGE_KB)
                ->required(fn (Get $get): bool => $visibleWhenStandalone($get) && $get('type') === 'industry_visit')
                ->extraInputAttributes(['required' => false])
                ->validationMessages([
                    'required' => 'Image upload is required.',
                    ...FileUploadLimits::imageMessages(),
                ])
                ->visible(fn (Get $get): bool => $visibleWhenStandalone($get) && $get('type') === 'industry_visit')
                ->dehydrated($visibleWhenStandalone)
                ->columnSpanFull(),

            FileUpload::make('file_path')
                ->label('Poster image')
                ->image()
                ->disk('public')
                ->maxSize(FileUploadLimits::IMAGE_KB)
                ->required(fn (Get $get): bool => $visibleWhenStandalone($get) && $get('type') === Submodule::TYPE_POSTER)
                ->extraInputAttributes(['required' => false])
                ->validationMessages([
                    'required' => 'Poster image is required.',
                    ...FileUploadLimits::imageMessages(),
                ])
                ->visible(fn (Get $get): bool => $visibleWhenStandalone($get) && $get('type') === Submodule::TYPE_POSTER)
                ->dehydrated($visibleWhenStandalone)
                ->columnSpanFull(),
        ];
    }

    protected static function submodulesRepeater(): Repeater
    {
        return Repeater::make('submodules')
            ->relationship('submodules')
            ->label('')
            ->addActionLabel('Add session')
            ->minItems(fn (Get $get): int => (bool) $get('use_submodules') ? 1 : 0)
            ->schema([
                Section::make('Session details')
                    ->schema([
                        TextInput::make('title')
                            ->label('Session title')
                            ->placeholder('e.g. Session 1 — Industry overview')
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->validationMessages(['required' => 'Session title is required.'])
                            ->maxLength(255)
                            ->columnSpan(2),
                        TextInput::make('order')
                            ->label('Order')
                            ->numeric()
                            ->default(1)
                            ->columnSpan(1),
                        Select::make('type')
                            ->label('Content type')
                            ->options(Submodule::typeOptions())
                            ->live()
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->validationMessages(['required' => 'Content type is required.'])
                            ->rules([Rule::in(array_keys(Submodule::typeOptions()))])
                            ->columnSpan(1),
                        Select::make('delivery_mode')
                            ->label('Delivery')
                            ->options(Submodule::deliveryModeOptions())
                            ->default('in_person')
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->validationMessages(['required' => 'Delivery mode is required.'])
                            ->rules([Rule::in(array_keys(Submodule::deliveryModeOptions()))])
                            ->columnSpan(1),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Section::make('Session content')
                    ->description(fn (Get $get): string => $get('type') === 'mcq_test'
                        ? 'Set pass rules and add MCQ questions below.'
                        : 'Fields depend on the content type selected above.')
                    ->schema(self::submoduleContentFields())
                    ->columnSpanFull(),
            ])
            ->itemLabel(fn (array $state): ?string => isset($state['order'], $state['title'])
                ? "Session {$state['order']}: {$state['title']}"
                : ($state['title'] ?? 'New session'))
            ->reorderable('order')
            ->collapsible()
            ->collapsed()
            ->columnSpanFull();
    }

    protected static function moduleScheduleSection(): Section
    {
        return Section::make('Schedule & deadline')
            ->description('When this unit runs in the academic calendar. Use dates, or a month label, or both.')
            ->schema([
                DatePicker::make('scheduled_from')
                    ->label('Starts on'),
                DatePicker::make('scheduled_to')
                    ->label('Ends on')
                    ->afterOrEqual('scheduled_from')
                    ->validationMessages([
                        'after_or_equal' => 'End date must be on or after the start date.',
                    ]),
                TextInput::make('scheduled_month')
                    ->label('Or calendar month (optional)')
                    ->placeholder('e.g. May 2026')
                    ->maxLength(64)
                    ->columnSpan(1),
                DatePicker::make('deadline_date')
                    ->label('Student submission deadline')
                    ->afterOrEqual('scheduled_from')
                    ->validationMessages([
                        'after_or_equal' => 'Deadline must be on or after the start date.',
                    ])
                    ->columnSpan(1),
            ])
            ->columns(2)
            ->columnSpanFull();
    }

    /**
     * @return array<int, mixed>
     */
    protected static function submoduleContentFields(): array
    {
        $notLecture = fn (Get $get): bool => $get('type') !== Submodule::TYPE_LECTURE;

        return [
            RichEditor::make('overview')
                ->label('Lecture overview')
                ->visible(fn (Get $get): bool => $get('type') === Submodule::TYPE_LECTURE)
                ->required(fn (Get $get): bool => $get('type') === Submodule::TYPE_LECTURE)
                ->extraInputAttributes(['required' => false])
                ->validationMessages(['required' => 'Lecture overview is required.'])
                ->columnSpanFull(),

            TextInput::make('external_url')
                ->label(fn (Get $get) => match ($get('type')) {
                    'video' => 'Video URL (YouTube)',
                    'live_session' => 'Live session link',
                    default => 'External URL',
                })
                ->url()
                ->required(fn (Get $get): bool => $notLecture($get) && $get('type') !== 'live_session' && in_array($get('type'), ['external_course', 'video', 'live_session'], true))
                ->extraInputAttributes(['required' => false])
                ->visible(fn (Get $get): bool => $notLecture($get) && in_array($get('type'), ['external_course', 'video', 'live_session'], true))
                ->columnSpanFull(),

            TextInput::make('link_visible_time')
                ->label('Link visible from')
                ->visible(fn (Get $get): bool => $notLecture($get) && $get('type') === 'live_session')
                ->columnSpanFull(),

            Toggle::make('requires_proof_upload')
                ->label('Student must upload proof')
                ->visible(fn (Get $get): bool => $notLecture($get) && $get('type') === 'external_course')
                ->columnSpanFull(),

            FileUpload::make('file_path')
                ->label(fn (Get $get) => match ($get('type')) {
                    'report_upload' => 'Report (PDF)',
                    'test_case' => 'Case study (PDF)',
                    'assignment' => 'Assignment (PDF)',
                    default => 'Document (PDF)',
                })
                ->acceptedFileTypes(['application/pdf'])
                ->disk('public')
                ->maxSize(FileUploadLimits::PDF_KB)
                ->required(fn (Get $get): bool => $notLecture($get) && in_array($get('type'), ['report_upload', 'test_case', 'assignment'], true))
                ->extraInputAttributes(['required' => false])
                ->validationMessages([
                    'required' => 'PDF upload is required.',
                    ...FileUploadLimits::pdfMessages(),
                ])
                ->visible(fn (Get $get): bool => $notLecture($get) && in_array($get('type'), ['report_upload', 'test_case', 'assignment'], true))
                ->columnSpanFull(),

            FileUpload::make('file_path')
                ->label('Image')
                ->image()
                ->disk('public')
                ->maxSize(FileUploadLimits::IMAGE_KB)
                ->required(fn (Get $get): bool => $notLecture($get) && $get('type') === 'industry_visit')
                ->extraInputAttributes(['required' => false])
                ->validationMessages([
                    'required' => 'Image upload is required.',
                    ...FileUploadLimits::imageMessages(),
                ])
                ->visible(fn (Get $get): bool => $notLecture($get) && $get('type') === 'industry_visit')
                ->columnSpanFull(),

            FileUpload::make('file_path')
                ->label('Poster image')
                ->image()
                ->disk('public')
                ->maxSize(FileUploadLimits::IMAGE_KB)
                ->required(fn (Get $get): bool => $notLecture($get) && $get('type') === Submodule::TYPE_POSTER)
                ->extraInputAttributes(['required' => false])
                ->validationMessages([
                    'required' => 'Poster image is required.',
                    ...FileUploadLimits::imageMessages(),
                ])
                ->visible(fn (Get $get): bool => $notLecture($get) && $get('type') === Submodule::TYPE_POSTER)
                ->columnSpanFull(),

            ...self::submoduleMcqFields(),
        ];
    }

    /**
     * MCQ settings + questions for a session (submodule).
     *
     * @return array<int, mixed>
     */
    protected static function submoduleMcqFields(): array
    {
        $isMcqSession = fn (Get $get): bool => $get('type') === 'mcq_test';

        return [
            Section::make('MCQ quiz')
                ->description('Configure pass rules and add questions for this session.')
                ->visible($isMcqSession)
                ->schema([
                    ...self::mcqSettingsFields(),
                    self::mcqQuestionsRepeater($isMcqSession),
                ])
                ->columns(3)
                ->columnSpanFull(),
        ];
    }

    protected static function moduleMcqSection(callable $visibleWhenStandalone): Section
    {
        return Section::make('MCQ quiz (optional)')
            ->description('Add questions if this unit includes a test, or enable MCQ alongside another type.')
            ->visible($visibleWhenStandalone)
            ->dehydrated($visibleWhenStandalone)
            ->collapsed()
            ->schema([
                Toggle::make('mcq_enabled')
                    ->label('Include MCQ quiz')
                    ->live()
                    ->hidden(fn (Get $get): bool => $get('type') === 'mcq_test'),
                ...self::mcqSettingsFields(),
                self::mcqQuestionsRepeater(
                    fn (Get $get): bool => $get('mcq_enabled') || $get('type') === 'mcq_test'
                ),
            ])
            ->columns(3)
            ->columnSpanFull();
    }

    /**
     * @return array<int, mixed>
     */
    protected static function mcqSettingsFields(): array
    {
        return [
            TextInput::make('mcq_pass_percent')
                ->label('Pass %')
                ->numeric()
                ->suffix('%')
                ->default(60),
            TextInput::make('mcq_max_attempts')
                ->label('Max attempts')
                ->numeric()
                ->default(3),
            Toggle::make('mcq_shuffle')
                ->label('Shuffle questions'),
            TextInput::make('mcq_time_limit_minutes')
                ->label('Time limit (minutes)')
                ->numeric(),
            Select::make('mcq_show_answers')
                ->label('Show answers')
                ->options([
                    'immediately' => 'Immediately',
                    'after_attempts' => 'After attempts',
                    'never' => 'Never',
                ])
                ->default('after_attempts'),
        ];
    }

    protected static function mcqQuestionsRepeater(callable $visible): Repeater
    {
        return Repeater::make('mcqQuestions')
            ->relationship('mcqQuestions')
            ->label('Questions')
            ->addActionLabel('Add question')
            ->schema([
                Textarea::make('question_text')
                    ->label('Question')
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->validationMessages(['required' => 'Question text is required.'])
                    ->columnSpanFull(),
                FileUpload::make('question_image')
                    ->label('Question image')
                    ->image()
                    ->disk('public')
                    ->directory('mcq-questions')
                    ->maxSize(FileUploadLimits::IMAGE_KB)
                    ->validationMessages(FileUploadLimits::imageMessages()),
                TextInput::make('points')->numeric()->default(1),
                TextInput::make('order')->numeric()->default(1),
                Textarea::make('explanation')->columnSpanFull(),
                Repeater::make('options')
                    ->relationship('options')
                    ->label('Options')
                    ->schema([
                        TextInput::make('option_text')->required()->columnSpan(3),
                        Toggle::make('is_correct')->label('Correct?')->columnSpan(1),
                        TextInput::make('order')->numeric()->default(1)->columnSpan(1),
                    ])
                    ->columns(5)
                    ->defaultItems(4)
                    ->columnSpanFull()
                    ->reorderable('order'),
            ])
            ->visible($visible)
            ->columnSpanFull()
            ->collapsed()
            ->collapsible()
            ->reorderable('order');
    }

    protected static function moduleCertificatesSection(): Section
    {
        return Section::make('5. Certificates (optional)')
            ->description('Issue a participation or completion certificate when students finish this unit.')
            ->collapsed()
            ->schema([
                Toggle::make('provide_participation_certificate')
                    ->label('Participation certificate')
                    ->live()
                    ->hidden(function (Get $get): bool {
                        $allModules = $get('../../modules') ?? [];
                        $anybodyHasIt = collect($allModules)->contains('provide_participation_certificate', true);

                        return $anybodyHasIt && ! ($get('provide_participation_certificate'));
                    }),
                Toggle::make('provide_completion_certificate')
                    ->label('Completion certificate')
                    ->live()
                    ->hidden(function (Get $get): bool {
                        $allModules = $get('../../modules') ?? [];
                        $anybodyHasIt = collect($allModules)->contains('provide_completion_certificate', true);

                        return $anybodyHasIt && ! ($get('provide_completion_certificate'));
                    }),
                Select::make('certificate_issue_condition')
                    ->label('When to issue')
                    ->options([
                        'immediate' => 'Immediately after approval',
                        'completion' => 'After unit is completed',
                        'specific_date' => 'On a specific date',
                    ])
                    ->visible(fn (Get $get): bool => $get('provide_participation_certificate') || $get('provide_completion_certificate')),
                DatePicker::make('certificate_issue_date')
                    ->label('Issue date')
                    ->visible(fn (Get $get): bool => $get('certificate_issue_condition') === 'specific_date'),
            ])
            ->columns(2)
            ->columnSpanFull();
    }
}
