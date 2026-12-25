<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class StaleCacheTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Http::preventStrayRequests();
        config()->set('rates.url', 'https://rates.example.test/api/rates');
        Carbon::setTestNow(Carbon::parse('2026-01-01 12:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_no_http_within_fresh_window_and_one_request_after_expiry(): void
    {
        Http::fake([
            'https://rates.example.test/api/rates' => Http::sequence()
                ->push(['base' => 'USD', 'rates' => ['EUR' => 0.90]], 200)
                ->push(['base' => 'USD', 'rates' => ['EUR' => 0.95]], 200),
        ]);

        $this->getJson('/api/rates')
            ->assertOk()
            ->assertJsonPath('rates.EUR', 0.9)
            ->assertJsonPath('degraded', false);

        Carbon::setTestNow(now()->addMinutes(4));

        $this->getJson('/api/rates')
            ->assertOk()
            ->assertJsonPath('rates.EUR', 0.9)
            ->assertJsonPath('degraded', false);

        Http::assertSentCount(1);

        Carbon::setTestNow(now()->addMinutes(2)); // 6 minutes total

        $this->getJson('/api/rates')
            ->assertOk()
            ->assertJsonPath('rates.EUR', 0.95)
            ->assertJsonPath('degraded', false);

        Http::assertSentCount(2);
    }

    public function test_on_failure_returns_stale_data_with_degraded_true(): void
    {
        Http::fake([
            'https://rates.example.test/api/rates' => Http::sequence()
                ->push(['base' => 'USD', 'rates' => ['EUR' => 0.91]], 200)
                ->push(['error' => 'Upstream down'], 503),
        ]);

        $this->getJson('/api/rates')->assertOk()->assertJsonPath('degraded', false);

        Carbon::setTestNow(now()->addMinutes(10));

        $this->getJson('/api/rates')
            ->assertOk()
            ->assertJsonPath('rates.EUR', 0.91)
            ->assertJsonPath('degraded', true);
    }

    public function test_after_one_hour_returns_503_on_upstream_failure(): void
    {
        Http::fake([
            'https://rates.example.test/api/rates' => Http::sequence()
                ->push(['base' => 'USD', 'rates' => ['EUR' => 0.91]], 200)
                ->push(['error' => 'Still down'], 500),
        ]);

        $this->getJson('/api/rates')->assertOk();

        Carbon::setTestNow(now()->addMinutes(61));

        $this->getJson('/api/rates')->assertStatus(503);
    }

    public function test_lock_prevents_repeated_refreshes(): void
    {
        Http::fake([
            'https://rates.example.test/api/rates' => Http::response([
                'base' => 'USD',
                'rates' => ['EUR' => 0.92],
            ], 200),
        ]);

        $this->getJson('/api/rates')->assertOk();
        Http::assertSentCount(1);

        Carbon::setTestNow(now()->addMinutes(6));

        $lock = Cache::lock('rates:refresh', 10);
        $this->assertTrue($lock->get());

        try {
            $this->getJson('/api/rates')
                ->assertOk()
                ->assertJsonPath('rates.EUR', 0.92)
                ->assertJsonPath('degraded', true);

            // Must not have fired a second HTTP call while lock is held.
            Http::assertSentCount(1);
        } finally {
            $lock->release();
        }
    }
}
