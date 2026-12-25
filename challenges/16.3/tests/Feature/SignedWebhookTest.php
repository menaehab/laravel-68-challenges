<?php

namespace Tests\Feature;

use App\Jobs\ProcessWebhookEvent;
use App\Models\WebhookEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SignedWebhookTest extends TestCase
{
    use RefreshDatabase;

    private string $secret = 'whsec_test_secret';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('webhooks.secret', $this->secret);
        config()->set('webhooks.tolerance_seconds', 300);
    }

    private function sign(string $rawBody, int $timestamp): string
    {
        return hash_hmac('sha256', $timestamp.'.'.$rawBody, $this->secret);
    }

    public function test_valid_signature_gives_202_and_dispatches_job(): void
    {
        Queue::fake();

        $rawBody = json_encode(['event_id' => 'evt_100', 'type' => 'invoice.paid', 'amount' => 4500]);
        $timestamp = now()->timestamp;
        $signature = $this->sign($rawBody, $timestamp);

        $this->call(
            'POST',
            '/api/webhooks/partner',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_TIMESTAMP' => (string) $timestamp,
                'HTTP_X_SIGNATURE' => $signature,
            ],
            $rawBody
        )->assertStatus(202);

        $this->assertDatabaseHas('webhook_events', ['event_id' => 'evt_100', 'type' => 'invoice.paid']);
        Queue::assertPushed(ProcessWebhookEvent::class, 1);
    }

    public function test_bad_signature_or_altered_body_gives_401(): void
    {
        Queue::fake();

        $rawBody = json_encode(['event_id' => 'evt_101', 'type' => 'invoice.paid']);
        $timestamp = now()->timestamp;
        $validSig = $this->sign($rawBody, $timestamp);

        // Wrong signature
        $this->call('POST', '/api/webhooks/partner', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_TIMESTAMP' => (string) $timestamp,
            'HTTP_X_SIGNATURE' => 'deadbeef',
        ], $rawBody)->assertStatus(401);

        // Altered body with original signature
        $alteredBody = json_encode(['event_id' => 'evt_101', 'type' => 'invoice.refunded']);
        $this->call('POST', '/api/webhooks/partner', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_TIMESTAMP' => (string) $timestamp,
            'HTTP_X_SIGNATURE' => $validSig,
        ], $alteredBody)->assertStatus(401);

        $this->assertSame(0, WebhookEvent::count());
        Queue::assertNothingPushed();
    }

    public function test_old_timestamp_gives_401(): void
    {
        Queue::fake();

        $rawBody = json_encode(['event_id' => 'evt_old', 'type' => 'invoice.paid']);
        $oldTimestamp = now()->subMinutes(10)->timestamp;
        $signature = $this->sign($rawBody, $oldTimestamp);

        $this->call('POST', '/api/webhooks/partner', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_TIMESTAMP' => (string) $oldTimestamp,
            'HTTP_X_SIGNATURE' => $signature,
        ], $rawBody)->assertStatus(401);

        $this->assertSame(0, WebhookEvent::count());
        Queue::assertNothingPushed();
    }

    public function test_repeated_event_id_gives_200_without_another_job(): void
    {
        Queue::fake();

        $rawBody = json_encode(['event_id' => 'evt_dup', 'type' => 'invoice.paid']);
        $timestamp = now()->timestamp;
        $signature = $this->sign($rawBody, $timestamp);

        $headers = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_TIMESTAMP' => (string) $timestamp,
            'HTTP_X_SIGNATURE' => $signature,
        ];

        $this->call('POST', '/api/webhooks/partner', [], [], [], $headers, $rawBody)->assertStatus(202);
        $this->call('POST', '/api/webhooks/partner', [], [], [], $headers, $rawBody)->assertStatus(200);

        $this->assertSame(1, WebhookEvent::where('event_id', 'evt_dup')->count());
        Queue::assertPushed(ProcessWebhookEvent::class, 1);
    }
}
