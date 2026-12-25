<?php

namespace App\Models;

use Database\Factories\TripFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['station_code', 'line', 'destination', 'departs_at'])]
class Trip extends Model
{
    /** @use HasFactory<TripFactory> */
    use HasFactory;
}
