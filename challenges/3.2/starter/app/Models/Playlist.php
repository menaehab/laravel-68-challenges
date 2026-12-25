<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    protected $fillable = [
        'name',
    ];

    // TODO: Define tracks() belongsToMany relationship with pivot 'position'.
}
