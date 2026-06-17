<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAttendance extends Model
{
    use SoftDeletes;

    use HasFactory;

    protected $table = 'student_attendance';

    protected $fillable = [
        'school_id',
        'student_id',
        'class_id',
        'subject_id',
        'teacher_id',
        'date',
        'status',
        'remarks',
        'is_synced',
        'device_marked_at',
    ];

    protected $casts = [
        'date' => 'date',
        'is_synced' => 'boolean',
        'device_marked_at' => 'datetime',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
