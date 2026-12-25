<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'title',
        'city',
        'price',
        'bedrooms',
        'has_garden',
    ];

    protected function casts(): array
    {
        return [
            'has_garden' => 'boolean',
        ];
    }
}
