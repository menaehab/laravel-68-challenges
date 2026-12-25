<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email'];

    // TODO: Define cookingClasses() (BelongsToMany with pivot status, paid_amount).
}
