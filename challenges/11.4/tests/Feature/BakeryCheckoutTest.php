<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BakeryCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        DB::table('settings')->insert([
            'key' => 'tax_rate_percent',
            'value' => '10',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_cash_card_and_wallet_each_work(): void
    {
        foreach (['cash', 'card', 'wallet'] as $method) {
            $this->postJson('/api/bakery/checkout', [
                'subtotal_cents' => 1000,
                'payment_method' => $method,
                'customer_email' => 'baker@example.com',
            ])
                ->assertOk()
                ->assertJson([
                    'payment_method' => $method,
                    'subtotal_cents' => 1000,
                    'tax_cents' => 100,
                    'total_cents' => 1100,
                ]);
        }
    }

    public function test_unknown_payment_method_gives_422(): void
    {
        $this->postJson('/api/bakery/checkout', [
            'subtotal_cents' => 1000,
            'payment_method' => 'crypto',
            'customer_email' => 'baker@example.com',
        ])->assertStatus(422);
    }

    public function test_settings_load_once_per_checkout_request(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->postJson('/api/bakery/checkout', [
            'subtotal_cents' => 2000,
            'payment_method' => 'card',
            'customer_email' => 'baker@example.com',
        ])->assertOk();

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $settingsQueries = array_filter(
            $queries,
            fn (array $q) => str_contains(strtolower($q['query']), 'settings')
        );

        $this->assertCount(1, $settingsQueries, 'Expected settings table to be queried at most once per request.');
    }

    public function test_receipt_and_alert_use_different_channels(): void
    {
        $response = $this->postJson('/api/bakery/checkout', [
            'subtotal_cents' => 1500,
            'payment_method' => 'wallet',
            'customer_email' => 'customer@example.com',
        ])->assertOk();

        $receiptChannel = $response->json('receipt_channel');
        $alertChannel = $response->json('alert_channel');

        $this->assertSame('email', $receiptChannel);
        $this->assertSame('sms', $alertChannel);
        $this->assertNotSame($receiptChannel, $alertChannel);
    }
}
