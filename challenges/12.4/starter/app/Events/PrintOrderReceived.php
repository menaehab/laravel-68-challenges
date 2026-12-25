<?php

namespace App\Events;

use App\Models\PrintOrder;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PrintOrderReceived
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly PrintOrder $printOrder,
    ) {}
}
