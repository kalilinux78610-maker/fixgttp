<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'course_id',
        'title',
        'type',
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

    public function criterias()
    {
        return $this->hasMany(ModuleCriteria::class, 'module_id')->orderBy('order');
    }

    public function mcqQuestions()
    {
        return $this->hasMany(McqQuestion::class, 'module_id')->orderBy('order');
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
                ->where('status', 'approved')
                ->exists();
        }

        $approvedCriteria = $this->studentProgress()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->count();

        return $approvedCriteria >= $totalCriteria;
    }
}
