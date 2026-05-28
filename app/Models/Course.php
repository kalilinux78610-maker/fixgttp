<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes, Auditable;

    protected $fillable = [
        'title',
        'description',
        'course_details_pdf',
        'cover_image',
        'start_date',
        'end_date',
        'enrollment_type',
        'school_id',
        'status',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order');
    }

    public function studentProgress()
    {
        return $this->hasMany(StudentProgress::class);
    }
    /**
     * Calculate course progress for a user using batch subqueries (no N+1).
     */
    public function calculateProgress(int $userId): float
    {
        $modules = $this->modules()
            ->withCount([
                'mcqAttempts as passed_mcq_count' => fn ($q) => $q->where('user_id', $userId)->where('passed', true),
                'criterias as total_criteria_count',
                'studentProgress as approved_progress_count' => fn ($q) => $q->where('user_id', $userId)->where('status', 'approved'),
            ])
            ->get();

        $total = $modules->count();
        if ($total === 0) {
            return 0;
        }

        $completed = $modules->filter(function ($module) {
            // MCQ-based modules: check if user passed at least once
            if ($module->type === 'mcq_test' || $module->mcq_enabled) {
                return $module->passed_mcq_count > 0;
            }

            // No criteria defined: any approved progress counts
            if ($module->total_criteria_count === 0) {
                return $module->approved_progress_count > 0;
            }

            // Criteria-based: all criteria must be approved
            return $module->approved_progress_count >= $module->total_criteria_count;
        })->count();

        return round(($completed / $total) * 100, 2);
    }
}
