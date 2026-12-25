<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Designer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
    ];

    public function templates(): HasMany
    {
        return $this->hasMany(Template::class);
    }
}
