<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class ReadinessEndpointTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        config()->set('health.downstream_url', 'https://downstream.example.test/health');
        config()->set('health.downstream_token', 'tok_very_secret_value_999');
    }

    public function test_all_healthy_gives_200_with_status_duration_and_message_per_check(): void
    {
        Http::fake([
            'https://downstream.example.test/health' => Http::response(['ok' => true], 200),
        ]);

        $response = $this->getJson('/ready')
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        foreach (['database', 'cache', 'queue', 'migrations', 'downstream'] as $check) {
            $item = $response->json("checks.{$check}");
            $this->assertIsArray($item, "Missing check '{$check}'");
            $this->assertSame('ok', $item['status']);
            $this->assertArrayHasKey('duration_ms', $item);
            $this->assertIsNumeric($item['duration_ms']);
            $this->assertArrayHasKey('message', $item);
            $this->assertIsString($item['message']);
        }
    }

    public function test_critical_failure_gives_503(): void
    {
        Http::fake([
            'https://downstream.example.test/health' => Http::response(['ok' => true], 200),
        ]);

        Cache::shouldReceive('put')->andThrow(new RuntimeException('Cache store offline'));
        Cache::shouldReceive('get')->andThrow(new RuntimeException('Cache store offline'));
        Cache::shouldReceive('forget')->andReturnTrue();

        $response = $this->getJson('/ready')
            ->assertStatus(503)
            ->assertJsonPath('status', 'unhealthy')
            ->assertJsonPath('checks.cache.status', 'fail');

        $this->assertNotEmpty($response->json('checks.cache.message'));
    }

    public function test_non_critical_failure_gives_200_degraded(): void
    {
        Http::fake([
            'https://downstream.example.test/health' => Http::response(['error' => 'Downstream timeout'], 503),
        ]);

        $this->getJson('/ready')
            ->assertOk()
            ->assertJsonPath('status', 'degraded')
            ->assertJsonPath('checks.downstream.status', 'fail')
            ->assertJsonPath('checks.database.status', 'ok');
    }

    public function test_no_secrets_in_response(): void
    {
        $secretToken = 'tok_very_secret_value_999';
        config()->set('health.downstream_token', $secretToken);

        Http::fake([
            'https://downstream.example.test/health' => Http::response(
                "Unauthorized with token {$secretToken}",
                401
            ),
        ]);

        $response = $this->getJson('/ready');
        $body = $response->getContent();

        $this->assertStringNotContainsString($secretToken, $body);
        if (config('app.key')) {
            $this->assertStringNotContainsString((string) config('app.key'), $body);
        }
    }

    public function test_live_runs_zero_queries(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->getJson('/live')
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertCount(0, $queries);
    }
}
