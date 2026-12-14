<?php

use App\Models\User;

test('authenticated user sees only their achievements on the dashboard', function () {
    $user = User::factory()->create(['name' => 'Taylor Learner']);
    $otherUser = User::factory()->create();

    $user->achievements()->create([
        'title' => 'Community mentor',
        'description' => 'Supported new members.',
        'category' => 'Leadership',
        'achieved_at' => '2026-11-18',
    ]);

    $otherUser->achievements()->create([
        'title' => 'Another user achievement',
        'category' => 'Personal',
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('Welcome back, Taylor Learner')
        ->assertSeeText('Community mentor')
        ->assertSeeText('Leadership')
        ->assertDontSeeText('Another user achievement')
        ->assertSeeText('Goals & progress')
        ->assertSeeText('Create a goal to start tracking your progress.');
});

test('dashboard displays empty states when the user has no achievements', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('Your next milestone starts here')
        ->assertSeeText('Your goals will live here');
});

test('dashboard shows real goal statistics and average progress', function () {
    $user = User::factory()->create();

    $user->goals()->create([
        'title' => 'Read more',
        'category' => 'Learning',
        'progress' => 25,
    ]);
    $user->goals()->create([
        'title' => 'Finish a course',
        'category' => 'Learning',
        'progress' => 100,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('Total goals')
        ->assertSeeText('Active goals')
        ->assertSeeText('Completed goals')
        ->assertSeeText('Goal completion')
        ->assertSeeText('63%')
        ->assertSeeText('Finish a course');
});

test('guests are redirected away from the dashboard', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});
