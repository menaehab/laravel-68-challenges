<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportCheckpoint extends Model
{
    protected $fillable = [
        'name',
        'cursor',
    ];
}
