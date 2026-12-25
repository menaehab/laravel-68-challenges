<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Dealer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UsedCarMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_per_page_is_capped_at_50(): void
    {
        $dealer = Dealer::create(['name' => 'Mega Motors', 'city' => 'Austin']);

        for ($i = 1; $i <= 60; $i++) {
            Car::create([
                'dealer_id' => $dealer->id,
                'make' => 'Toyota',
                'model' => "Corolla {$i}",
                'year' => 2020,
                'price' => 15000 + $i * 100,
                'mileage' => 20000 + $i * 500,
            ]);
        }

        $response = $this->getJson('/api/cars?per_page=500');

        $response->assertStatus(200)
            ->assertJsonCount(50, 'data')
            ->assertJsonPath('per_page', 50);
    }

    public function test_page_links_keep_the_filters(): void
    {
        $dealer = Dealer::create(['name' => 'City Cars', 'city' => 'Denver']);

        for ($i = 1; $i <= 5; $i++) {
            Car::create([
                'dealer_id' => $dealer->id,
                'make' => 'Honda',
                'model' => "Civic {$i}",
                'year' => 2021,
                'price' => 18000 + $i * 500,
                'mileage' => 15000,
            ]);
        }

        $response = $this->getJson('/api/cars?make=Honda&sort=price&direction=desc&per_page=2');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');

        $nextUrl = (string) $response->json('next_page_url');
        $this->assertNotEmpty($nextUrl);
        $this->assertStringContainsString('make=Honda', $nextUrl);
        $this->assertStringContainsString('sort=price', $nextUrl);
        $this->assertStringContainsString('direction=desc', $nextUrl);
    }

    public function test_disallowed_sort_returns_422(): void
    {
        $this->getJson('/api/cars?sort=dealer_secret')
            ->assertStatus(422);
    }

    public function test_sold_cars_are_excluded_from_search(): void
    {
        $dealer = Dealer::create(['name' => 'Prime Auto', 'city' => 'Seattle']);

        $available = Car::create([
            'dealer_id' => $dealer->id,
            'make' => 'Mazda',
            'model' => 'CX-5',
            'year' => 2022,
            'price' => 26000,
            'mileage' => 12000,
            'sold_at' => null,
        ]);

        Car::create([
            'dealer_id' => $dealer->id,
            'make' => 'Mazda',
            'model' => 'MX-5',
            'year' => 2022,
            'price' => 29000,
            'mileage' => 8000,
            'sold_at' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/cars?make=Mazda');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $available->id);
    }

    public function test_dealer_sales_report_uses_one_query_with_correct_figures(): void
    {
        $d1 = Dealer::create(['name' => 'Alpha Auto', 'city' => 'Miami']);
        $d2 = Dealer::create(['name' => 'Beta Cars', 'city' => 'Tampa']);

        // Sold cars for d1
        Car::create(['dealer_id' => $d1->id, 'make' => 'Ford', 'model' => 'Focus', 'year' => 2019, 'price' => 10000, 'mileage' => 40000, 'sold_at' => '2025-05-05 10:00:00']);
        Car::create(['dealer_id' => $d1->id, 'make' => 'Ford', 'model' => 'Mustang', 'year' => 2021, 'price' => 30000, 'mileage' => 15000, 'sold_at' => '2025-05-10 14:00:00']);
        // Unsold car for d1 (must NOT be counted)
        Car::create(['dealer_id' => $d1->id, 'make' => 'Ford', 'model' => 'Escape', 'year' => 2022, 'price' => 25000, 'mileage' => 10000, 'sold_at' => null]);

        // Sold car for d2
        Car::create(['dealer_id' => $d2->id, 'make' => 'BMW', 'model' => '330i', 'year' => 2020, 'price' => 28000, 'mileage' => 22000, 'sold_at' => '2025-05-12 09:00:00']);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->getJson('/api/reports/dealer-sales');

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $response->assertStatus(200)
            ->assertJsonCount(2);

        $this->assertCount(1, $queries, 'Expected dealer sales report to run in a single SQL query.');

        $byDealer = collect($response->json())->keyBy('dealer_id');

        $this->assertSame('Alpha Auto', $byDealer[$d1->id]['dealer_name']);
        $this->assertEquals(2, $byDealer[$d1->id]['cars_sold']);
        $this->assertEquals(40000.0, (float) $byDealer[$d1->id]['total_revenue']);
        $this->assertEquals(20000.0, (float) $byDealer[$d1->id]['average_price']);

        $this->assertSame('Beta Cars', $byDealer[$d2->id]['dealer_name']);
        $this->assertEquals(1, $byDealer[$d2->id]['cars_sold']);
        $this->assertEquals(28000.0, (float) $byDealer[$d2->id]['total_revenue']);
        $this->assertEquals(28000.0, (float) $byDealer[$d2->id]['average_price']);
    }
}
