<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorEnvelopeTest extends TestCase
{
    public function test_401_returns_error_envelope(): void
    {
        $response = $this->getJson('/api/error-demo/auth');

        $response->assertUnauthorized()
            ->assertJsonStructure(['error' => ['code', 'message', 'details']])
            ->assertJsonPath('error.code', 'UNAUTHENTICATED');
    }

    public function test_403_returns_error_envelope(): void
    {
        $response = $this->getJson('/api/error-demo/forbidden');

        $response->assertForbidden()
            ->assertJsonStructure(['error' => ['code', 'message', 'details']])
            ->assertJsonPath('error.code', 'FORBIDDEN');
    }

    public function test_404_and_unknown_route_return_json_error_envelope(): void
    {
        $this->getJson('/api/error-demo/not-found')
            ->assertNotFound()
            ->assertJsonStructure(['error' => ['code', 'message', 'details']])
            ->assertJsonPath('error.code', 'NOT_FOUND');

        $this->get('/api/this-route-does-not-exist-at-all')
            ->assertNotFound()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonStructure(['error' => ['code', 'message', 'details']])
            ->assertJsonPath('error.code', 'NOT_FOUND');
    }

    public function test_422_includes_field_details(): void
    {
        $response = $this->postJson('/api/error-demo/validate', [
            'email' => 'not-an-email',
        ]);

        $response->assertUnprocessable()
            ->assertJsonStructure([
                'error' => [
                    'code',
                    'message',
                    'details' => ['email'],
                ],
            ])
            ->assertJsonPath('error.code', 'VALIDATION_ERROR');
    }

    public function test_500_leaks_no_stack_trace_or_sql(): void
    {
        config(['app.debug' => false]);

        $response = $this->getJson('/api/error-demo/crash');

        $response->assertStatus(500)
            ->assertJsonStructure(['error' => ['code', 'message', 'details']])
            ->assertJsonPath('error.code', 'INTERNAL_ERROR')
            ->assertJsonMissingPath('trace')
            ->assertJsonMissingPath('file')
            ->assertJsonMissingPath('exception');

        $body = $response->getContent();
        $this->assertStringNotContainsString('SQLSTATE', $body);
        $this->assertStringNotContainsString('secret_credentials', $body);
    }
}
