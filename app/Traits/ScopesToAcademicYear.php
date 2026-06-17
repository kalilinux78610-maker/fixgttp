<?php

namespace App\Traits;

use App\Models\Scopes\AcademicYearScope;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin \Illuminate\Database\Eloquent\Model
 * @method static void addGlobalScope(\Illuminate\Database\Eloquent\Scope|\Closure|string $scope, \Closure $implementation = null)
 * @method static void creating(callable $callback)
 */
trait ScopesToAcademicYear
{
    /**
     * Boot the trait to add the global scope and event listeners.
     */
    protected static function bootScopesToAcademicYear()
    {
        // 1. Apply Global Scope
        static::addGlobalScope(new AcademicYearScope());

        // 2. Auto-inject academic_year_id on creation
        static::creating(function ($model) {
            if (request()->hasSession() && session()->has('academic_year_id') && empty($model->academic_year_id)) {
                $model->academic_year_id = session('academic_year_id');
            }
        });
    }
}
