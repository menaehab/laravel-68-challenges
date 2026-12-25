<?php

namespace Tests\Feature;

use App\Models\IdempotencyKey;
use App\Models\Payment;
use App\Models\User;
use App\Services\PaymentGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class IdempotentPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_same_key_twice_charges_once_and_returns_same_response(): void
    {
        $user = User::factory()->create();
        $charges = 0;

        $this->app->instance(PaymentGateway::class, new class($charges) extends PaymentGateway
        {
            public function __construct(private int &$charges) {}

            public function charge(int $userId, int $amount, string $currency): string
            {
                $this->charges++;

                return 'txn_fixed_001';
            }
        });

        $payload = ['user_id' => $user->id, 'amount' => 2500, 'currency' => 'USD'];
        $headers = ['Idempotency-Key' => 'pay-key-1'];

        $first = $this->postJson('/api/payments', $payload, $headers)->assertCreated();
        $second = $this->postJson('/api/payments', $payload, $headers)->assertCreated();

        $this->assertSame(1, $charges);
        $this->assertSame(1, Payment::count());
        $this->assertSame($first->json(), $second->json());
    }

    public function test_failed_attempt_can_be_retried(): void
    {
        $user = User::factory()->create();
        $attempt = 0;

        $this->app->instance(PaymentGateway::class, new class($attempt) extends PaymentGateway
        {
            public function __construct(private int &$attempt) {}

            public function charge(int $userId, int $amount, string $currency): string
            {
                $this->attempt++;
                if ($this->attempt === 1) {
                    throw new RuntimeException('Gateway timeout');
                }

                return 'txn_retry_ok';
            }
        });

        $payload = ['user_id' => $user->id, 'amount' => 1500, 'currency' => 'EUR'];
        $headers = ['Idempotency-Key' => 'pay-retry-1'];

        $failed = $this->postJson('/api/payments', $payload, $headers);
        $this->assertGreaterThanOrEqual(500, $failed->status());
        $this->assertSame(0, Payment::count());

        $retried = $this->postJson('/api/payments', $payload, $headers);
        $retried->assertCreated()
            ->assertJsonPath('payment.transaction_ref', 'txn_retry_ok');

        $this->assertSame(2, $attempt);
        $this->assertSame(1, Payment::count());
    }

    public function test_same_key_with_different_data_gives_422(): void
    {
        $user = User::factory()->create();
        $headers = ['Idempotency-Key' => 'pay-mismatch-1'];

        $this->postJson('/api/payments', [
            'user_id' => $user->id,
            'amount' => 1000,
            'currency' => 'USD',
        ], $headers)->assertCreated();

        $this->postJson('/api/payments', [
            'user_id' => $user->id,
            'amount' => 9999,
            'currency' => 'USD',
        ], $headers)->assertStatus(422);

        $this->assertSame(1, Payment::count());
    }

    public function test_two_parallel_requests_charge_once(): void
    {
        $user = User::factory()->create();
        $charges = 0;
        $payload = ['user_id' => $user->id, 'amount' => 3000, 'currency' => 'USD'];
        $headers = ['Idempotency-Key' => 'pay-concurrent-1'];

        // Simulate an in-flight request already holding the idempotency key in processing state.
        $this->app->instance(PaymentGateway::class, new class($charges) extends PaymentGateway
        {
            public function __construct(private int &$charges) {}

            public function charge(int $userId, int $amount, string $currency): string
            {
                $this->charges++;

                return 'txn_concurrent_1';
            }
        });

        // Pre-insert a processing key as if request A is currently mid-flight.
        $hash = hash('sha256', json_encode([
            'user_id' => $user->id,
            'amount' => 3000,
            'currency' => 'USD',
        ]));

        IdempotencyKey::create([
            'key' => 'pay-concurrent-1',
            'request_hash' => $hash,
            'status' => 'processing',
        ]);

        // Request B arrives while A is still processing: must not charge.
        $response = $this->postJson('/api/payments', $payload, $headers);
        $this->assertContains($response->status(), [409, 422]);
        $this->assertSame(0, $charges);
        $this->assertSame(0, Payment::count());
    }
}
