<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'projects_tables';

    protected $fillable = [
        'school_id',
        'created_by',
        'title',
        'description',
        'guidelines',
        'milestones',
        'start_date',
        'deadline',
        'status',
    ];

    protected $casts = [
        'milestones'  => 'array',
        'start_date'  => 'date',
        'deadline'    => 'date',
    ];

    // ── Scopes ────────────────────────────────────────────────────────────────

    /** Global (trust-wide) projects */
    public function scopeGlobal($query)
    {
        return $query->whereNull('school_id');
    }

    /** Projects visible to a given school (own + global) */
    public function scopeVisibleTo($query, int $schoolId)
    {
        return $query->where(fn ($q) =>
            $q->where('school_id', $schoolId)->orWhereNull('school_id')
        );
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Students assigned to this project */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_student', 'project_id', 'student_id')
        ->using(ProjectStudent::class)
                    ->withPivot(['status', 'submission_notes', 'submission_file', 'submitted_at', 'reviewed_at', 'reviewed_by', 'feedback', 'grade'])
                    ->withTimestamps();
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function isGlobal(): bool
    {
        return is_null($this->school_id);
    }
}