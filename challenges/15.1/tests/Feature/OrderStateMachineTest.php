<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStateMachineTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrderWithItem(User $user): Order
    {
        $order = Order::create(['user_id' => $user->id]);
        OrderItem::create([
            'order_id' => $order->id,
            'sku' => 'SKU-001',
            'quantity' => 2,
            'unit_price' => 1500,
        ]);

        return $order;
    }

    public function test_allowed_transition_succeeds_and_records_history(): void
    {
        $user = User::factory()->create();
        $order = $this->makeOrderWithItem($user);

        $order->transitionTo(OrderStatus::Paid, $user, 'Card captured');
        $order->transitionTo(OrderStatus::Shipped, $user, 'Carrier picked up');

        $this->assertSame(OrderStatus::Shipped, $order->fresh()->status);

        $histories = $order->statusHistories()->orderBy('id')->get();
        $this->assertCount(2, $histories);
        $this->assertSame('draft', $histories[0]->from_status);
        $this->assertSame('paid', $histories[0]->to_status);
        $this->assertSame($user->id, $histories[0]->user_id);
        $this->assertSame('paid', $histories[1]->from_status);
        $this->assertSame('shipped', $histories[1]->to_status);
    }

    public function test_forbidden_transition_throws(): void
    {
        $user = User::factory()->create();
        $order = $this->makeOrderWithItem($user);

        $this->expectException(InvalidOrderTransitionException::class);

        try {
            $order->transitionTo(OrderStatus::Shipped, $user);
        } finally {
            $this->assertSame(OrderStatus::Draft, $order->fresh()->status);
            $this->assertSame(0, $order->statusHistories()->count());
        }
    }

    public function test_guard_blocks_paid_without_items(): void
    {
        $user = User::factory()->create();
        $order = Order::create(['user_id' => $user->id]);

        $this->expectException(InvalidOrderTransitionException::class);

        try {
            $order->transitionTo(OrderStatus::Paid, $user);
        } finally {
            $this->assertSame(OrderStatus::Draft, $order->fresh()->status);
            $this->assertSame(0, $order->statusHistories()->count());
        }
    }

    public function test_direct_status_writes_are_rejected(): void
    {
        $user = User::factory()->create();
        $order = $this->makeOrderWithItem($user);

        $threw = false;
        try {
            $order->status = OrderStatus::Paid;
            $order->save();
        } catch (InvalidOrderTransitionException) {
            $threw = true;
        }

        $this->assertTrue($threw, 'Direct status mutation via save() must be rejected.');
        $this->assertSame(OrderStatus::Draft, $order->fresh()->status);

        $threwUpdate = false;
        try {
            $order->update(['status' => OrderStatus::Cancelled]);
        } catch (InvalidOrderTransitionException) {
            $threwUpdate = true;
        }

        $this->assertTrue($threwUpdate, 'Direct status mutation via update() must be rejected.');
        $this->assertSame(OrderStatus::Draft, $order->fresh()->status);
    }
}
