<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PersonalAccessTokensTest extends TestCase
{
    use RefreshDatabase;

    public function test_wrong_password_gives_401(): void
    {
        User::factory()->create([
            'email' => 'alice@example.com',
            'password' => Hash::make('secret-pass'),
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'alice@example.com',
            'password' => 'wrong-pass',
        ])->assertUnauthorized();
    }

    public function test_no_token_gives_401(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();
        $this->postJson('/api/auth/logout')->assertUnauthorized();
        $this->postJson('/api/reports/export')->assertUnauthorized();
    }

    public function test_logout_keeps_other_device_tokens(): void
    {
        User::factory()->create([
            'email' => 'alice@example.com',
            'password' => Hash::make('secret-pass'),
        ]);

        $phoneToken = $this->postJson('/api/auth/login', [
            'email' => 'alice@example.com',
            'password' => 'secret-pass',
            'device_name' => 'phone',
        ])->assertOk()->json('token');

        $laptopToken = $this->postJson('/api/auth/login', [
            'email' => 'alice@example.com',
            'password' => 'secret-pass',
            'device_name' => 'laptop',
        ])->assertOk()->json('token');

        $this->withToken($phoneToken)
            ->postJson('/api/auth/logout')
            ->assertOk();

        app('auth')->forgetGuards();

        $this->withToken($laptopToken)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonFragment(['email' => 'alice@example.com']);
    }

    public function test_revoked_token_gives_401(): void
    {
        User::factory()->create([
            'email' => 'alice@example.com',
            'password' => Hash::make('secret-pass'),
        ]);

        $token = $this->postJson('/api/auth/login', [
            'email' => 'alice@example.com',
            'password' => 'secret-pass',
            'device_name' => 'tablet',
        ])->assertOk()->json('token');

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk();

        app('auth')->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    public function test_missing_ability_gives_403_and_present_ability_succeeds(): void
    {
        User::factory()->create([
            'email' => 'alice@example.com',
            'password' => Hash::make('secret-pass'),
        ]);

        $readOnlyToken = $this->postJson('/api/auth/login', [
            'email' => 'alice@example.com',
            'password' => 'secret-pass',
            'device_name' => 'viewer',
            'abilities' => ['reports:read'],
        ])->assertOk()->json('token');

        $this->withToken($readOnlyToken)
            ->postJson('/api/reports/export')
            ->assertForbidden();

        app('auth')->forgetGuards();

        $exportToken = $this->postJson('/api/auth/login', [
            'email' => 'alice@example.com',
            'password' => 'secret-pass',
            'device_name' => 'exporter',
            'abilities' => ['reports:export'],
        ])->assertOk()->json('token');

        $this->withToken($exportToken)
            ->postJson('/api/reports/export')
            ->assertOk()
            ->assertJson(['status' => 'exported']);
    }
}
