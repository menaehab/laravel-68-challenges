<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NamedRateLimiterTest extends TestCase
{
    use RefreshDatabase;

    public function test_sixth_request_gets_429_with_retry_after(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/exports')->assertOk();
        }

        $response = $this->postJson('/api/exports');
        $response->assertStatus(429);
        $this->assertNotNull($response->headers->get('Retry-After'));
    }

    public function test_another_user_is_unaffected(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        Sanctum::actingAs($alice);
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/exports')->assertOk();
        }
        $this->postJson('/api/exports')->assertStatus(429);

        Sanctum::actingAs($bob);
        $this->postJson('/api/exports')
            ->assertOk()
            ->assertJson(['status' => 'queued']);
    }

    public function test_after_travelling_one_minute_it_returns_200(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/exports')->assertOk();
        }
        $this->postJson('/api/exports')->assertStatus(429);

        $this->travel(61)->seconds();

        $this->postJson('/api/exports')
            ->assertOk()
            ->assertJson(['status' => 'queued']);
    }

    public function test_other_routes_are_not_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->getJson('/api/health')
                ->assertOk()
                ->assertJson(['status' => 'ok']);
        }
    }
}
