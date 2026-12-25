<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'author_id',
        'title',
        'body',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    // TODO: Register PublishedScope as a global scope on Article.

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
