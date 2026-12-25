<?php

namespace Tests\Feature;

use App\Filters\PropertySearchPayload;
use App\Models\Property;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchPipelineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Property::create(['title' => 'Berlin Loft', 'city' => 'Berlin', 'price' => 300000, 'bedrooms' => 2, 'has_garden' => false]);
        Property::create(['title' => 'Berlin Villa', 'city' => 'Berlin', 'price' => 750000, 'bedrooms' => 4, 'has_garden' => true]);
        Property::create(['title' => 'Paris Flat', 'city' => 'Paris', 'price' => 500000, 'bedrooms' => 3, 'has_garden' => false]);
        Property::create(['title' => 'Lisbon House', 'city' => 'Lisbon', 'price' => 250000, 'bedrooms' => 3, 'has_garden' => true]);
    }

    public function test_each_stage_works_alone(): void
    {
        $byCity = $this->getJson('/api/properties?city=Berlin')->assertOk();
        $this->assertCount(2, $byCity->json('data'));

        $byMinPrice = $this->getJson('/api/properties?min_price=500000')->assertOk();
        $this->assertCount(2, $byMinPrice->json('data'));

        $byMaxPrice = $this->getJson('/api/properties?max_price=300000')->assertOk();
        $this->assertCount(2, $byMaxPrice->json('data'));

        $byBedrooms = $this->getJson('/api/properties?bedrooms=3')->assertOk();
        $this->assertCount(3, $byBedrooms->json('data'));
    }

    public function test_stage_without_value_passes_through(): void
    {
        $all = $this->getJson('/api/properties?city=&min_price=&max_price=&bedrooms=')->assertOk();
        $this->assertCount(4, $all->json('data'));
    }

    public function test_stage_added_only_in_config_works(): void
    {
        $gardenFilter = new class
        {
            public function handle(PropertySearchPayload $payload, Closure $next): PropertySearchPayload
            {
                if (isset($payload->filters['has_garden']) && $payload->filters['has_garden'] !== '') {
                    $payload->query->where('has_garden', filter_var($payload->filters['has_garden'], FILTER_VALIDATE_BOOLEAN));
                }

                return $next($payload);
            }
        };

        $filterClass = $gardenFilter::class;
        config()->set('property_filters.has_garden', $filterClass);

        $response = $this->getJson('/api/properties?has_garden=true')->assertOk();
        $titles = array_column($response->json('data'), 'title');

        sort($titles);
        $this->assertSame(['Berlin Villa', 'Lisbon House'], $titles);
    }

    public function test_unregistered_key_is_ignored(): void
    {
        $response = $this->getJson('/api/properties?city=Paris&unknown_key=drop_table&foo=bar')->assertOk();

        $this->assertCount(1, $response->json('data'));
        $this->assertSame('Paris Flat', $response->json('data.0.title'));
    }
}
