<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingSpot extends Model
{
    protected $fillable = [
        'employee_id',
        'code',
    ];

    // TODO: Define employee() (BelongsTo).
}
