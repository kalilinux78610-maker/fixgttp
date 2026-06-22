<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\ScopesToAcademicYear;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notice extends Model
{
    use HasFactory, SoftDeletes, Auditable, ScopesToAcademicYear;

    protected $fillable = [
        'institute',
        'school_id',
        'school_ids',
        'college_ids',
        'created_by',
        'title',
        'body',
        'type',
        'target_audience',
        'target_class',
        'target_section',
        'target_program',
        'target_department',
        'target_semester',
        'send_push',
        'publish_at',
        'expires_at',
    ];

    protected $casts = [
        'school_ids' => 'array',
        'college_ids' => 'array',
        'send_push'  => 'boolean',
        'publish_at' => 'datetime',
        'expires_at' => 'datetime',
        'target_class' => 'array',
        'target_section' => 'array',
        'target_program' => 'array',
        'target_department' => 'array',
        'target_semester' => 'array',
    ];

   
    public function scopePublished($query)
    {
        return $query
            ->where(fn ($q) => $q->whereNull('publish_at')->orWhere('publish_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public function scopeVisibleTo($query, $schoolId)
    {
        return $query->where(function ($q) use ($schoolId) {
            $q->where('school_id', $schoolId)
              ->orWhereJsonContains('school_ids', (string) $schoolId)
              ->orWhere(function($sq) {
                  $sq->whereNull('school_id')->whereNull('school_ids');
              });
        });
    }

    public function scopeForStudent($query, $student)
    {
        return $query->where(function($q) use ($student) {
            // Institute/School check
            $q->where(function($sq) use ($student) {
                $sq->where('school_id', $student->school_id)
                  ->orWhereJsonContains('school_ids', (string) $student->school_id)
                  ->orWhereJsonContains('school_ids', (int) $student->school_id)
                  ->orWhere(fn($ssq) => $ssq->whereNull('school_id')->whereNull('school_ids'));
            });
            
            // Audience check
            $q->where(function ($sq) {
                $sq->where('target_audience', 'all')
                  ->orWhere('target_audience', 'students');
            });

            // Academic targeting
            if (strtolower($student->institute) === 'school') {
                $q->where(function($sq) use ($student) {
                    $sq->whereNull('target_class')->orWhereJsonContains('target_class', $student->schoolClass?->name);
                })->where(function($sq) use ($student) {
                    $sq->whereNull('target_section')->orWhereJsonContains('target_section', $student->section);
                });
            } else {
                $q->where(function($sq) use ($student) {
                    $sq->whereNull('target_program')->orWhereJsonContains('target_program', $student->program);
                })->where(function($sq) use ($student) {
                    $sq->whereNull('target_department')->orWhereJsonContains('target_department', $student->department);
                })->where(function($sq) use ($student) {
                    $sq->whereNull('target_semester')->orWhereJsonContains('target_semester', $student->semester);
                });
            }
        });
    }

    public function scopeGlobal($query)
    {
        return $query->where(fn($q) => $q->whereNull('school_id')->whereNull('school_ids'));
    }


    public function scopeForAudience($query, string $audience)
    {
        return $query->where(function ($q) use ($audience) {
            $q->where('target_audience', 'all')
              ->orWhere('target_audience', $audience);
        });
    }


    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function isGlobal(): bool
    {
        return is_null($this->school_id);
    }

    public function isPublished(): bool
    {
        $now = now();
        $afterPublish  = is_null($this->publish_at) || $this->publish_at->lte($now);
        $beforeExpiry  = is_null($this->expires_at) || $this->expires_at->gt($now);
        return $afterPublish && $beforeExpiry;
    }
}