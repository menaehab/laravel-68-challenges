<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Tests\TestCase;

class CorrelationIdTest extends TestCase
{
    public function test_incoming_correlation_id_is_returned_unchanged(): void
    {
        Log::spy();

        $response = $this->withHeader('X-Correlation-Id', 'req-custom-123')
            ->getJson('/api/ping');

        $response->assertOk()
            ->assertHeader('X-Correlation-Id', 'req-custom-123')
            ->assertJson([
                'ok' => true,
                'correlation_id' => 'req-custom-123',
            ]);
    }

    public function test_uuid_is_generated_when_header_is_missing(): void
    {
        Log::spy();

        $response = $this->getJson('/api/ping');

        $response->assertOk();

        $header = $response->headers->get('X-Correlation-Id');
        $this->assertNotNull($header);
        $this->assertTrue(Str::isUuid($header), "Expected a valid UUID, got [{$header}].");
        $this->assertSame($header, $response->json('correlation_id'));
    }

    public function test_exactly_one_log_entry_is_written_with_request_metadata(): void
    {
        Log::spy();

        $this->withHeader('X-Correlation-Id', 'trace-abc')
            ->getJson('/api/ping')
            ->assertOk();

        Log::shouldHaveReceived('info')
            ->once()
            ->withArgs(function (string $message, array $context): bool {
                return ($context['correlation_id'] ?? null) === 'trace-abc'
                    && ($context['method'] ?? null) === 'GET'
                    && str_contains((string) ($context['path'] ?? ''), 'api/ping')
                    && ($context['status'] ?? null) === 200
                    && array_key_exists('duration_ms', $context);
            });
    }

    public function test_throwing_route_is_still_logged_as_500_with_correlation_header(): void
    {
        Log::spy();

        $response = $this->withHeader('X-Correlation-Id', 'trace-boom')
            ->getJson('/api/boom');

        $response->assertStatus(500)
            ->assertHeader('X-Correlation-Id', 'trace-boom');

        Log::shouldHaveReceived('info')
            ->once()
            ->withArgs(function (string $message, array $context): bool {
                return ($context['correlation_id'] ?? null) === 'trace-boom'
                    && ($context['method'] ?? null) === 'GET'
                    && str_contains((string) ($context['path'] ?? ''), 'api/boom')
                    && ($context['status'] ?? null) === 500
                    && array_key_exists('duration_ms', $context);
            });
    }
}
