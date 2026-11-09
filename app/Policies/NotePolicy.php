<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    /**
     * Every logged-in user may see their own list of notes.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Only the owner may view a note.
     */
    public function view(User $user, Note $note): bool
    {
        return $note->user_id === $user->id;
    }

    /**
     * Every logged-in user may create notes.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only the owner may update a note.
     */
    public function update(User $user, Note $note): bool
    {
        return $note->user_id === $user->id;
    }

    /**
     * Only the owner may delete a note.
     */
    public function delete(User $user, Note $note): bool
    {
        return $note->user_id === $user->id;
    }

    /**
     * Notes are not soft deleted, so restoring is not possible.
     */
    public function restore(User $user, Note $note): bool
    {
        return false;
    }

    /**
     * Notes are not soft deleted, so permanent deletion is not separate.
     */
    public function forceDelete(User $user, Note $note): bool
    {
        return false;
    }
}
