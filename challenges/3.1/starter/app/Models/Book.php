<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'writer_id',
        'title',
    ];

    // TODO: Define author() belongsTo relationship using foreign key 'writer_id'.
}
