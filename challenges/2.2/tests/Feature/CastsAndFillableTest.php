<?php

namespace Tests\Feature;

use App\Models\Product;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CastsAndFillableTest extends TestCase
{
    use RefreshDatabase;

    public function test_casts_return_expected_types(): void
    {
        $product = Product::create([
            'name' => 'Mechanical Keyboard',
            'released_on' => '2025-05-15',
            'is_active' => 1,
            'price' => 129.9,
            'specs' => ['switches' => 'brown', 'wireless' => true],
        ])->fresh();

        $this->assertInstanceOf(CarbonInterface::class, $product->released_on);
        $this->assertSame('2025-05-15', $product->released_on->toDateString());

        $this->assertIsBool($product->is_active);
        $this->assertTrue($product->is_active);

        $this->assertIsString($product->price);
        $this->assertSame('129.90', $product->price);

        $this->assertIsArray($product->specs);
        $this->assertSame(['switches' => 'brown', 'wireless' => true], $product->specs);
    }

    public function test_mass_assigning_is_featured_does_not_change_it(): void
    {
        $product = Product::create([
            'name' => 'USB-C Hub',
            'released_on' => '2025-06-01',
            'is_active' => true,
            'price' => 45.00,
            'specs' => ['ports' => 7],
            'is_featured' => true,
        ])->fresh();

        $this->assertFalse((bool) $product->is_featured);
    }
}
