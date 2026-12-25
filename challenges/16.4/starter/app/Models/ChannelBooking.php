<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelBooking extends Model
{
    protected $fillable = [
        'event_id',
        'room_id',
        'guest_name',
        'units',
        'check_in',
        'check_out',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
