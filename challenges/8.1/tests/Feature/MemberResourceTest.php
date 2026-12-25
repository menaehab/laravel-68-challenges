<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_single_member_has_exact_keys_and_correct_date_format(): void
    {
        $user = User::factory()->create([
            'name' => 'Amina Hassan',
            'created_at' => '2026-03-15 14:30:00',
        ]);

        $response = $this->getJson("/api/members/{$user->id}");

        $response->assertOk();

        $data = $response->json('data');
        $this->assertSame(['id', 'full_name', 'joined_at'], array_keys($data));
        $this->assertSame($user->id, $data['id']);
        $this->assertSame('Amina Hassan', $data['full_name']);
        $this->assertSame('2026-03-15', $data['joined_at']);
    }

    public function test_password_and_created_at_are_hidden(): void
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/members/{$user->id}");

        $response->assertOk()
            ->assertJsonMissingPath('data.password')
            ->assertJsonMissingPath('data.created_at')
            ->assertJsonMissingPath('data.email');
    }

    public function test_lists_are_wrapped_in_data(): void
    {
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/members');

        $response->assertOk()
            ->assertJsonCount(3, 'data');

        foreach ($response->json('data') as $item) {
            $this->assertSame(['id', 'full_name', 'joined_at'], array_keys($item));
            $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $item['joined_at']);
        }
    }
}
