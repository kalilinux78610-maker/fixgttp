<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventMedia extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'event_id',
        'file_path',
        'type',
    ];

    protected $casts = [];


    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
