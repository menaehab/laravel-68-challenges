<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'partner_id',
        'name',
        'total_units',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(ChannelBooking::class);
    }
}
