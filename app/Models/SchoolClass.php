<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Observers\SchoolClassObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolClass extends Model
{
    use SoftDeletes;

    use Auditable;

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

    protected $casts = [];


    protected static function boot(): void
    {
        parent::boot();
        static::observe(SchoolClassObserver::class);
    }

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

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function hasFaculties(): bool
    {
        return Faculty::whereJsonContains('class_id', (string) $this->id)
            ->orWhereJsonContains('class_id', $this->id)
            ->exists();
    }
}