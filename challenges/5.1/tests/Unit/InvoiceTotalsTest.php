<?php

namespace Tests\Unit;

use App\Services\InvoiceSummaryService;
use Tests\TestCase;

class InvoiceTotalsTest extends TestCase
{
    public function test_cancelled_and_non_paid_invoices_are_excluded(): void
    {
        $service = new InvoiceSummaryService();

        $result = $service->summarize([
            ['id' => 1, 'amount' => 100.00, 'status' => 'paid'],
            ['id' => 2, 'amount' => 500.00, 'status' => 'cancelled'],
            ['id' => 3, 'amount' => 200.00, 'status' => 'paid'],
            ['id' => 4, 'amount' => 300.00, 'status' => 'pending'],
        ]);

        $this->assertSame(300.0, $result['total']);
        $this->assertSame(150.0, $result['average']);
        $this->assertSame(200.0, $result['largest']);
        $this->assertSame(2, $result['count']);
    }

    public function test_empty_list_returns_zeros_not_null(): void
    {
        $service = new InvoiceSummaryService();

        $emptyResult = $service->summarize([]);

        $this->assertSame([
            'total' => 0.0,
            'average' => 0.0,
            'largest' => 0.0,
            'count' => 0,
        ], $emptyResult);

        $onlyCancelled = $service->summarize([
            ['id' => 1, 'amount' => 250.00, 'status' => 'cancelled'],
        ]);

        $this->assertSame([
            'total' => 0.0,
            'average' => 0.0,
            'largest' => 0.0,
            'count' => 0,
        ], $onlyCancelled);
    }

    public function test_decimals_are_rounded_to_two_places(): void
    {
        $service = new InvoiceSummaryService();

        $result = $service->summarize([
            ['id' => 1, 'amount' => 10.333, 'status' => 'paid'],
            ['id' => 2, 'amount' => 20.333, 'status' => 'paid'],
            ['id' => 3, 'amount' => 30.334, 'status' => 'paid'],
        ]);

        $this->assertSame(61.0, $result['total']);
        $this->assertSame(20.33, $result['average']);
        $this->assertSame(30.33, $result['largest']);
        $this->assertSame(3, $result['count']);
    }

    public function test_service_contains_no_loops(): void
    {
        $path = app_path('Services/InvoiceSummaryService.php');
        $source = file_get_contents($path);
        $this->assertNotFalse($source);

        // Strip block and line comments before checking for loop keywords.
        $codeOnly = preg_replace('/\/\*.*?\*\//s', '', $source);
        $codeOnly = preg_replace('/\/\/.*$/m', '', (string) $codeOnly);

        $this->assertDoesNotMatchRegularExpression('/\b(for|foreach|while)\s*\(/i', (string) $codeOnly);
    }
}
