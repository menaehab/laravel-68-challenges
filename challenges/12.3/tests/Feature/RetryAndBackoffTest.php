<?php

namespace Tests\Feature;

use App\Jobs\SyncPartnerOrderJob;
use App\Notifications\PartnerSyncFailedNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Tests\TestCase;

class RetryAndBackoffTest extends TestCase
{
    public function test_503_releases_with_the_correct_backoff_delay(): void
    {
        Http::fake([
            'https://partner.example.test/api/orders' => Http::response(['error' => 'Service Unavailable'], 503),
        ]);

        $job = (new SyncPartnerOrderJob(101))->withFakeQueueInteractions();

        $this->assertSame([10, 30, 60], $job->backoff());

        $job->handle();

        $job->assertReleased(delay: 10);
        $job->assertNotFailed();
    }

    public function test_422_fails_immediately_on_first_attempt(): void
    {
        Http::fake([
            'https://partner.example.test/api/orders' => Http::response(['error' => 'Unprocessable'], 422),
        ]);

        $job = (new SyncPartnerOrderJob(102))->withFakeQueueInteractions();
        $job->handle();

        $job->assertFailed();
        $job->assertNotReleased();
    }

    public function test_no_retry_after_retry_until_window(): void
    {
        Http::fake([
            'https://partner.example.test/api/orders' => Http::response(['error' => 'Service Unavailable'], 503),
        ]);

        $job = (new SyncPartnerOrderJob(103))->withFakeQueueInteractions();
        $retryUntil = $job->retryUntil();

        $this->travelTo($retryUntil->copy()->addSecond());

        $job->handle();

        $job->assertFailed();
        $job->assertNotReleased();
    }

    public function test_final_failure_sends_exactly_one_notification(): void
    {
        Notification::fake();

        $job = new SyncPartnerOrderJob(104, 'alerts@example.com');
        $job->failed(new RuntimeException('Partner permanently rejected order'));

        Notification::assertSentOnDemandTimes(PartnerSyncFailedNotification::class, 1);
        Notification::assertSentOnDemand(
            PartnerSyncFailedNotification::class,
            fn (PartnerSyncFailedNotification $notification, array $channels, object $notifiable) => $notification->orderId === 104
                && ($notifiable->routes['mail'] ?? null) === 'alerts@example.com'
        );
    }
}
