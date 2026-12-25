<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureUserHasRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleMiddlewareGroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_gets_401(): void
    {
        $this->getJson('/api/admin/dashboard')->assertUnauthorized();
        $this->getJson('/api/admin/users')->assertUnauthorized();
        $this->getJson('/api/admin/audit-logs')->assertUnauthorized();
    }

    public function test_regular_user_gets_403(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $this->getJson('/api/admin/dashboard')->assertForbidden();
        $this->getJson('/api/admin/users')->assertForbidden();
        $this->getJson('/api/admin/audit-logs')->assertForbidden();
    }

    public function test_admin_gets_200(): void
    {
        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin);

        $this->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJson(['section' => 'dashboard']);

        $this->getJson('/api/admin/users')
            ->assertOk()
            ->assertJsonStructure(['users']);

        $this->getJson('/api/admin/audit-logs')
            ->assertOk()
            ->assertJson(['logs' => []]);
    }

    public function test_every_admin_route_has_auth_and_role_middleware(): void
    {
        $adminRoutes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => str_starts_with($route->uri(), 'api/admin'));

        $this->assertNotEmpty($adminRoutes, 'Expected at least one /api/admin route.');

        foreach ($adminRoutes as $route) {
            $middleware = $route->gatherMiddleware();

            $this->assertContains(
                'auth:sanctum',
                $middleware,
                "Route [{$route->uri()}] is missing auth:sanctum middleware."
            );

            $hasRoleMiddleware = collect($middleware)->contains(
                fn (string $m) => $m === 'role:admin' || str_starts_with($m, EnsureUserHasRole::class.':admin')
            );

            $this->assertTrue(
                $hasRoleMiddleware,
                "Route [{$route->uri()}] is missing role:admin middleware."
            );
        }
    }
}
