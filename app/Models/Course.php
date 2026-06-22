<?php

namespace App\Models;

use App\Support\CurriculumApi;
use App\Traits\Auditable;
use App\Traits\ScopesToAcademicYear;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\CertificateBuilder\App\Models\CertificateBuilder;

class Course extends Model
{
    use HasFactory, SoftDeletes, Auditable, ScopesToAcademicYear;

    protected $fillable = [
        'title',
        'description',
        'course_details_pdf',
        'cover_image',
        'start_date',
        'end_date',
        'enrollment_type',
        'status',
        'is_enrollable',
    ];
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_enrollable' => 'boolean',
    ];
    /**
     * UI labels for enrollment_type values (keys must match DB: open, invite, batch).
     *
     * @return array<string, string>
     */
    public static function enrollmentTypeOptions(): array
    {
        return [
            'open' => 'Available for All Institutes',
            'invite' => 'Available for Selected Institutes',
        ];
    }

    public static function enrollmentTypeLabel(?string $type): string
    {
        if ($type === null || $type === '') {
            return '';
        }

        return static::enrollmentTypeOptions()[$type] ?? ucfirst(str_replace('_', ' ', $type));
    }

    public function institutes(): BelongsToMany
    {
        return $this->belongsToMany(School::class, 'course_institute', 'course_id', 'institute_id')
            ->withTimestamps();
    }

    public function enrolledUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_user', 'course_id', 'user_id')
            ->withTimestamps();
    }

    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order');
    }

    public function certificateBuilder()
    {
        return $this->belongsTo(CertificateBuilder::class);
    }

    public function submodules(): HasManyThrough
    {
        return $this->hasManyThrough(Submodule::class, Module::class);
    }

    public static function resolveSchoolId(?User $user): ?int
    {
        if (!$user) {
            return null;
        }

        return $user->school_id ?? $user->student?->school_id;
    }

    /**
     * Published courses visible on the student progress report (enrollment + prior submissions).
     */
    public function scopeVisibleInStudentReport(Builder $query, Student $student): Builder
    {
        return $query
            ->where('status', 'published')
            ->where(function (Builder $q) use ($student): void {
                $q->whereHas('enrolledUsers', fn(Builder $sq) => $sq->where('users.id', $student->user_id))
                  ->orWhereHas('studentProgress', fn(Builder $sq) => $sq->where('user_id', $student->user_id));
            });
    }

    /**
     * Published courses the user may browse (open or invite-matched institute).
     */
    public function scopePublishedForUser(Builder $query, ?User $user): Builder
    {
        $query->where('status', 'published');

        if (!$user) {
            return $query->where('enrollment_type', 'open');
        }

        $schoolId = static::resolveSchoolId($user);

        return $query->where(function (Builder $q) use ($schoolId): void {
            $q->where('enrollment_type', 'open');

            if ($schoolId) {
                $q->orWhere(function (Builder $sq) use ($schoolId): void {
                    $sq->where('enrollment_type', 'invite')
                        ->whereHas('institutes', fn(Builder $iq) => $iq->where('schools.id', $schoolId));
                });
            }
        });
    }

    public function isAccessibleToUser(?User $user, bool $allowExistingProgress = true): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        if ($this->enrollment_type === 'open') {
            return true;
        }

        if (!$user) {
            return false;
        }

        if ($allowExistingProgress && $this->studentProgress()->where('user_id', $user->id)->exists()) {
            return true;
        }

        if ($this->enrollment_type !== 'invite') {
            return false;
        }

        $schoolId = static::resolveSchoolId($user);

        if (!$schoolId) {
            return false;
        }

        return $this->institutes()->where('schools.id', $schoolId)->exists();
    }

    /**
     * Eager-load units (modules) and sessions (submodules) for API / reports.
     */
    public function scopeWithCurriculum(Builder $query): Builder
    {
        return $query->with(CurriculumApi::courseWithCurriculumRelations());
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
        $modules = $this->relationLoaded('modules')
            ? $this->modules
            : $this->modules()->with('submodules')->get();

        if ($modules->isEmpty()) {
            return 0;
        }

        $totalItems = 0;
        $completedItems = 0;

        foreach ($modules as $module) {
            if ($module->usesSubmodules()) {
                $submodules = $module->submodules;
                $totalItems += $submodules->count();
                $completedItems += $submodules->filter(
                    fn($submodule) => $submodule->isCompletedByUser($userId)
                )->count();
            } else {
                $totalItems += 1;
                if ($module->isCompletedByUser($userId)) {
                    $completedItems += 1;
                }
            }
        }

        if ($totalItems === 0) {
            return 0;
        }

        return round(($completedItems / $totalItems) * 100, 2);
    }
}
