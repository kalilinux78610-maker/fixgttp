<?php

namespace App\Models;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use SoftDeletes, Auditable;

    /** @var list<string> */
    protected const STANDALONE_CONTENT_FIELDS = [
        'type',
        'overview',
        'external_url',
        'file_path',
        'link_visible_time',
        'requires_proof_upload',
        'mcq_enabled',
        'mcq_pass_percent',
        'mcq_max_attempts',
        'mcq_shuffle',
        'mcq_time_limit_minutes',
        'mcq_show_answers',
    ];

    public function usesMcq(): bool
    {
        return $this->type === 'mcq_test' || (bool) $this->mcq_enabled;
    }

    public function normalizeMcqAttributes(): void
    {
        if ($this->usesMcq()) {
            return;
        }

        $this->mcq_enabled = false;
        $this->mcq_shuffle = false;
        $this->mcq_show_answers = 'after_attempts';
    }

    protected static function booted(): void
    {
        static::saving(function (Module $module): void {
            $module->normalizeMcqAttributes();

            if (! $module->use_submodules) {
                return;
            }

            foreach (self::STANDALONE_CONTENT_FIELDS as $field) {
                if (in_array($field, ['requires_proof_upload', 'mcq_enabled', 'mcq_shuffle'], true)) {
                    $module->{$field} = false;

                    continue;
                }

                // DB column is NOT NULL — use defaults when unit uses sessions (MCQ lives on submodules).
                if ($field === 'mcq_show_answers') {
                    $module->{$field} = 'after_attempts';

                    continue;
                }

                $module->{$field} = null;
            }
        });

        static::saved(function (Module $module): void {
            if ($module->use_submodules) {
                $module->mcqQuestions()->delete();

                return;
            }

            $module->submodules()->delete();
        });
    }

    protected $casts = [
        'use_submodules' => 'boolean',
        'is_sequential' => 'boolean',
        'requires_proof_upload' => 'boolean',
        'provide_participation_certificate' => 'boolean',
        'provide_completion_certificate' => 'boolean',
        'mcq_enabled' => 'boolean',
        'mcq_shuffle' => 'boolean',
        'deadline_date' => 'date',
        'scheduled_from' => 'date',
        'scheduled_to' => 'date',
    ];

    protected $fillable = [
        'course_id',
        'title',
        'use_submodules',
        'type',
        'overview',
        'scheduled_from',
        'scheduled_to',
        'scheduled_month',
        'order',
        'duration_hours',
        'is_sequential',
        'deadline_date',
        'reminder_days_before',
        'external_url',
        'file_path',
        'mcq_enabled',
        'mcq_pass_percent',
        'mcq_max_attempts',
        'mcq_shuffle',
        'mcq_time_limit_minutes',
        'mcq_show_answers',
        'link_visible_time',
        'requires_proof_upload',
        'provide_participation_certificate',
        'provide_completion_certificate',
        'certificate_issue_condition',
        'certificate_issue_date',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function submodules(): HasMany
    {
        return $this->hasMany(Submodule::class)->orderBy('order');
    }

    public function usesSubmodules(): bool
    {
        return (bool) $this->use_submodules;
    }

    public function criterias()
    {
        return $this->hasMany(ModuleCriteria::class, 'module_id')->orderBy('order');
    }

    public function mcqQuestions()
    {
        return $this->hasMany(McqQuestion::class, 'module_id')
            ->whereNull('submodule_id')
            ->orderBy('order');
    }

    public function studentProgress()
    {
        return $this->hasMany(StudentProgress::class);
    }

    public function mcqAttempts()
    {
        return $this->hasMany(McqAttempt::class);
    }

    public function isCompletedByUser($userId)
    {
        if ($this->usesSubmodules()) {
            $submodules = $this->relationLoaded('submodules')
                ? $this->submodules
                : $this->submodules()->get();

            if ($submodules->isEmpty()) {
                return false;
            }

            return $submodules->every(fn (Submodule $submodule): bool => $submodule->isCompletedByUser($userId));
        }

        if ($this->type === 'mcq_test' || ($this->mcq_enabled)) {
            return $this->mcqAttempts()
                ->where('user_id', $userId)
                ->where('passed', true)
                ->exists();
        }

        $totalCriteria = $this->criterias()->count();
        if ($totalCriteria === 0) {
            return $this->studentProgress()
                ->where('user_id', $userId)
                ->whereNull('submodule_id')
                ->where('status', 'approved')
                ->exists();
        }

        $approvedCriteria = $this->studentProgress()
            ->where('user_id', $userId)
            ->whereNull('submodule_id')
            ->where('status', 'approved')
            ->whereNotNull('criteria_id')
            ->distinct()
            ->count('criteria_id');

        return $approvedCriteria >= $totalCriteria;
    }
}
