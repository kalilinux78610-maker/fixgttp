<?php

namespace App\Models;
use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class McqAttempt extends Model
{
    use SoftDeletes;

    use  Auditable;
    protected $fillable = [
        'user_id',
        'module_id',
        'submodule_id',
        'score',
        'total_points',
        'percentage',
        'passed',
        'attempt_number',
        'started_at',
        'completed_at',
    ];

    protected $casts = [];


    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function submodule()
    {
        return $this->belongsTo(Submodule::class);
    }

    public function answers()
    {
        return $this->hasMany(McqAnswer::class, 'attempt_id');
    }
}
