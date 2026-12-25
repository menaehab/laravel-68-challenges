<?php

namespace App\Listeners;

use App\Events\PrintOrderReceived;

class DispatchPrintJob
{
    public function handle(PrintOrderReceived $event): void
    {
        // TODO: Dispatch SendToPrinterJob for $event->printOrder->id.
    }
}
