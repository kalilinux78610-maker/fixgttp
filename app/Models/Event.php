<?php

namespace App\Models;

use App\Models\Concerns\DispatchesAsyncImageUploads;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use DispatchesAsyncImageUploads;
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
