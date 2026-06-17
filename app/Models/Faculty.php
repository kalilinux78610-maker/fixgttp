<?php

namespace App\Models;

use App\Models\Concerns\DispatchesAsyncImageUploads;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faculty extends Model
{
    use SoftDeletes;

    use DispatchesAsyncImageUploads;
    use HasFactory, Auditable;

    protected $fillable = [
        'user_id',
        'school_id',
        'class_id',
        'roll_number',
        'date_of_birth',
        'gender',
        'blood_group',
        'address',
        'academic_year',
        'is_active',
        'institute',
        'department',
        'semester',
        'program',
        'image',
        'passport_number',
        'passport_expiry',
        'city',
        'state',
        'state_code',
        'section',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'passport_expiry' => 'date',
        'is_active' => 'boolean',
        'class_id' => 'array',
        'section' => 'array',
        'department' => 'array',
        'program' => 'array',
        'semester' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    // schoolClass relationship removed as class_id is now an array of IDs

    /**
     * Scope a query to only include active models.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive models.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
}