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
        'cover_image',
        'start_date',
        'end_date',
        'total_hours',
        'enrollment_type',
        'status',
        'pass_percentage',
    ];

    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order');
    }

    public function studentProgress()
    {
        return $this->hasMany(StudentProgress::class);
    }
}
