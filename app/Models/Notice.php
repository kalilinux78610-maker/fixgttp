<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id',
        'created_by',
        'title',
        'body',
        'type',
        'target_audience',
        'target_class',
        'send_push',
        'publish_at',
        'expires_at',
    ];

    protected $casts = [
        'send_push'  => 'boolean',
        'publish_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

   
    public function scopePublished($query)
    {
        return $query
            ->where(fn ($q) => $q->whereNull('publish_at')->orWhere('publish_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public function scopeVisibleTo($query, int $schoolId)
    {
        return $query->where(fn ($q) =>
            $q->where('school_id', $schoolId)->orWhereNull('school_id')
        );
    }

    public function scopeGlobal($query)
    {
        return $query->whereNull('school_id');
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