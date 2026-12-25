<?php

namespace Tests\Feature;

use App\Events\OrderPlaced;
use App\Listeners\DecrementProductStock;
use App\Listeners\SendOrderConfirmationEmail;
use App\Models\Product;
use App\Providers\AppServiceProvider;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\CallQueuedListener;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use ReflectionClass;
use Tests\TestCase;

class DomainEventListenersTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_changes_immediately_within_the_request_while_email_is_queued(): void
    {
        Queue::fake();

        $product = Product::factory()->create(['stock' => 20]);

        $this->postJson('/api/orders', [
            'product_id' => $product->id,
            'quantity' => 3,
            'customer_email' => 'buyer@example.com',
        ])->assertCreated();

        $this->assertSame(17, $product->fresh()->stock);

        Queue::assertPushed(
            CallQueuedListener::class,
            fn (CallQueuedListener $job) => $job->class === SendOrderConfirmationEmail::class
        );
    }

    public function test_email_listener_implements_should_queue_and_stock_listener_is_sync(): void
    {
        $this->assertTrue(is_subclass_of(SendOrderConfirmationEmail::class, ShouldQueue::class));
        $this->assertFalse(is_subclass_of(DecrementProductStock::class, ShouldQueue::class));
    }

    public function test_both_listeners_are_discovered_without_manual_registration(): void
    {
        Event::fake();

        Event::assertListening(OrderPlaced::class, DecrementProductStock::class);
        Event::assertListening(OrderPlaced::class, SendOrderConfirmationEmail::class);

        $providerFile = (new ReflectionClass(AppServiceProvider::class))->getFileName();
        $providerSource = (string) file_get_contents((string) $providerFile);

        $this->assertStringNotContainsString(
            'Event::listen',
            $providerSource,
            'Listeners should rely on automatic event discovery rather than manual Event::listen calls.'
        );
    }

    public function test_event_fires_once(): void
    {
        Event::fake([OrderPlaced::class]);

        $product = Product::factory()->create(['stock' => 10]);

        $this->postJson('/api/orders', [
            'product_id' => $product->id,
            'quantity' => 2,
            'customer_email' => 'buyer@example.com',
        ])->assertCreated();

        Event::assertDispatchedTimes(OrderPlaced::class, 1);
    }
}
