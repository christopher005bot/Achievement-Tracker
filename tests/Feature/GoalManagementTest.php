<?php

use App\Models\User;

test('authenticated users can create goals stored for themselves', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('goals.store'), [
            'title' => 'Complete a course',
            'description' => 'Finish the advanced course.',
            'category' => 'Learning',
            'progress' => 35,
            'deadline' => '2027-01-15',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $goal = $user->goals()->firstOrFail();

    $this->assertDatabaseHas('goals', [
        'id' => $goal->id,
        'user_id' => $user->id,
        'title' => 'Complete a course',
        'description' => 'Finish the advanced course.',
        'category' => 'Learning',
        'progress' => 35,
        'status' => 'active',
    ]);

    expect($goal->deadline->toDateString())->toBe('2027-01-15');
});

test('goal index only shows records belonging to the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $user->goals()->create([
        'title' => 'My goal',
        'category' => 'Personal',
        'progress' => 20,
    ]);
    $otherUser->goals()->create([
        'title' => 'Private goal',
        'category' => 'Work',
        'progress' => 10,
    ]);

    $this->actingAs($user)
        ->get(route('goals.index'))
        ->assertOk()
        ->assertSeeText('My goal')
        ->assertDontSeeText('Private goal');
});

test('owners can view their own goals', function () {
    $user = User::factory()->create();
    $goal = $user->goals()->create([
        'title' => 'Practice every week',
        'category' => 'Personal',
        'description' => 'Build a regular routine.',
        'progress' => 45,
    ]);

    $this->actingAs($user)
        ->get(route('goals.show', $goal))
        ->assertOk()
        ->assertSeeText('Practice every week')
        ->assertSeeText('Build a regular routine.')
        ->assertSeeText('45%');
});

test('users cannot view another users goal', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $goal = $owner->goals()->create([
        'title' => 'Private goal',
        'category' => 'Personal',
        'progress' => 10,
    ]);

    $this->actingAs($otherUser)
        ->get(route('goals.show', $goal))
        ->assertNotFound();
});

test('users cannot edit another users goal', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $goal = $owner->goals()->create([
        'title' => 'Original goal',
        'category' => 'Personal',
        'progress' => 20,
    ]);

    $this->actingAs($otherUser)
        ->get(route('goals.edit', $goal))
        ->assertNotFound();

    $this->actingAs($otherUser)
        ->put(route('goals.update', $goal), [
            'title' => 'Changed goal',
            'category' => 'Other',
            'progress' => 80,
        ])
        ->assertNotFound();

    $this->assertDatabaseHas('goals', [
        'id' => $goal->id,
        'user_id' => $owner->id,
        'title' => 'Original goal',
        'progress' => 20,
    ]);
});

test('users cannot delete another users goal', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $goal = $owner->goals()->create([
        'title' => 'Keep this goal',
        'category' => 'Personal',
        'progress' => 10,
    ]);

    $this->actingAs($otherUser)
        ->delete(route('goals.destroy', $goal))
        ->assertNotFound();

    $this->assertDatabaseHas('goals', [
        'id' => $goal->id,
        'user_id' => $owner->id,
    ]);
});

test('owners can update and delete their own goals', function () {
    $user = User::factory()->create();
    $goal = $user->goals()->create([
        'title' => 'Original title',
        'category' => 'Personal',
        'progress' => 20,
    ]);

    $this->actingAs($user)
        ->put(route('goals.update', $goal), [
            'title' => 'Updated title',
            'category' => 'Learning',
            'description' => 'Updated description.',
            'progress' => 60,
            'deadline' => '2027-02-01',
        ])
        ->assertRedirect(route('goals.show', $goal))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('goals', [
        'id' => $goal->id,
        'user_id' => $user->id,
        'title' => 'Updated title',
        'category' => 'Learning',
        'progress' => 60,
        'status' => 'active',
    ]);

    $this->actingAs($user)
        ->delete(route('goals.destroy', $goal))
        ->assertRedirect(route('goals.index'));

    $this->assertDatabaseMissing('goals', ['id' => $goal->id]);
});

