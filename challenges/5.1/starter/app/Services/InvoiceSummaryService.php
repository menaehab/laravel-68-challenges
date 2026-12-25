<?php

namespace App\Services;

use Illuminate\Support\Collection;

class InvoiceSummaryService
{
    /**
     * Compute total, average, largest, and count for paid invoices without loops.
     *
     * @param  array<int, array{id: int, amount: int|float, status: string}>  $invoices
     * @return array{total: float, average: float, largest: float, count: int}
     */
    public function summarize(array $invoices): array
    {
        // TODO: Use collect($invoices) with filter/map/sum/avg/max (no loops).
        return [
            'total' => 0.0,
            'average' => 0.0,
            'largest' => 0.0,
            'count' => 0,
        ];
    }
}
