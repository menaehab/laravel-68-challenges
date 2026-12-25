<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Show extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'host_name',
    ];

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class);
    }

    public function downloads(): HasManyThrough
    {
        return $this->hasManyThrough(Download::class, Episode::class);
    }
}
