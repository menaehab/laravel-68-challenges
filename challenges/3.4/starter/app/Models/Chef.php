<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chef extends Model
{
    protected $fillable = ['campus_id', 'name'];

    // TODO: Define campus() (BelongsTo), profile() (HasOne), and cookingClasses() (HasMany).
}
