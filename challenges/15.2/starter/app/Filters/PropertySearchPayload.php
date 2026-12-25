<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class PropertySearchPayload
{
    public function __construct(
        public Builder $query,
        public array $filters,
    ) {}
}
