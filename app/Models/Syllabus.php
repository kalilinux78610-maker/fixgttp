<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Syllabus extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'syllabi_schedules_and_certificates_tables';

    protected $fillable = [
        'school_id',
        'created_by',
        'title',
        'academic_year',
        'description',
        'content',
        'is_active',
    ];

    protected $casts = [
        'content'   => 'array',
        'is_active' => 'boolean',
    ];

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeGlobal($query)
    {
        return $query->whereNull('school_id');
    }

    public function scopeVisibleTo($query, int $schoolId)
    {
        return $query->where(fn ($q) =>
            $q->where('school_id', $schoolId)->orWhereNull('school_id')
        );
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function isGlobal(): bool
    {
        return is_null($this->school_id);
    }
}