<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacultyFreeSlot extends Model
{
    use SoftDeletes;

    use HasFactory;

    protected $table = 'faculty_free_slots';

    protected $fillable = [
        'teacher_id',
        'school_id',
        'timetable_period_id',
        'day_of_week',
        'start_time',
        'end_time',
        'specific_date',
        'status',
        'note',
    ];

    protected $casts = [
        'specific_date' => 'date',
        'day_of_week' => 'integer',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function timetablePeriod(): BelongsTo
    {
        return $this->belongsTo(TimetableItem::class, 'timetable_period_id');
    }
}
