<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RecipeCommunityTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_with_read_only_token_gets_403_when_editing(): void
    {
        $owner = User::factory()->create();
        $recipe = Recipe::factory()->for($owner)->create(['title' => 'Pasta']);

        $token = $owner->createToken('reader', ['recipes:read'])->plainTextToken;

        $this->withToken($token)
            ->patchJson("/api/recipes/{$recipe->id}", ['title' => 'Edited Pasta'])
            ->assertForbidden();
    }

    public function test_stranger_with_write_token_gets_403_when_editing(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $recipe = Recipe::factory()->for($owner)->create(['title' => 'Sourdough']);

        $token = $stranger->createToken('writer', ['recipes:write'])->plainTextToken;

        $this->withToken($token)
            ->patchJson("/api/recipes/{$recipe->id}", ['title' => 'Stolen Sourdough'])
            ->assertForbidden();
    }

    public function test_owner_with_write_token_can_edit_recipe(): void
    {
        $owner = User::factory()->create();
        $recipe = Recipe::factory()->for($owner)->create(['title' => 'Chili']);

        $token = $owner->createToken('writer', ['recipes:write'])->plainTextToken;

        $this->withToken($token)
            ->patchJson("/api/recipes/{$recipe->id}", ['title' => 'Spicy Chili'])
            ->assertOk()
            ->assertJsonFragment(['title' => 'Spicy Chili']);
    }

    public function test_moderator_can_hide_a_recipe(): void
    {
        $moderator = User::factory()->moderator()->create();
        $recipe = Recipe::factory()->create(['is_hidden' => false]);

        Sanctum::actingAs($moderator);

        $this->postJson("/api/moderation/recipes/{$recipe->id}/hide")
            ->assertOk()
            ->assertJsonFragment(['is_hidden' => true]);

        $this->assertTrue($recipe->fresh()->is_hidden);
    }

    public function test_regular_user_cannot_reach_moderation(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $recipe = Recipe::factory()->create(['is_hidden' => false]);

        Sanctum::actingAs($user);

        $this->postJson("/api/moderation/recipes/{$recipe->id}/hide")
            ->assertForbidden();

        $this->assertFalse($recipe->fresh()->is_hidden);
    }

    public function test_only_the_chosen_token_is_revoked(): void
    {
        User::factory()->create([
            'email' => 'chef@example.com',
            'password' => Hash::make('secret'),
        ]);

        $first = $this->postJson('/api/auth/login', [
            'email' => 'chef@example.com',
            'password' => 'secret',
            'device_name' => 'phone',
            'abilities' => ['recipes:read'],
        ])->assertOk()->json();

        $second = $this->postJson('/api/auth/login', [
            'email' => 'chef@example.com',
            'password' => 'secret',
            'device_name' => 'laptop',
            'abilities' => ['recipes:read'],
        ])->assertOk()->json();

        $this->withToken($second['token'])
            ->deleteJson("/api/auth/tokens/{$first['token_id']}")
            ->assertOk()
            ->assertJson(['revoked' => true]);

        app('auth')->forgetGuards();

        $this->withToken($first['token'])
            ->getJson('/api/recipes')
            ->assertUnauthorized();

        app('auth')->forgetGuards();

        $this->withToken($second['token'])
            ->getJson('/api/recipes')
            ->assertOk();
    }
}
