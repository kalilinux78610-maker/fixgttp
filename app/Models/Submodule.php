<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submodule extends Model
{
    use SoftDeletes;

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

    public static function typeOptions(): array
    {
        return [
            'lecture' => 'Lecture',
            'video' => 'Video',
            'external_course' => 'External Course',
            'report_upload' => 'Report Upload (PDF)',
            'test_case' => 'Case Study (PDF)',
            'assignment' => 'Assignment (PDF)',
            'industry_visit' => 'Industry Visit (Image)',
            'poster' => 'Poster / Blog-style (Image)',
            'live_session' => 'Live Session',
            'mcq_test' => 'MCQ Test',
        ];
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
