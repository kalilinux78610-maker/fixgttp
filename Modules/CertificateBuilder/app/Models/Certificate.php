<?php

namespace Modules\CertificateBuilder\App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use App\Models\School;
use App\Models\User;
use App\Models\Project;
use App\Models\Course;

class Certificate extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'student_id',
        'school_id',
        'background',
        'title',
        'sub_title',
        'description',
        'signature',
        'signature_2',
        'course_ids',
        'course_name',
        'type',
        'academic_year',
        'certificate_number',
        'issued_at',
        'approved_by',
    ];

    protected $casts = [
        'issued_at'  => 'datetime',
        'course_ids' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (Certificate $cert) {
            if (empty($cert->certificate_number)) {
                $cert->certificate_number = 'CERT-' . strtoupper(substr(uniqid(), -8)) . '-' . date('Y');
            }
            if (empty($cert->issued_at)) {
                $cert->issued_at = now();
            }
        });
    }


    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get Course models for the stored course_ids array.
     */
    public function getCoursesList(): \Illuminate\Database\Eloquent\Collection
    {
        if (empty($this->course_ids)) {
            return Course::whereRaw('0=1')->get();
        }
        return Course::whereIn('id', $this->course_ids)->get();
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }


    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? Storage::url($this->file_path) : null;
    }

    public function hasFile(): bool
    {
        return filled($this->file_path);
    }
    

    // protected static function booted(): void
    // {
    //     static::creating(function (Certificate $cert) {
    //         if (empty($cert->certificate_number)) {
    //             $cert->certificate_number = 'CERT-' . strtoupper(uniqid());
    //         }
    //     });
    // }
}
