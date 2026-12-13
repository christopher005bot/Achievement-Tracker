<?php

use App\Models\User;

test('authenticated users can create an achievement stored for themselves', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('achievements.store'), [
            'title' => 'Completed a community project',
            'category' => 'Community',
            'description' => 'Organized a neighborhood clean-up.',
            'achieved_at' => '2026-11-18',
        ])
        ->assertRedirect(route('achievements.index'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('achievements', [
        'user_id' => $user->id,
        'title' => 'Completed a community project',
        'category' => 'Community',
        'description' => 'Organized a neighborhood clean-up.',
    ]);

    expect($user->achievements()->firstOrFail()->achieved_at->toDateString())
        ->toBe('2026-11-18');
});

test('achievement index only shows records belonging to the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $user->achievements()->create([
        'title' => 'My achievement',
        'category' => 'Personal',
    ]);
    $otherUser->achievements()->create([
        'title' => 'Private achievement',
        'category' => 'Work',
    ]);

    $this->actingAs($user)
        ->get(route('achievements.index'))
        ->assertOk()
        ->assertSeeText('My achievement')
        ->assertDontSeeText('Private achievement');
});

test('users can view their own achievements', function () {
    $user = User::factory()->create();
    $achievement = $user->achievements()->create([
        'title' => 'Finished a course',
        'category' => 'Learning',
    ]);

    $this->actingAs($user)
        ->get(route('achievements.show', $achievement))
        ->assertOk()
        ->assertSeeText('Finished a course')
        ->assertSeeText('Learning');
});

test('users cannot view another users achievement', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $achievement = $owner->achievements()->create([
        'title' => 'Private achievement',
        'category' => 'Personal',
    ]);

    $this->actingAs($otherUser)
        ->get(route('achievements.show', $achievement))
        ->assertNotFound();
});

test('users cannot edit another users achievement', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $achievement = $owner->achievements()->create([
        'title' => 'Original title',
        'category' => 'Personal',
    ]);

    $this->actingAs($otherUser)
        ->get(route('achievements.edit', $achievement))
        ->assertNotFound();

    $this->actingAs($otherUser)
        ->put(route('achievements.update', $achievement), [
            'title' => 'Changed title',
            'category' => 'Other',
        ])
        ->assertNotFound();

    $this->assertDatabaseHas('achievements', [
        'id' => $achievement->id,
        'user_id' => $owner->id,
        'title' => 'Original title',
    ]);
});

test('users cannot delete another users achievement', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $achievement = $owner->achievements()->create([
        'title' => 'Keep this achievement',
        'category' => 'Personal',
    ]);

    $this->actingAs($otherUser)
        ->delete(route('achievements.destroy', $achievement))
        ->assertNotFound();

    $this->assertDatabaseHas('achievements', [
        'id' => $achievement->id,
        'user_id' => $owner->id,
    ]);
});

test('owners can update and delete their own achievements', function () {
    $user = User::factory()->create();
    $achievement = $user->achievements()->create([
        'title' => 'Original title',
        'category' => 'Personal',
    ]);

    $this->actingAs($user)
        ->put(route('achievements.update', $achievement), [
            'title' => 'Updated title',
            'category' => 'Learning',
            'description' => 'Updated description.',
            'achieved_at' => '2026-12-01',
        ])
        ->assertRedirect(route('achievements.show', $achievement))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('achievements', [
        'id' => $achievement->id,
        'user_id' => $user->id,
        'title' => 'Updated title',
        'category' => 'Learning',
    ]);

    $this->actingAs($user)
        ->delete(route('achievements.destroy', $achievement))
        ->assertRedirect(route('achievements.index'));

    $this->assertDatabaseMissing('achievements', ['id' => $achievement->id]);
});

test('all achievement routes require authentication', function () {
    $user = User::factory()->create();
    $achievement = $user->achievements()->create([
        'title' => 'Protected achievement',
        'category' => 'Personal',
    ]);
    $validInput = [
        'title' => 'A new achievement',
        'category' => 'Personal',
    ];

    $this->get(route('achievements.index'))->assertRedirect(route('login'));
    $this->get(route('achievements.create'))->assertRedirect(route('login'));
    $this->post(route('achievements.store'), $validInput)->assertRedirect(route('login'));
    $this->get(route('achievements.show', $achievement))->assertRedirect(route('login'));
    $this->get(route('achievements.edit', $achievement))->assertRedirect(route('login'));
    $this->put(route('achievements.update', $achievement), $validInput)->assertRedirect(route('login'));
    $this->patch(route('achievements.update', $achievement), $validInput)->assertRedirect(route('login'));
    $this->delete(route('achievements.destroy', $achievement))->assertRedirect(route('login'));
});

test('achievement title is required and limited to 150 characters', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('achievements.create'))
        ->post(route('achievements.store'), ['category' => 'Personal'])
        ->assertSessionHasErrors('title');

    $this->actingAs($user)
        ->from(route('achievements.create'))
        ->post(route('achievements.store'), [
            'title' => str_repeat('a', 151),
            'category' => 'Personal',
        ])
        ->assertSessionHasErrors('title');
});

test('achievement category is required and limited to 100 characters', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('achievements.create'))
        ->post(route('achievements.store'), ['title' => 'A title'])
        ->assertSessionHasErrors('category');

    $this->actingAs($user)
        ->from(route('achievements.create'))
        ->post(route('achievements.store'), [
            'title' => 'A title',
            'category' => str_repeat('a', 101),
        ])
        ->assertSessionHasErrors('category');
});

test('invalid achievement dates and descriptions are rejected', function () {
    $user = User::factory()->create();
    $input = [
        'title' => 'A title',
        'category' => 'Personal',
        'achieved_at' => 'not-a-date',
    ];

    $this->actingAs($user)
        ->from(route('achievements.create'))
        ->post(route('achievements.store'), $input)
        ->assertSessionHasErrors('achieved_at');

    $input['achieved_at'] = '2026-12-01';
    $input['description'] = str_repeat('a', 5001);

    $this->actingAs($user)
        ->from(route('achievements.create'))
        ->post(route('achievements.store'), $input)
        ->assertSessionHasErrors('description');
});

test('submitted user id cannot override achievement ownership', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($user)
        ->from(route('achievements.create'))
        ->post(route('achievements.store'), [
            'title' => 'Forged owner attempt',
            'category' => 'Personal',
            'user_id' => $otherUser->id,
        ])
        ->assertSessionHasErrors('user_id');

    $this->assertDatabaseMissing('achievements', [
        'title' => 'Forged owner attempt',
    ]);
});
