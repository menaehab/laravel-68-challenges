<?php

namespace Tests\Feature;

use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PlaylistTracksTest extends TestCase
{
    use RefreshDatabase;

    public function test_attach_saves_position(): void
    {
        $playlist = Playlist::create(['name' => 'Road Trip']);
        $track = Track::create(['title' => 'Bohemian Rhapsody', 'artist' => 'Queen']);

        $response = $this->postJson("/api/playlists/{$playlist->id}/tracks", [
            'track_id' => $track->id,
            'position' => 1,
        ]);

        $response->assertSuccessful();

        $this->assertDatabaseHas('playlist_track', [
            'playlist_id' => $playlist->id,
            'track_id' => $track->id,
            'position' => 1,
        ]);

        $loaded = $playlist->tracks()->first();
        $this->assertNotNull($loaded);
        $this->assertSame(1, (int) $loaded->pivot->position);
    }

    public function test_adding_same_track_twice_creates_only_one_row(): void
    {
        $playlist = Playlist::create(['name' => 'Focus']);
        $track = Track::create(['title' => 'Time', 'artist' => 'Hans Zimmer']);

        $this->postJson("/api/playlists/{$playlist->id}/tracks", [
            'track_id' => $track->id,
            'position' => 1,
        ])->assertSuccessful();

        $this->postJson("/api/playlists/{$playlist->id}/tracks", [
            'track_id' => $track->id,
            'position' => 2,
        ])->assertSuccessful();

        $count = DB::table('playlist_track')
            ->where('playlist_id', $playlist->id)
            ->where('track_id', $track->id)
            ->count();

        $this->assertSame(1, $count);
    }

    public function test_update_existing_pivot_changes_position(): void
    {
        $playlist = Playlist::create(['name' => 'Workout']);
        $track = Track::create(['title' => 'Eye of the Tiger', 'artist' => 'Survivor']);

        $this->postJson("/api/playlists/{$playlist->id}/tracks", [
            'track_id' => $track->id,
            'position' => 1,
        ])->assertSuccessful();

        $this->patchJson("/api/playlists/{$playlist->id}/tracks/{$track->id}", [
            'position' => 5,
        ])->assertStatus(200);

        $this->assertDatabaseHas('playlist_track', [
            'playlist_id' => $playlist->id,
            'track_id' => $track->id,
            'position' => 5,
        ]);
    }

    public function test_detach_does_not_delete_track(): void
    {
        $playlist = Playlist::create(['name' => 'Chill']);
        $track = Track::create(['title' => 'Weightless', 'artist' => 'Marconi Union']);

        $this->postJson("/api/playlists/{$playlist->id}/tracks", [
            'track_id' => $track->id,
            'position' => 1,
        ])->assertSuccessful();

        $this->deleteJson("/api/playlists/{$playlist->id}/tracks/{$track->id}")
            ->assertStatus(204);

        $this->assertDatabaseMissing('playlist_track', [
            'playlist_id' => $playlist->id,
            'track_id' => $track->id,
        ]);

        $this->assertDatabaseHas('tracks', [
            'id' => $track->id,
        ]);
    }
}
