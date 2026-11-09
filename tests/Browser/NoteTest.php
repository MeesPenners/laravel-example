<?php

use App\Models\User;

it('lets a user create and delete a note', function () {
    $this->actingAs(User::factory()->create());

    visit('/notes')
        ->assertSee('You have no notes yet.')
        ->fill('title', 'Shopping list')
        ->fill('body', 'Milk and bread')
        ->press('Save note')
        ->assertSee('Shopping list')
        ->press('Delete')
        ->assertDontSee('Shopping list')
        ->assertSee('You have no notes yet.')
        ->assertNoJavascriptErrors();
});

it('shows a validation error when the title is empty', function () {
    $this->actingAs(User::factory()->create());

    visit('/notes')
        ->fill('body', 'Text without a title')
        ->press('Save note')
        ->assertSee('The title field is required.');
});

it('has no accessibility issues on the notes page', function () {
    $this->actingAs(User::factory()->create());

    visit('/notes')->assertNoAccessibilityIssues();
});
