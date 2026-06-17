<?php

namespace App\Models;

use App\Observers\StudentProgressObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;
use App\Traits\Auditable;


#[ObservedBy([StudentProgressObserver::class])]
class StudentProgress extends Model
{
    use SoftDeletes;

    use  Auditable;
    protected $fillable = [
        'user_id',
        'course_id',
        'module_id',
        'submodule_id',
        'criteria_id',
        'status',
        'submitted_value',
        'file_path',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
        'submitted_at',
    ];

    protected $casts = [];


    protected $table = 'student_progress';

    protected static function booted(): void
    {
        static::saving(function (StudentProgress $progress): void {
            static::validateRelationships($progress);
        });
    }

    protected static function validateRelationships(StudentProgress $progress): void
    {
        $module = Module::query()->find($progress->module_id);

        if (! $module) {
            throw ValidationException::withMessages([
                'module_id' => 'The selected module does not exist.',
            ]);
        }

        if ((int) $progress->course_id !== (int) $module->course_id) {
            throw ValidationException::withMessages([
                'course_id' => 'The course does not match this module.',
            ]);
        }

        if (! $progress->criteria_id && ! $progress->submodule_id) {
            if ($module->criterias()->exists()) {
                throw ValidationException::withMessages([
                    'criteria_id' => 'A grading criterion is required for this unit.',
                ]);
            }

            if ($module->usesSubmodules()) {
                throw ValidationException::withMessages([
                    'submodule_id' => 'Units with sessions require a session for each submission.',
                ]);
            }

            return;
        }

        if ($progress->submodule_id) {
            $submodule = Submodule::query()->find($progress->submodule_id);

            if (! $submodule) {
                throw ValidationException::withMessages([
                    'submodule_id' => 'The selected session does not exist.',
                ]);
            }

            if ((int) $submodule->module_id !== (int) $progress->module_id) {
                throw ValidationException::withMessages([
                    'submodule_id' => 'This session does not belong to the selected module.',
                ]);
            }
        }

        if ($progress->criteria_id) {
            $criteria = ModuleCriteria::query()->find($progress->criteria_id);

            if (! $criteria) {
                throw ValidationException::withMessages([
                    'criteria_id' => 'The selected criterion does not exist.',
                ]);
            }

            if ((int) $criteria->module_id !== (int) $progress->module_id) {
                throw ValidationException::withMessages([
                    'criteria_id' => 'This criterion does not belong to the selected module.',
                ]);
            }
        }

        if ($module->usesSubmodules()) {
            if (! $progress->submodule_id) {
                throw ValidationException::withMessages([
                    'submodule_id' => 'Units with sessions require a session for each submission.',
                ]);
            }
        } elseif ($progress->submodule_id) {
            throw ValidationException::withMessages([
                'submodule_id' => 'Standalone units cannot have session-scoped submissions.',
            ]);
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function submodule(): BelongsTo
    {
        return $this->belongsTo(Submodule::class);
    }

    public function criteria(): BelongsTo
    {
        return $this->belongsTo(ModuleCriteria::class, 'criteria_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
