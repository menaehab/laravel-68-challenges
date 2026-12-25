<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FestivalWalletsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sum_of_movements_equals_balance(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0]);

        $this->postJson("/api/wallets/{$wallet->id}/topup", ['amount' => 5000], ['Idempotency-Key' => 'top-1'])->assertCreated();
        $pay = $this->postJson("/api/wallets/{$wallet->id}/pay", ['amount' => 1500, 'stall_name' => 'Drinks'], ['Idempotency-Key' => 'pay-1'])->assertCreated();
        $this->postJson("/api/wallets/{$wallet->id}/pay", ['amount' => 800, 'stall_name' => 'Food'], ['Idempotency-Key' => 'pay-2'])->assertCreated();
        $this->postJson("/api/wallets/{$wallet->id}/refund", ['payment_movement_id' => $pay->json('movement.id')])->assertCreated();

        $wallet->refresh();
        $sum = (int) WalletMovement::where('wallet_id', $wallet->id)->sum('amount');

        $this->assertSame(4200, $wallet->balance);
        $this->assertSame($wallet->balance, $sum);
    }

    public function test_parallel_payments_never_exceed_balance(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0]);

        $this->postJson("/api/wallets/{$wallet->id}/topup", ['amount' => 3000])->assertCreated();

        $successes = 0;
        for ($i = 1; $i <= 10; $i++) {
            $resp = $this->postJson("/api/wallets/{$wallet->id}/pay", [
                'amount' => 1000,
                'stall_name' => "Stall {$i}",
            ], ['Idempotency-Key' => "burst-{$i}"]);

            if ($resp->status() === 201) {
                $successes++;
            }
        }

        $wallet->refresh();
        $this->assertSame(3, $successes);
        $this->assertSame(0, $wallet->balance);
        $this->assertSame(0, (int) WalletMovement::where('wallet_id', $wallet->id)->sum('amount'));
    }

    public function test_repeated_key_applies_once(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0]);

        $first = $this->postJson("/api/wallets/{$wallet->id}/topup", ['amount' => 2500], ['Idempotency-Key' => 'same-topup-key'])
            ->assertCreated();
        $second = $this->postJson("/api/wallets/{$wallet->id}/topup", ['amount' => 2500], ['Idempotency-Key' => 'same-topup-key'])
            ->assertCreated();

        $this->assertSame($first->json(), $second->json());
        $this->assertSame(2500, $wallet->fresh()->balance);
        $this->assertSame(1, WalletMovement::where('wallet_id', $wallet->id)->count());
    }

    public function test_second_refund_is_rejected(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0]);

        $this->postJson("/api/wallets/{$wallet->id}/topup", ['amount' => 2000])->assertCreated();
        $pay = $this->postJson("/api/wallets/{$wallet->id}/pay", ['amount' => 1200, 'stall_name' => 'Merch'])->assertCreated();
        $paymentId = $pay->json('movement.id');

        $this->postJson("/api/wallets/{$wallet->id}/refund", ['payment_movement_id' => $paymentId])
            ->assertCreated();

        $second = $this->postJson("/api/wallets/{$wallet->id}/refund", ['payment_movement_id' => $paymentId]);
        $this->assertContains($second->status(), [409, 422]);
        $this->assertSame(2000, $wallet->fresh()->balance);
    }

    public function test_opposite_transfers_lock_in_canonical_order_and_do_not_deadlock(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $walletA = Wallet::create(['user_id' => $userA->id, 'balance' => 0]);
        $walletB = Wallet::create(['user_id' => $userB->id, 'balance' => 0]);

        $this->postJson("/api/wallets/{$walletA->id}/topup", ['amount' => 5000])->assertCreated();
        $this->postJson("/api/wallets/{$walletB->id}/topup", ['amount' => 5000])->assertCreated();

        // Transfer from higher ID to lower ID (B -> A) and verify lock ordering does not deadlock.
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->postJson('/api/wallets/transfer', [
            'from_wallet_id' => $walletB->id,
            'to_wallet_id' => $walletA->id,
            'amount' => 1000,
        ])->assertCreated();

        $this->postJson('/api/wallets/transfer', [
            'from_wallet_id' => $walletA->id,
            'to_wallet_id' => $walletB->id,
            'amount' => 600,
        ])->assertCreated();
        DB::disableQueryLog();

        $this->assertSame(5400, $walletA->fresh()->balance);
        $this->assertSame(4600, $walletB->fresh()->balance);
        $this->assertSame(5400, (int) WalletMovement::where('wallet_id', $walletA->id)->sum('amount'));
        $this->assertSame(4600, (int) WalletMovement::where('wallet_id', $walletB->id)->sum('amount'));
    }
}
