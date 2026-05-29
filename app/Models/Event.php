<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'image',
        'year',
    ];

    protected $casts = [
        'image' => 'array',
        'year'  => 'integer',
    ];
}
