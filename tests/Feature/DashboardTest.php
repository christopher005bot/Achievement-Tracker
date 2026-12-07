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
        ->assertSeeText('Goal tracking isn’t set up yet');
});

test('dashboard displays empty states when the user has no achievements', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('Your next milestone starts here')
        ->assertSeeText('Your goals will live here');
});

test('guests are redirected away from the dashboard', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});
