<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Auditable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\Traits\HasRoles;

use Tymon\JWTAuth\Contracts\JWTSubject;
use Filament\Auth\MultiFactor\Email\Contracts\HasEmailAuthentication;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\UserObserver;

#[ObservedBy(UserObserver::class)]
class User extends Authenticatable implements HasEmailAuthentication, JWTSubject, FilamentUser
{
    use SoftDeletes;

    use HasFactory, Notifiable, HasRoles, Auditable;

    public function canAccessPanel(Panel $panel): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->roles()->exists()) {
            return true;
        }

        return $this->can('view_dashboard');
    }

    public function hasEmailAuthentication(): bool
    {
        return true;
    }

    protected $appends = ['role'];

    public function getRoleAttribute(): string
    {
        return $this->getRoleNames()->first() ?? 'N/A';
    }

    public function toggleEmailAuthentication(bool $condition): void
    {
    }

    // Lifecycle hooks extracted to App\Observers\UserObserver
    // Registered via #[ObservedBy] attribute on this class

    protected $fillable = [
        'school_id',
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'is_active',
        'passport_number',
        'passport_expiry',
        'role_level',
        'is_alumni',
        'institute',

    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'passport_expiry' => 'date',
        'role_level' => 'integer',
        'is_alumni' => 'boolean',
    ];


    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function coordinatedSchools(): BelongsToMany
    {
        return $this->belongsToMany(School::class, 'national_coordinator_school', 'user_id', 'school_id')
            ->withTimestamps();
    }

    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_user', 'user_id', 'course_id')
            ->withTimestamps();
    }

    public function student(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(\App\Models\Student::class, 'user_id');
    }

    public function faculty(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(\App\Models\Faculty::class, 'user_id');
    }

    /**
     * Projects assigned to this user as a student.
     *
     * NOTE: The pivot column is named 'student_id' but it references 'users.id'
     * (confirmed in migration: foreignId('student_id')->constrained('users')).
     * This is a naming inconsistency in the DB schema — the column stores user IDs.
     */
    public function assignedProjects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_student', 'student_id', 'project_id')
            ->withPivot(['status', 'submission_notes', 'submission_file', 'submitted_at', 'reviewed_at', 'reviewed_by', 'feedback', 'grade'])
            ->withTimestamps();
    }

    public function createdProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    public function createdNotices(): HasMany
    {
        return $this->hasMany(Notice::class, 'created_by');
    }

    public function createdSyllabi(): HasMany
    {
        return $this->hasMany(Syllabus::class, 'created_by');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'faculty_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'student_id');
    }

    public function approvedCertificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'approved_by');
    }

    public function studentProgress(): HasMany
    {
        return $this->hasMany(StudentProgress::class);
    }

    public function isStudentAccount(): bool
    {
        return $this->hasRole('Student');
    }

    /**
     * Staff who may view other students' reports and approve/reject submissions (Filament + API).
     */
    public function canReviewStudentSubmissions(): bool
    {
        if ($this->can('edit_student_reports') || $this->can('view_student_reports')) {
            return true;
        }

        return $this->hasAnyRole([
            'Super Admin',
            'Admin',
            'Principal',
            'National Coordinator',
            'Faculty',
        ], 'web');
    }

    public function mcqAttempts(): HasMany
    {
        return $this->hasMany(McqAttempt::class);
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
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
}