<?php

namespace App\Models;

use App\Models\Concerns\DispatchesAsyncImageUploads;
use App\Traits\Auditable;
use App\Traits\ScopesToAcademicYear;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    use SoftDeletes;
    use ScopesToAcademicYear;

    use DispatchesAsyncImageUploads;
    use HasFactory, Auditable;

    protected $fillable = [
        'user_id',
        'school_id',
        'class_id',
        'roll_number',
        'admission_number',
        'date_of_birth',
        'gender',
        'blood_group',
        'address',
        'parent_name',
        'parent_mobile',
        'parent_user_id',
        'is_active',
        'city',
        'state',
        'state_code',
        'institute',
        'department',
        'semester',
        'program',
        'image',
        'section',
        'father_name',
        'father_contact_number',
        'alternative_mobile_number',
        'mobile_number',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'image' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_user_id');
    }

    /**
     * Scope a query to only include active models.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive models.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Calculate the average progress across all enrolled courses for this student.
     */
    public function calculateOverallProgress(): int
    {
        $user = $this->user;
        if (!$user) return 0;

        $courses = \App\Models\Course::visibleInStudentReport($this)
            ->with(['modules.submodules'])
            ->get();

        if ($courses->isEmpty()) return 0;

        $totalProgress = 0;
        foreach ($courses as $course) {
            $totalProgress += $course->calculateProgress($user->id);
        }

        return (int) round($totalProgress / $courses->count());
    }
}