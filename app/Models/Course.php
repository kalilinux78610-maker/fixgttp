<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'course_details_pdf',
        'cover_image',
        'start_date',
        'end_date',
        'enrollment_type',
        'school_id',
        'status',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order');
    }

    public function studentProgress()
    {
        return $this->hasMany(StudentProgress::class);
    }
    public function calculateProgress($userId)
    {
        $totalModules = $this->modules()->count();
        if ($totalModules === 0) {
            return 0;
        }

        $completedModulesCount = 0;
        foreach ($this->modules as $module) {
            if ($module->isCompletedByUser($userId)) {
                $completedModulesCount++;
            }
        }

        return round(($completedModulesCount / $totalModules) * 100, 2);
    }
}
