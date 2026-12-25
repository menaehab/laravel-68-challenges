<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
    ];

    // TODO: Define employees() (HasMany) and parkingSpots() (HasManyThrough).
}
