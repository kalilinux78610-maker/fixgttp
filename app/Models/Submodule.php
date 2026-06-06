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

    protected static function booted(): void
    {
        static::saving(function (Submodule $submodule): void {
            if ($submodule->type === 'mcq_test') {
                return;
            }

            $submodule->mcq_pass_percent = null;
            $submodule->mcq_max_attempts = null;
            $submodule->mcq_time_limit_minutes = null;
            $submodule->mcq_shuffle = false;
            $submodule->mcq_show_answers = 'after_attempts';
        });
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
