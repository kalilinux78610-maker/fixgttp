<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes'; 
    protected $fillable = [
        'school_id',
        'name',
        'section',
        'academic_year',
        'institute',
        'program',
        'department',
        'semester',
        
        
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function timetableItems()
    {
        return $this->hasMany(TimetableItem::class, 'class_id');
    }

    public function homeworks()
    {
        return $this->hasMany(Homework::class, 'class_id');
    }
}
