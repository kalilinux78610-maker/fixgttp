<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\SchoolObserver;

#[ObservedBy(SchoolObserver::class)]
class School extends Model
{
    use SoftDeletes;

    use HasFactory, Auditable;

    // Lifecycle hooks extracted to App\Observers\SchoolObserver
    // Registered via #[ObservedBy] attribute on this class

    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'email',
        'logo',
        'is_active',
        'institute',
        'national_coordinator_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'institute' => 'string',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function notices(): HasMany
    {
        return $this->hasMany(Notice::class);
    }

    public function syllabi(): HasMany
    {
        return $this->hasMany(Syllabus::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function faculties(): HasMany
    {
        return $this->hasMany(Faculty::class);
    }

    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'school_id');
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_institute', 'institute_id', 'course_id')
            ->withTimestamps();
    }
   public function principal(): HasOne
    {
        return $this->hasOne(User::class)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Principal');
            });
    }
    public function principals(): HasMany
    {
        return $this->hasMany(User::class)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Principal');
            });
    }

    public function nationalCoordinators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'national_coordinator_school', 'school_id', 'user_id')
            ->withTimestamps();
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