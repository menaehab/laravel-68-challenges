<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'city',
        'price',
        'is_free',
        'starts_at',
    ];

    protected function casts(): array
    {
        return [
            'is_free' => 'boolean',
            'starts_at' => 'datetime',
        ];
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        // TODO: Filter starts_at >= now().
        return $query;
    }

    public function scopeInCity(Builder $query, string $city): Builder
    {
        // TODO: Filter city = $city.
        return $query;
    }

    public function scopeCheaperThan(Builder $query, int $price): Builder
    {
        // TODO: Filter (price < $price OR is_free = true) safely grouped.
        return $query;
    }
}
