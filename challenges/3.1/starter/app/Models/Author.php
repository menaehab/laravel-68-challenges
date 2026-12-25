<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $fillable = [
        'name',
    ];

    // TODO: Define books() hasMany relationship using foreign key 'writer_id'.
}
