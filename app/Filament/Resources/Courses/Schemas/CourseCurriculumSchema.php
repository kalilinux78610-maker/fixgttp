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
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Validation\Rule;

class CourseCurriculumSchema
{
    public static function structureChangeNeedsConfirmation(bool $previousState, Get $get): bool
    {
        if (! $previousState) {
            return self::unitHasStandaloneContent($get);
        }

        return self::unitHasSessions($get);
    }

    public static function unitHasStandaloneContent(Get $get): bool
    {
        if (filled($get('type'))) {
            return true;
        }

        if (filled($get('overview'))) {
            return true;
        }

        if (filled($get('external_url'))) {
            return true;
        }

        if (filled($get('file_path'))) {
            return true;
        }

        if ((bool) $get('mcq_enabled')) {
            return true;
        }

        return count($get('mcqQuestions') ?? []) > 0;
    }

    public static function unitHasSessions(Get $get): bool
    {
        return count($get('submodules') ?? []) > 0;
    }

    public static function ensureDefaultSession(Set $set, Get $get): void
    {
        if (($get('submodules') ?? []) !== []) {
            return;
        }

        $set('submodules', [
            [
                'title' => 'Session 1',
                'order' => 1,
                'delivery_mode' => 'in_person',
            ],
        ]);
    }

    /**
     * All units on the course form (root-relative path — not dependent on repeater nesting depth).
     *
     * @return array<int, mixed>
     */
    public static function courseModules(Get $get): array
    {
        $modules = $get('modules');

        return is_array($modules) ? $modules : [];
    }

    protected static function isStudentSubmissionType(Get $get): bool
    {
        return in_array($get('type'), Submodule::studentSubmissionTypes(), true);
    }

    /**
     * Instructions for students + optional reference file (students upload their own work).
     *
     * @return array<int, mixed>
     */
    protected static function overviewRichEditor(callable $baseVisible, ?callable $dehydrated = null): RichEditor
    {
        $isLecture = fn (Get $get): bool => $baseVisible($get) && $get('type') === Submodule::TYPE_LECTURE;
        $isActivity = fn (Get $get): bool => $baseVisible($get) && self::isStudentSubmissionType($get);
        $visible = fn (Get $get): bool => $isLecture($get) || $isActivity($get);
        $dehydrate = $dehydrated ?? $visible;

        return RichEditor::make('overview')
            ->label(fn (Get $get): string => $isLecture($get)
                ? 'Lecture overview'
                : 'Activity instructions & guidelines')
            ->helperText(fn (Get $get): ?string => $isActivity($get)
                ? 'Tell students what to do. They will submit their work in the format you selected above (PDF, image, etc.).'
                : null)
            ->required($visible)
            ->extraInputAttributes(['required' => false])
            ->validationMessages(['required' => 'Overview content is required.'])
            ->visible($visible)
            ->dehydrated($dehydrate)
            ->columnSpanFull()
            ->live(onBlur: true);
    }

