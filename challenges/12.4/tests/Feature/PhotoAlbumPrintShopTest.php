<?php

namespace Tests\Feature;

use App\Jobs\SendToPrinterJob;
use App\Models\PrintOrder;
use App\Notifications\PrintOrderFailedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class PhotoAlbumPrintShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_202_without_calling_printer_in_the_request(): void
    {
        Queue::fake();
        Http::fake();

        $response = $this->postJson('/api/print-orders', [
            'album_name' => 'Summer Trip 2026',
            'copies' => 3,
            'customer_email' => 'photographer@example.com',
        ]);

        $response->assertStatus(202)
            ->assertJsonStructure(['id', 'status'])
            ->assertJson(['status' => 'received']);

        $orderId = $response->json('id');

        Http::assertNothingSent();

        Queue::assertPushed(
            SendToPrinterJob::class,
            fn (SendToPrinterJob $job) => $job->printOrderId === $orderId
        );
    }

    public function test_states_occur_in_order(): void
    {
        Http::fake([
            'https://printer.example.test/api/print' => Http::response(['job_id' => 'prt-1'], 200),
        ]);

        $response = $this->postJson('/api/print-orders', [
            'album_name' => 'Wedding Album',
            'copies' => 1,
            'customer_email' => 'couple@example.com',
        ])->assertStatus(202);

        $order = PrintOrder::findOrFail($response->json('id'));

        $this->assertSame('printed', $order->status);
        $this->assertSame(['received', 'sending', 'printed'], $order->status_history);
        $this->assertNotNull($order->printed_at);
    }

    public function test_running_the_job_twice_does_not_print_twice(): void
    {
        Http::fake([
            'https://printer.example.test/api/print' => Http::response(['job_id' => 'prt-2'], 200),
        ]);

        $order = PrintOrder::factory()->create();

        $firstRun = (new SendToPrinterJob($order->id))->withFakeQueueInteractions();
        $firstRun->handle();

        $secondRun = (new SendToPrinterJob($order->id))->withFakeQueueInteractions();
        $secondRun->handle();

        Http::assertSentCount(1);
        $this->assertSame('printed', $order->fresh()->status);
    }

    public function test_permanent_failure_gives_failed_status_and_sends_notification(): void
    {
        Notification::fake();
        Http::fake([
            'https://printer.example.test/api/print' => Http::response(['error' => 'Invalid paper size'], 422),
        ]);

        $order = PrintOrder::factory()->create([
            'customer_email' => 'studio@example.com',
        ]);

        $job = (new SendToPrinterJob($order->id))->withFakeQueueInteractions();
        $job->handle();

        $job->assertFailed();
        $job->assertNotReleased();

        $job->failed(new RuntimeException('Invalid paper size'));

        $this->assertSame('failed', $order->fresh()->status);

        Notification::assertSentOnDemandTimes(PrintOrderFailedNotification::class, 1);
        Notification::assertSentOnDemand(
            PrintOrderFailedNotification::class,
            fn (PrintOrderFailedNotification $notification, array $channels, object $notifiable) => $notification->printOrderId === $order->id
                && ($notifiable->routes['mail'] ?? null) === 'studio@example.com'
        );
    }
}
