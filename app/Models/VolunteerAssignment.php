<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerAssignment extends Model
{
    use SoftDeletes;

    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'free_slot_id',
        'assigned_to_school_id',
        'assigned_to_class_id',
        'assigned_by',
        'assignment_date',
        'purpose',
        'status',
    ];

    protected $casts = [
        'assignment_date' => 'date',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function freeSlot(): BelongsTo
    {
        return $this->belongsTo(FacultyFreeSlot::class, 'free_slot_id');
    }

    public function assignedToSchool(): BelongsTo
    {
        return $this->belongsTo(School::class, 'assigned_to_school_id');
    }

    public function assignedToClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'assigned_to_class_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
