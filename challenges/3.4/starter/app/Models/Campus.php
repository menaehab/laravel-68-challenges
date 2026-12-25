<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $fillable = ['name', 'city'];

    // TODO: Define chefs() (HasMany) and cookingClasses() (HasManyThrough).
}
