<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SignupRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_data_returns_201(): void
    {
        $response = $this->postJson('/api/signup', [
            'name' => 'Salma Adel',
            'email' => 'salma@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'phone' => '01012345678',
        ]);

        $response->assertCreated()
            ->assertJsonPath('name', 'Salma Adel')
            ->assertJsonPath('email', 'salma@example.com')
            ->assertJsonPath('phone', '01012345678');

        $this->assertDatabaseHas('users', [
            'email' => 'salma@example.com',
            'phone' => '01012345678',
        ]);
    }

    public function test_duplicate_email_gives_422(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->postJson('/api/signup', [
            'name' => 'Omar',
            'email' => 'taken@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_mismatched_confirmation_gives_422(): void
    {
        $response = $this->postJson('/api/signup', [
            'name' => 'Omar',
            'email' => 'omar@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'different123',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);
    }

    public function test_bad_phone_gives_422_and_missing_phone_is_accepted(): void
    {
        $badResponse = $this->postJson('/api/signup', [
            'name' => 'Nour',
            'email' => 'nour1@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'phone' => '01912345678',
        ]);

        $badResponse->assertUnprocessable()
            ->assertJsonValidationErrors(['phone']);

        $missingResponse = $this->postJson('/api/signup', [
            'name' => 'Nour',
            'email' => 'nour2@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $missingResponse->assertCreated()
            ->assertJsonPath('email', 'nour2@example.com');
    }

    public function test_lengths_3_and_50_are_accepted_and_boundaries_enforced(): void
    {
        $minValid = $this->postJson('/api/signup', [
            'name' => 'Ali',
            'email' => 'ali3@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $minValid->assertCreated();

        $maxValid = $this->postJson('/api/signup', [
            'name' => str_repeat('a', 50),
            'email' => 'max50@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $maxValid->assertCreated();

        $tooShort = $this->postJson('/api/signup', [
            'name' => 'Al',
            'email' => 'short@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $tooShort->assertUnprocessable()->assertJsonValidationErrors(['name']);

        $tooLong = $this->postJson('/api/signup', [
            'name' => str_repeat('a', 51),
            'email' => 'long@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $tooLong->assertUnprocessable()->assertJsonValidationErrors(['name']);
    }
}
