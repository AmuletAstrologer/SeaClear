<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'title',
        'location',
        'country',
        'country_code',
        'year',
        'status',
        'description',
        'result',
        'latitude',
        'longitude',
    ];
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