test('all goal routes require authentication', function () {
    $user = User::factory()->create();
    $goal = $user->goals()->create([
        'title' => 'Protected goal',
        'category' => 'Personal',
        'progress' => 10,
    ]);
    $validInput = [
        'title' => 'A new goal',
        'category' => 'Personal',
        'progress' => 0,
    ];

    $this->get(route('goals.index'))->assertRedirect(route('login'));
    $this->get(route('goals.create'))->assertRedirect(route('login'));
    $this->post(route('goals.store'), $validInput)->assertRedirect(route('login'));
    $this->get(route('goals.show', $goal))->assertRedirect(route('login'));
    $this->get(route('goals.edit', $goal))->assertRedirect(route('login'));
    $this->put(route('goals.update', $goal), $validInput)->assertRedirect(route('login'));
    $this->patch(route('goals.update', $goal), $validInput)->assertRedirect(route('login'));
    $this->delete(route('goals.destroy', $goal))->assertRedirect(route('login'));
});

test('invalid goal progress values are rejected', function () {
    $user = User::factory()->create();
    $input = ['title' => 'A goal', 'category' => 'Personal'];

    foreach ([-1, 101, 2.5, 'not-a-number'] as $progress) {
        $this->actingAs($user)
            ->from(route('goals.create'))
            ->post(route('goals.store'), [...$input, 'progress' => $progress])
            ->assertSessionHasErrors('progress');
    }
});

test('goal title and category are required and respect their maximum lengths', function () {
    $user = User::factory()->create();
    $input = ['progress' => 0];

    $this->actingAs($user)
        ->from(route('goals.create'))
        ->post(route('goals.store'), [...$input, 'category' => 'Personal'])
        ->assertSessionHasErrors('title');

    $this->actingAs($user)
        ->from(route('goals.create'))
        ->post(route('goals.store'), [...$input, 'title' => 'A goal'])
        ->assertSessionHasErrors('category');

    $this->actingAs($user)
        ->from(route('goals.create'))
        ->post(route('goals.store'), [...$input, 'title' => str_repeat('a', 151), 'category' => 'Personal'])
        ->assertSessionHasErrors('title');

    $this->actingAs($user)
        ->from(route('goals.create'))
        ->post(route('goals.store'), [...$input, 'title' => 'A goal', 'category' => str_repeat('a', 101)])
        ->assertSessionHasErrors('category');
});

test('invalid goal deadlines are rejected', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('goals.create'))
        ->post(route('goals.store'), [
            'title' => 'A goal',
            'category' => 'Personal',
            'progress' => 0,
            'deadline' => 'not-a-date',
        ])
        ->assertSessionHasErrors('deadline');
});

test('progress of 100 completes a goal and lowering progress reactivates it', function () {
    $user = User::factory()->create();
    $goal = $user->goals()->create([
        'title' => 'Reach the finish',
        'category' => 'Personal',
        'progress' => 100,
    ]);

    expect($goal->status)->toBe('completed');

    $goal->update(['progress' => 75]);

    expect($goal->fresh()->status)->toBe('active');
});

test('submitted user id and status cannot override goal ownership or completion state', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($user)
        ->from(route('goals.create'))
        ->post(route('goals.store'), [
            'title' => 'Forged owner attempt',
            'category' => 'Personal',
            'progress' => 100,
            'user_id' => $otherUser->id,
            'status' => 'active',
        ])
        ->assertSessionHasErrors(['user_id', 'status']);

    $this->assertDatabaseMissing('goals', ['title' => 'Forged owner attempt']);
});

test('goal filters separate active completed and overdue goals', function () {
    $user = User::factory()->create();
    $user->goals()->create([
        'title' => 'Overdue active goal',
        'category' => 'Personal',
        'progress' => 25,
        'deadline' => '2020-01-01',
    ]);
    $user->goals()->create([
        'title' => 'Future active goal',
        'category' => 'Personal',
        'progress' => 25,
        'deadline' => '2099-01-01',
    ]);
    $user->goals()->create([
        'title' => 'Completed goal',
        'category' => 'Personal',
        'progress' => 100,
        'deadline' => '2020-01-01',
    ]);

    $this->actingAs($user)
        ->get(route('goals.index', ['filter' => 'overdue']))
        ->assertOk()
        ->assertSeeText('Overdue active goal')
        ->assertDontSeeText('Future active goal')
        ->assertDontSeeText('Completed goal');

    $this->get(route('goals.index', ['filter' => 'active']))
        ->assertSeeText('Overdue active goal')
        ->assertSeeText('Future active goal')
        ->assertDontSeeText('Completed goal');

    $this->get(route('goals.index', ['filter' => 'completed']))
        ->assertSeeText('Completed goal')
        ->assertDontSeeText('Overdue active goal');
});
