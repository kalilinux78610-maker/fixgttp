<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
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
        'status',
    ];
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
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

    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order');
    }

    public function submodules(): HasManyThrough
    {
        return $this->hasManyThrough(Submodule::class, Module::class);
    }

    /**
     * Eager-load units (modules) and sessions (submodules) for API / reports.
     */
    public function scopeWithCurriculum($query)
    {
        return $query->with([
            'modules' => fn ($q) => $q->orderBy('order'),
            'modules.submodules' => fn ($q) => $q->orderBy('order'),
            'modules.submodules.mcqQuestions.options',
            'modules.criterias',
        ]);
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
            ->with('submodules')
            ->get();

        $total = $modules->count();
        if ($total === 0) {
            return 0;
        }

        $completed = $modules->filter(
            fn (Module $module): bool => $module->isCompletedByUser($userId)
        )->count();

        return round(($completed / $total) * 100, 2);
    }
}
