<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\Traits\HasRoles;
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes,HasRoles;

    protected $fillable = [
        'school_id',
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    // ── Role helpers ──────────────────────────────────────────────────────────

   

    // ── Relationships ─────────────────────────────────────────────────────────

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /** Projects this student is assigned to */
    public function assignedProjects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_student', 'student_id', 'project_id')
                    ->withPivot(['status', 'submission_notes', 'submission_file', 'submitted_at', 'reviewed_at', 'reviewed_by', 'feedback', 'grade'])
                    ->withTimestamps();
    }

    /** Projects created by this user (admin/superadmin) */
    public function createdProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    /** Notices created by this user */
    public function createdNotices(): HasMany
    {
        return $this->hasMany(Notice::class, 'created_by');
    }

    /** Syllabi created by this user */
    public function createdSyllabi(): HasMany
    {
        return $this->hasMany(Syllabus::class, 'created_by');
    }

    /** Schedules assigned to this faculty member */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'faculty_id');
    }

    /** Certificates earned by this student */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'student_id');
    }

    /** Certificates approved by this admin */
    public function approvedCertificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'approved_by');
    }
}