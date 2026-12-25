<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WholesaleProduct extends Model
{
    protected $fillable = ['sku', 'name', 'price', 'cost'];

    public function orders(): HasMany
    {
        return $this->hasMany(WholesaleOrder::class, 'product_id');
    }
}
