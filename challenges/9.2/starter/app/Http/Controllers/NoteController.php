<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function show(Note $note): JsonResponse
    {
        // TODO: Authorize 'view' on $note and return 200 JSON.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function update(Request $request, Note $note): JsonResponse
    {
        // TODO: Authorize 'update' on $note, validate and update, return 200 JSON.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function destroy(Note $note): JsonResponse
    {
        // TODO: Authorize 'delete' on $note, delete it, and return 200 { deleted: true }.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
