<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        // TODO: Return true if the user is an admin, otherwise null.
        return null;
    }

    public function view(User $user, Note $note): bool
    {
        // TODO: Allow if the user owns the note.
        return false;
    }

    public function update(User $user, Note $note): bool
    {
        // TODO: Allow if the user owns the note.
        return false;
    }

    public function delete(User $user, Note $note): bool
    {
        // TODO: Allow if the user owns the note.
        return false;
    }
}
