<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Movement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class SafeTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_success_changes_both_balances_and_records_movement(): void
    {
        $from = Account::create(['name' => 'Checking', 'balance' => 1000]);
        $to = Account::create(['name' => 'Savings', 'balance' => 250]);

        $response = $this->postJson('/api/transfers', [
            'from_account_id' => $from->id,
            'to_account_id' => $to->id,
            'amount' => 400,
        ]);

        $response->assertCreated()
            ->assertJsonPath('from_balance', 600)
            ->assertJsonPath('to_balance', 650)
            ->assertJsonPath('movement.amount', 400);

        $this->assertSame(600, $from->fresh()->balance);
        $this->assertSame(650, $to->fresh()->balance);
        $this->assertDatabaseHas('movements', [
            'from_account_id' => $from->id,
            'to_account_id' => $to->id,
            'amount' => 400,
        ]);
    }

    public function test_insufficient_balance_gives_422_with_no_change(): void
    {
        $from = Account::create(['name' => 'Checking', 'balance' => 100]);
        $to = Account::create(['name' => 'Savings', 'balance' => 500]);

        $this->postJson('/api/transfers', [
            'from_account_id' => $from->id,
            'to_account_id' => $to->id,
            'amount' => 250,
        ])->assertStatus(422);

        $this->assertSame(100, $from->fresh()->balance);
        $this->assertSame(500, $to->fresh()->balance);
        $this->assertSame(0, Movement::count());
    }

    public function test_exception_midway_rolls_back(): void
    {
        $from = Account::create(['name' => 'Checking', 'balance' => 1000]);
        $to = Account::create(['name' => 'Savings', 'balance' => 200]);

        Movement::creating(function (): void {
            throw new RuntimeException('Simulated failure while writing movement');
        });

        try {
            $response = $this->postJson('/api/transfers', [
                'from_account_id' => $from->id,
                'to_account_id' => $to->id,
                'amount' => 300,
            ]);
            $this->assertGreaterThanOrEqual(500, $response->status());
        } finally {
            Movement::flushEventListeners();
        }

        $this->assertSame(1000, $from->fresh()->balance);
        $this->assertSame(200, $to->fresh()->balance);
        $this->assertSame(0, Movement::count());
    }

    public function test_zero_negative_or_same_account_transfer_gives_422(): void
    {
        $from = Account::create(['name' => 'Checking', 'balance' => 1000]);
        $to = Account::create(['name' => 'Savings', 'balance' => 200]);

        $this->postJson('/api/transfers', [
            'from_account_id' => $from->id,
            'to_account_id' => $to->id,
            'amount' => 0,
        ])->assertStatus(422);

        $this->postJson('/api/transfers', [
            'from_account_id' => $from->id,
            'to_account_id' => $to->id,
            'amount' => -50,
        ])->assertStatus(422);

        $this->postJson('/api/transfers', [
            'from_account_id' => $from->id,
            'to_account_id' => $from->id,
            'amount' => 100,
        ])->assertStatus(422);

        $this->assertSame(1000, $from->fresh()->balance);
        $this->assertSame(200, $to->fresh()->balance);
        $this->assertSame(0, Movement::count());
    }
}
