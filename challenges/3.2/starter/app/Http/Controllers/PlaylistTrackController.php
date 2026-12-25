<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlaylistTrackController extends Controller
{
    public function store(Request $request, Playlist $playlist): JsonResponse
    {
        // TODO: Validate track_id and position, attach without duplicates.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function update(Request $request, Playlist $playlist, Track $track): JsonResponse
    {
        // TODO: Validate position and update pivot via updateExistingPivot.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function destroy(Playlist $playlist, Track $track): Response|JsonResponse
    {
        // TODO: Detach the track from the playlist and return 204.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
