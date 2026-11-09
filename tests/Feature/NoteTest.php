<?php

use App\Models\Note;
use App\Models\User;

it('Let owner update his note', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create();

    $this->actingAs($user)
        ->put(route('notes.update', $note), ['title' => 'Nieuw', 'body' => 'Tekst'])
        ->assertRedirect();

    expect($note->fresh()->title)->toBe('Nieuw');
});

it('refuses another user', function () {
    $note = Note::factory()->create();

    $this->actingAs(User::factory()->create())
        ->put(route('notes.update', $note), ['title' => 'X', 'body' => 'X'])
        ->assertForbidden();
});

it('refuses an empty title', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create();

    $this->actingAs($user)
        ->put(route('notes.update', $note), ['title' => '', 'body' => 'Tekst'])
        ->assertSessionHasErrors('title');
});
