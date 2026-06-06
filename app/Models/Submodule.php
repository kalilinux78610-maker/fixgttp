<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Submodule extends Model
{
    use SoftDeletes, Auditable;

    public const TYPE_LECTURE = 'lecture';

    public const TYPE_POSTER = 'poster';

    protected $fillable = [
        'module_id',
        'title',
        'order',
        'type',
        'delivery_mode',
        'overview',
        'external_url',
        'file_path',
        'link_visible_time',
        'requires_proof_upload',
        'mcq_pass_percent',
        'mcq_max_attempts',
        'mcq_shuffle',
        'mcq_time_limit_minutes',
        'mcq_show_answers',
    ];

    protected $casts = [
        'order' => 'integer',
        'requires_proof_upload' => 'boolean',
        'mcq_shuffle' => 'boolean',
    ];

    /** @return list<string> */
    public static function studentSubmissionTypes(): array
    {
        return [
            'report_upload',
            'test_case',
            'assignment',
            'industry_visit',
            'poster',
        ];
    }

    public function expectsStudentSubmission(): bool
    {
        return in_array($this->type, self::studentSubmissionTypes(), true);
    }

    public static function typeOptions(): array
    {
        return [
            'lecture' => 'Lecture (instructions)',
            'video' => 'Video (URL)',
            'external_course' => 'External course (URL)',
            'report_upload' => 'Student submits — Report (PDF)',
            'test_case' => 'Student submits — Case study (PDF)',
            'assignment' => 'Student submits — Assignment (PDF)',
            'industry_visit' => 'Student submits — Image (e.g. visit photo)',
            'poster' => 'Student submits — Poster / blog image',
            'live_session' => 'Live session (link)',
            'mcq_test' => 'MCQ test',
        ];
    }

    /** @var list<string> */
    private const CONTENT_FIELDS = [
        'overview',
        'external_url',
        'file_path',
        'link_visible_time',
        'requires_proof_upload',
        'mcq_pass_percent',
        'mcq_max_attempts',
        'mcq_shuffle',
        'mcq_time_limit_minutes',
        'mcq_show_answers',
    ];

    protected static function booted(): void
    {
        static::saving(function (Submodule $submodule): void {
            $submodule->normalizeContentAttributes();
        });
    }

    public function normalizeContentAttributes(): void
    {
        $allowed = self::contentFieldsForType($this->type);

        foreach (self::CONTENT_FIELDS as $field) {
            if (in_array($field, $allowed, true)) {
                continue;
            }

            if (in_array($field, ['requires_proof_upload', 'mcq_shuffle'], true)) {
                $this->{$field} = false;

                continue;
            }

            if ($field === 'mcq_show_answers') {
                $this->{$field} = 'after_attempts';

                continue;
            }

            $this->{$field} = null;
        }
    }

    /** @return list<string> */
    private static function contentFieldsForType(?string $type): array
    {
        return match ($type) {
            self::TYPE_LECTURE => ['overview'],
            'video' => ['external_url'],
            'external_course' => ['external_url', 'requires_proof_upload'],
            'live_session' => ['external_url', 'link_visible_time'],
            'mcq_test' => [
                'mcq_pass_percent',
                'mcq_max_attempts',
                'mcq_shuffle',
                'mcq_time_limit_minutes',
                'mcq_show_answers',
            ],
            'report_upload', 'test_case', 'assignment', 'industry_visit', 'poster' => ['overview', 'file_path'],
            default => [],
        };
    }

    public static function deliveryModeOptions(): array
    {
        return [
            'virtual' => 'Virtual',
            'in_person' => 'In-person',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function studentProgress(): HasMany
    {
        return $this->hasMany(StudentProgress::class);
    }

    public function mcqQuestions(): HasMany
    {
        return $this->hasMany(McqQuestion::class)->orderBy('order');
    }

    public function mcqAttempts(): HasMany
    {
        return $this->hasMany(McqAttempt::class);
    }

    public function isLecture(): bool
    {
        return $this->type === self::TYPE_LECTURE;
    }

    public function isPoster(): bool
    {
        return $this->type === self::TYPE_POSTER;
    }

    public function isMediaType(): bool
    {
        return in_array($this->type, [
            'video',
            'external_course',
            'report_upload',
            'test_case',
            'assignment',
            'industry_visit',
            'poster',
            'live_session',
        ], true);
    }

    public function isCompletedByUser(int $userId): bool
    {
        $module = $this->module;

        if (! $module) {
            return false;
        }

        if ($this->type === 'mcq_test') {
            return $this->mcqAttempts()
                ->where('user_id', $userId)
                ->where('passed', true)
                ->exists();
        }

        $criteriaIds = $module->criterias()->pluck('id');

        if ($criteriaIds->isNotEmpty()) {
            $approvedCount = $this->studentProgress()
                ->where('user_id', $userId)
                ->where('status', 'approved')
                ->whereIn('criteria_id', $criteriaIds)
                ->distinct()
                ->count('criteria_id');

            return $approvedCount >= $criteriaIds->count();
        }

        return $this->studentProgress()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->exists();
    }
}
