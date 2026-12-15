<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'location',
        'year',
        'status',
        'description',
        'result',
        'latitude',
        'longitude',
    ];
}
