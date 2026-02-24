<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'school_id',
        'title',
        'description',
        'date',
        'location',
        'cover_image',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function media()
    {
        return $this->hasMany(EventMedia::class);
    }
}
