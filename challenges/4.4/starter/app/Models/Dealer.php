<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dealer extends Model
{
    protected $fillable = [
        'name',
        'city',
    ];

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
