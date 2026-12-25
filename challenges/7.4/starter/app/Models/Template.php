<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Template extends Model
{
    protected $fillable = [
        'designer_id',
        'title',
        'price',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price' => MoneyCast::class,
            'is_published' => 'boolean',
        ];
    }

    public function designer(): BelongsTo
    {
        return $this->belongsTo(Designer::class);
    }

    public function scopeVisibleOnStorefront(Builder $query): Builder
    {
        // TODO: Filter published templates whose designer is not soft-deleted.
        return $query;
    }
}
