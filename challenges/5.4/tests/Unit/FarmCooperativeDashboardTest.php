<?php

namespace Tests\Unit;

use App\Services\CooperativeDashboardService;
use Tests\TestCase;

class FarmCooperativeDashboardTest extends TestCase
{
    public function test_net_value_and_region_by_month_with_empty_months(): void
    {
        $service = new CooperativeDashboardService();

        $deliveries = [
            ['farmer' => 'Hassan', 'region' => 'Upper', 'month' => '2026-01', 'gross_value' => 1000.00, 'deduction' => 125.50],
            ['farmer' => 'Nadia', 'region' => 'Delta', 'month' => '2026-01', 'gross_value' => 800.25, 'deduction' => 50.25],
            ['farmer' => 'Karim', 'region' => 'Delta', 'month' => '2026-03', 'gross_value' => 450.00, 'deduction' => 30.00],
        ];

        $result = $service->build($deliveries, [], ['2026-03', '2026-01', '2026-02']);

        $this->assertSame([
            'gross_total' => 2250.25,
            'deduction_total' => 205.75,
            'net_total' => 2044.5,
            'delivery_count' => 3,
        ], $result['summary']);

        $this->assertSame(['Delta', 'Upper'], array_keys($result['region_by_month']));
        $this->assertSame([
            '2026-01' => 750.0,
            '2026-02' => 0.0,
            '2026-03' => 420.0,
        ], $result['region_by_month']['Delta']);

        $this->assertSame([
            '2026-01' => 874.5,
            '2026-02' => 0.0,
            '2026-03' => 0.0,
        ], $result['region_by_month']['Upper']);
    }

    public function test_restock_plan_lists_only_items_below_minimum(): void
    {
        $service = new CooperativeDashboardService();

        $inventory = [
            ['sku' => 'S-01', 'name' => 'Wheat Seed', 'stock' => 4, 'min_stock' => 10],
            ['sku' => 'S-02', 'name' => 'Fertilizer', 'stock' => 15, 'min_stock' => 15],
            ['sku' => 'S-03', 'name' => 'Irrigation Pipe', 'stock' => 25, 'min_stock' => 10],
            ['sku' => 'S-04', 'name' => 'Corn Seed', 'stock' => 0, 'min_stock' => 8],
        ];

        $result = $service->build([], $inventory, ['2026-01']);

        $this->assertTrue(array_is_list($result['restock_plan']));
        $this->assertSame([
            ['sku' => 'S-01', 'name' => 'Wheat Seed', 'stock' => 4, 'min_stock' => 10, 'deficit' => 6],
            ['sku' => 'S-04', 'name' => 'Corn Seed', 'stock' => 0, 'min_stock' => 8, 'deficit' => 8],
        ], $result['restock_plan']);
    }

    public function test_empty_input_causes_no_error(): void
    {
        $service = new CooperativeDashboardService();

        $result = $service->build([], [], []);

        $this->assertSame([
            'summary' => [
                'gross_total' => 0.0,
                'deduction_total' => 0.0,
                'net_total' => 0.0,
                'delivery_count' => 0,
            ],
            'region_by_month' => [],
            'restock_plan' => [],
        ], $result);
    }

    public function test_service_contains_no_loops(): void
    {
        $path = app_path('Services/CooperativeDashboardService.php');
        $source = file_get_contents($path);
        $this->assertNotFalse($source);

        $codeOnly = preg_replace('/\/\*.*?\*\//s', '', $source);
        $codeOnly = preg_replace('/\/\/.*$/m', '', (string) $codeOnly);

        $this->assertDoesNotMatchRegularExpression('/\b(for|foreach|while)\s*\(/i', (string) $codeOnly);
    }
}