    protected static function studentSubmissionActivityFields(callable $visible, ?callable $dehydrated = null): array
    {
        $dehydrate = $dehydrated ?? $visible;

        return [
            FileUpload::make('file_path')
                ->label(fn (Get $get) => match ($get('type')) {
                    'report_upload', 'test_case', 'assignment' => 'Reference PDF for students (optional)',
                    default => 'Reference image for students (optional)',
                })
                ->acceptedFileTypes(fn (Get $get): array => in_array($get('type'), ['report_upload', 'test_case', 'assignment'], true)
                    ? ['application/pdf']
                    : ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                ->image(fn (Get $get): bool => ! in_array($get('type'), ['report_upload', 'test_case', 'assignment'], true))
                ->disk('public')
                ->maxSize(fn (Get $get): int => in_array($get('type'), ['report_upload', 'test_case', 'assignment'], true)
                    ? FileUploadLimits::PDF_KB
                    : FileUploadLimits::IMAGE_KB)
                ->helperText('Optional sample or briefing material. Do not upload the student’s submission here.')
                ->visible($visible)
                ->dehydrated($dehydrate)
                ->columnSpanFull(),
        ];
    }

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
                        ->helperText('Off → step 4 is one content form for the whole unit. On → step 4 hides that form; you add Session 1, Session 2, … each with its own type and files. Changing this after saving clears content stored in the other mode.')
                        ->live()
                        ->default(false)
                        ->afterStateUpdated(function (bool $state, Toggle $component, Set $set, Get $get, $livewire): void {
                            $previousState = ! $state;

                            if (! self::structureChangeNeedsConfirmation($previousState, $get)) {
                                if ($state) {
                                    self::ensureDefaultSession($set, $get);
                                }

                                return;
                            }

                            $component->state($previousState);

                            $livewire->mountAction('confirmUnitStructureChange', [
                                'statePath' => $component->getStatePath(),
                                'newValue' => $state,
                            ]);
                        })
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
            ->reorderable('order');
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

            self::overviewRichEditor($visibleWhenStandalone),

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

            ...self::studentSubmissionActivityFields(
                fn (Get $get): bool => $visibleWhenStandalone($get) && self::isStudentSubmissionType($get),
                $visibleWhenStandalone,
            ),
        ];
    }

    protected static function submodulesRepeater(): Repeater
    {
        return Repeater::make('submodules')
            ->relationship('submodules')
            ->label('')
            ->addActionLabel('Add session')
            ->minItems(fn (Get $get): int => (bool) $get('use_submodules') ? 1 : 0)
            ->validationMessages([
                'min' => 'Add at least one session before saving this unit.',
            ])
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
                    ->description(fn (Get $get): string => match (true) {
                        $get('type') === 'mcq_test' => 'Set pass rules and add MCQ questions below.',
                        self::isStudentSubmissionType($get) => 'Add instructions for students. They will upload their work (PDF/image) in the app — you do not upload their submission here.',
                        default => 'Fields depend on the content type selected above.',
                    })
                    ->schema(self::submoduleContentFields())
                    ->columnSpanFull(),
            ])
            ->itemLabel(fn (array $state): ?string => isset($state['order'], $state['title'])
                ? "Session {$state['order']}: {$state['title']}"
                : ($state['title'] ?? 'New session'))
            ->reorderable('order')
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
        $urlTypes = ['external_course', 'video', 'live_session'];
        $usesUrl = fn (Get $get): bool => $notLecture($get) && in_array($get('type'), $urlTypes, true);
        $isStudentSubmission = fn (Get $get): bool => $notLecture($get) && self::isStudentSubmissionType($get);

        return [
            self::overviewRichEditor(fn (): bool => true),

            TextInput::make('external_url')
                ->label(fn (Get $get) => match ($get('type')) {
                    'video' => 'Video URL (YouTube)',
                    'live_session' => 'Live session link',
                    default => 'External URL',
                })
                ->url()
                ->required(fn (Get $get): bool => $usesUrl($get) && $get('type') !== 'live_session')
                ->extraInputAttributes(['required' => false])
                ->visible($usesUrl)
                ->dehydrated($usesUrl)
                ->columnSpanFull(),

            TextInput::make('link_visible_time')
                ->label('Link visible from')
                ->visible(fn (Get $get): bool => $notLecture($get) && $get('type') === 'live_session')
                ->dehydrated(fn (Get $get): bool => $notLecture($get) && $get('type') === 'live_session')
                ->columnSpanFull(),

            Toggle::make('requires_proof_upload')
                ->label('Student must upload proof')
                ->visible(fn (Get $get): bool => $notLecture($get) && $get('type') === 'external_course')
                ->dehydrated(fn (Get $get): bool => $notLecture($get) && $get('type') === 'external_course')
                ->columnSpanFull(),

            ...self::studentSubmissionActivityFields(
                $isStudentSubmission,
                $isStudentSubmission,
            ),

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
                    ...self::mcqSettingsFields($isMcqSession),
                    self::mcqQuestionsRepeater(
                        $isMcqSession,
                        fn (Get $get): int => $get('type') === 'mcq_test' ? 1 : 0,
                    ),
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
                ...self::mcqSettingsFields(
                    fn (Get $get): bool => (bool) $get('mcq_enabled') || $get('type') === 'mcq_test'
                ),
                self::mcqQuestionsRepeater(
                    fn (Get $get): bool => $get('mcq_enabled') || $get('type') === 'mcq_test',
                    fn (Get $get): int => ($get('mcq_enabled') || $get('type') === 'mcq_test') ? 1 : 0,
                ),
            ])
            ->columns(3)
            ->columnSpanFull();
    }

    /**
     * @return array<int, mixed>
     */
    protected static function mcqSettingsFields(?callable $dehydratedWhen = null): array
    {
        $dehydrate = $dehydratedWhen ?? fn (): bool => true;

        return [
            TextInput::make('mcq_pass_percent')
                ->label('Pass %')
                ->numeric()
                ->suffix('%')
                ->default(60)
                ->dehydrated($dehydrate),
            TextInput::make('mcq_max_attempts')
                ->label('Max attempts')
                ->numeric()
                ->default(3)
                ->dehydrated($dehydrate),
            Toggle::make('mcq_shuffle')
                ->label('Shuffle questions')
                ->dehydrated($dehydrate),
            TextInput::make('mcq_time_limit_minutes')
                ->label('Time limit (minutes)')
                ->numeric()
                ->dehydrated($dehydrate),
            Select::make('mcq_show_answers')
                ->label('Show answers')
                ->options([
                    'immediately' => 'Immediately',
                    'after_attempts' => 'After attempts',
                    'never' => 'Never',
                ])
                ->default('after_attempts')
                ->dehydrated($dehydrate),
        ];
    }

    protected static function mcqQuestionsRepeater(callable $visible, ?callable $minItemsWhen = null): Repeater
    {
        $minItems = $minItemsWhen ?? fn (): int => 0;

        return Repeater::make('mcqQuestions')
            ->relationship('mcqQuestions')
            ->label('Questions')
            ->addActionLabel('Add question')
            ->minItems($minItems)
            ->validationMessages([
                'min' => 'Add at least one MCQ question.',
            ])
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
                        $allModules = self::courseModules($get);
                        $anybodyHasIt = collect($allModules)->contains('provide_participation_certificate', true);

                        return $anybodyHasIt && ! ($get('provide_participation_certificate'));
                    }),
                Toggle::make('provide_completion_certificate')
                    ->label('Completion certificate')
                    ->live()
                    ->hidden(function (Get $get): bool {
                        $allModules = self::courseModules($get);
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
