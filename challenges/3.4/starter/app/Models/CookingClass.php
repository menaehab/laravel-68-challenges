<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CookingClass extends Model
{
    protected $fillable = ['chef_id', 'title', 'scheduled_at'];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    // TODO: Define chef() (BelongsTo) and students() (BelongsToMany with pivot status, paid_amount).
}
