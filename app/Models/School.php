<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasOne;
class School extends Model
{
    use HasFactory, SoftDeletes;

    protected static function booted()
    {
        static::updated(function (School $school) {
            if ($school->wasChanged('institute') && $school->national_coordinator_id || $school->wasChanged('institute') && $school->principal_id) {
                $coordinator = $school->nationalCoordinator;
                if ($coordinator) {
                    $coordinator->update(['institute' => $school->institute]);
                }
            }
        });
    }

    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'email',
        'logo',
        'is_active',
        'institute',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'institute' => 'string',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function notices(): HasMany
    {
        return $this->hasMany(Notice::class);
    }

    public function syllabi(): HasMany
    {
        return $this->hasMany(Syllabus::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
   public function principal(): HasOne
    {
        return $this->hasOne(User::class)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Principal');
            });
    }

    public function nationalCoordinator(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'national_coordinator_id');
    }
}