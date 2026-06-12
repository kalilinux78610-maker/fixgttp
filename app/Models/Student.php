<?php

namespace App\Models;

use App\Models\Concerns\DispatchesAsyncImageUploads;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    use DispatchesAsyncImageUploads;
    use HasFactory, Auditable;

    protected $fillable = [
        'user_id',
        'school_id',
        'class_id',
        'roll_number',
        'admission_number',
        'date_of_birth',
        'gender',
        'blood_group',
        'address',
        'parent_name',
        'parent_mobile',
        'parent_user_id',
        'is_active',
        'city',
        'state',
        'state_code',
        'institute',
        'department',
        'semester',
        'program',
        'image',
        'section',
        'father_name',
        'father_contact_number',
        'alternative_mobile_number',
        'mobile_number',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'image' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_user_id');
    }
}
