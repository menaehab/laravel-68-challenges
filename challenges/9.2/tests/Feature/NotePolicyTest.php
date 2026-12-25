<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NotePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_gets_200_for_view_update_and_delete(): void
    {
        $owner = User::factory()->create();
        $note = Note::factory()->for($owner)->create([
            'title' => 'Original Title',
            'body' => 'Original body.',
        ]);

        Sanctum::actingAs($owner);

        $this->getJson("/api/notes/{$note->id}")
            ->assertOk()
            ->assertJsonFragment(['title' => 'Original Title']);

        $this->patchJson("/api/notes/{$note->id}", [
            'title' => 'Updated Title',
            'body' => 'Updated body.',
        ])
            ->assertOk()
            ->assertJsonFragment(['title' => 'Updated Title']);

        $this->deleteJson("/api/notes/{$note->id}")
            ->assertOk()
            ->assertJson(['deleted' => true]);

        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }

    public function test_stranger_gets_403_not_404(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $note = Note::factory()->for($owner)->create();

        Sanctum::actingAs($stranger);

        $this->getJson("/api/notes/{$note->id}")->assertForbidden();
        $this->patchJson("/api/notes/{$note->id}", ['title' => 'Hacked'])->assertForbidden();
        $this->deleteJson("/api/notes/{$note->id}")->assertForbidden();

        $this->assertDatabaseHas('notes', ['id' => $note->id]);
    }

    public function test_admin_gets_200_on_another_users_note(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $note = Note::factory()->for($owner)->create(['title' => 'User Note']);

        Sanctum::actingAs($admin);

        $this->getJson("/api/notes/{$note->id}")
            ->assertOk()
            ->assertJsonFragment(['title' => 'User Note']);

        $this->patchJson("/api/notes/{$note->id}", [
            'title' => 'Admin Edited',
            'body' => 'Reviewed by admin.',
        ])
            ->assertOk()
            ->assertJsonFragment(['title' => 'Admin Edited']);

        $this->deleteJson("/api/notes/{$note->id}")
            ->assertOk()
            ->assertJson(['deleted' => true]);
    }

    public function test_missing_record_gives_404(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/notes/999999')->assertNotFound();
        $this->patchJson('/api/notes/999999', ['title' => 'Ghost'])->assertNotFound();
        $this->deleteJson('/api/notes/999999')->assertNotFound();
    }
}
