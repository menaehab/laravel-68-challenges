<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SharedFormRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_updating_with_same_sku_succeeds(): void
    {
        $owner = User::factory()->create();
        $product = Product::create([
            'owner_id' => $owner->id,
            'name' => 'Old Name',
            'sku' => 'SKU-100',
            'price' => 500,
        ]);

        $response = $this->actingAs($owner, 'sanctum')
            ->putJson("/api/products/{$product->id}", [
                'name' => 'Updated Name',
                'sku' => 'SKU-100',
                'price' => 750,
            ]);

        $response->assertOk()
            ->assertJsonPath('name', 'Updated Name')
            ->assertJsonPath('sku', 'SKU-100');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Name',
            'price' => 750,
        ]);
    }

    public function test_another_products_sku_gives_422(): void
    {
        $owner = User::factory()->create();
        Product::create([
            'owner_id' => $owner->id,
            'name' => 'First',
            'sku' => 'SKU-TAKEN',
            'price' => 100,
        ]);
        $second = Product::create([
            'owner_id' => $owner->id,
            'name' => 'Second',
            'sku' => 'SKU-SECOND',
            'price' => 200,
        ]);

        $response = $this->actingAs($owner, 'sanctum')
            ->putJson("/api/products/{$second->id}", [
                'name' => 'Second Updated',
                'sku' => 'SKU-TAKEN',
                'price' => 250,
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['sku']);
    }

    public function test_non_owner_gets_403(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $product = Product::create([
            'owner_id' => $owner->id,
            'name' => 'Owner Item',
            'sku' => 'SKU-OWN',
            'price' => 300,
        ]);

        $response = $this->actingAs($stranger, 'sanctum')
            ->putJson("/api/products/{$product->id}", [
                'name' => 'Hijacked',
                'sku' => 'SKU-OWN',
                'price' => 1,
            ]);

        $response->assertForbidden();
    }

    public function test_extra_fields_such_as_owner_id_are_not_saved(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $createResponse = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/products', [
                'name' => 'Clean Item',
                'sku' => 'SKU-CLEAN',
                'price' => 400,
                'owner_id' => $other->id,
            ]);

        $createResponse->assertCreated();
        $product = Product::where('sku', 'SKU-CLEAN')->firstOrFail();
        $this->assertSame($owner->id, $product->owner_id);

        $updateResponse = $this->actingAs($owner, 'sanctum')
            ->putJson("/api/products/{$product->id}", [
                'name' => 'Clean Item 2',
                'sku' => 'SKU-CLEAN',
                'price' => 450,
                'owner_id' => $other->id,
            ]);

        $updateResponse->assertOk();
        $this->assertSame($owner->id, $product->fresh()->owner_id);
    }
}
