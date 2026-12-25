<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use App\Models\WholesaleOrder;
use App\Models\WholesaleProduct;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WholesaleSupplierTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Model::preventLazyLoading(false);
        parent::tearDown();
    }

    public function test_customer_never_sees_margin_and_staff_sees_it(): void
    {
        $customerUser = User::factory()->create(['role' => 'customer']);
        $staffUser = User::factory()->create(['role' => 'staff']);

        WholesaleProduct::create([
            'sku' => 'BULK-01',
            'name' => 'Olive Oil Drum',
            'price' => 1500,
            'cost' => 1000,
        ]);

        $this->actingAs($customerUser, 'sanctum')
            ->getJson('/api/wholesale/products')
            ->assertOk()
            ->assertJsonPath('data.0.price', 1500)
            ->assertJsonMissingPath('data.0.margin')
            ->assertJsonMissingPath('data.0.cost');

        $this->actingAs($staffUser, 'sanctum')
            ->getJson('/api/wholesale/products')
            ->assertOk()
            ->assertJsonPath('data.0.price', 1500)
            ->assertJsonPath('data.0.margin', 500);
    }

    public function test_customer_included_only_when_loaded_and_no_lazy_loading(): void
    {
        Model::preventLazyLoading(true);

        $staff = User::factory()->create(['role' => 'staff']);
        $customer = Customer::create(['name' => 'Delta Foods', 'email' => 'buyer@delta.test']);
        $product = WholesaleProduct::create([
            'sku' => 'BULK-02',
            'name' => 'Flour Sack',
            'price' => 400,
            'cost' => 280,
        ]);

        WholesaleOrder::create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 10,
        ]);

        $withoutCustomer = $this->actingAs($staff, 'sanctum')
            ->getJson('/api/wholesale/orders');

        $withoutCustomer->assertOk()
            ->assertJsonPath('data.0.product.margin', 120)
            ->assertJsonMissingPath('data.0.customer');

        $withCustomer = $this->actingAs($staff, 'sanctum')
            ->getJson('/api/wholesale/orders?include=customer');

        $withCustomer->assertOk()
            ->assertJsonPath('data.0.customer.name', 'Delta Foods')
            ->assertJsonPath('data.0.product.sku', 'BULK-02');
    }

    public function test_query_count_is_same_for_1_or_30_orders(): void
    {
        Model::preventLazyLoading(true);

        $staff = User::factory()->create(['role' => 'staff']);
        $customer = Customer::create(['name' => 'Nile Mart', 'email' => 'orders@nile.test']);
        $product = WholesaleProduct::create([
            'sku' => 'BULK-03',
            'name' => 'Sugar Bag',
            'price' => 600,
            'cost' => 450,
        ]);

        WholesaleOrder::create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($staff, 'sanctum')
            ->getJson('/api/wholesale/orders?include=customer')
            ->assertOk();
        $countForOne = count(DB::getQueryLog());

        for ($i = 0; $i < 29; $i++) {
            WholesaleOrder::create([
                'customer_id' => $customer->id,
                'product_id' => $product->id,
                'quantity' => 5 + $i,
            ]);
        }

        DB::flushQueryLog();
        $this->actingAs($staff, 'sanctum')
            ->getJson('/api/wholesale/orders?include=customer')
            ->assertOk()
            ->assertJsonCount(30, 'data');
        $countForThirty = count(DB::getQueryLog());

        $this->assertSame($countForOne, $countForThirty);
    }

    public function test_shared_error_envelope_on_401_and_404(): void
    {
        $this->getJson('/api/wholesale/orders')
            ->assertUnauthorized()
            ->assertJsonStructure(['error' => ['code', 'message', 'details']])
            ->assertJsonPath('error.code', 'UNAUTHENTICATED');

        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff, 'sanctum')
            ->getJson('/api/wholesale/orders/999999')
            ->assertNotFound()
            ->assertJsonStructure(['error' => ['code', 'message', 'details']])
            ->assertJsonPath('error.code', 'NOT_FOUND');
    }
}
