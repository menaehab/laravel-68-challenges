<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChefProfile extends Model
{
    protected $fillable = ['chef_id', 'bio', 'specialty'];

    // TODO: Define chef() (BelongsTo).
}
