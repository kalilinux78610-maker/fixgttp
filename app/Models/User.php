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

use Tymon\JWTAuth\Contracts\JWTSubject;
use Filament\Auth\MultiFactor\Email\Contracts\HasEmailAuthentication;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements HasEmailAuthentication, JWTSubject, FilamentUser
{
    use HasFactory, Notifiable, SoftDeletes,HasRoles;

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

    public function toggleEmailAuthentication(bool $condition): void
    {
    }

    protected static function booted()
    {
        static::updated(function (User $user) {
            if ($user->wasChanged('institute') && $user->hasRole(['National Coordinator', 'Principal'])) {
                if ($user->institute !== 'both') {
                    // Automatically update all coordinated schools' institute type to match the Coordinator's institute type
                    $user->coordinatedSchools()->update(['institute' => $user->institute]);
                }
            }
        });

        static::deleting(function (User $user) {
            // Automatically delete corresponding Student record if it exists
            $user->student()->delete();

            // Automatically delete corresponding Faculty record if it exists
            $user->faculty()->delete();
        });
    }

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
        'password'          => 'hashed',
        'is_active'         => 'boolean',
        'passport_expiry'   => 'date',
        'role_level'        => 'integer',
        'is_alumni'         => 'boolean',
    ];

   
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function coordinatedSchools(): HasMany
    {
        return $this->hasMany(School::class, 'national_coordinator_id');
    }

    public function student(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(\App\Models\Student::class, 'user_id');
    }

    public function faculty(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(\App\Models\Faculty::class, 'user_id');
    }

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
}