<?php

namespace App\Models;
use App\Traits\Auditable;

use App\Models\Concerns\DispatchesAsyncImageUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\ScopesToAcademicYear;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory, SoftDeletes, ScopesToAcademicYear;

    use DispatchesAsyncImageUploads,Auditable;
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
