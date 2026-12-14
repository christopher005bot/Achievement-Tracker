<?php

use App\Models\User;

beforeEach(function () {
    app()->detectEnvironment(fn () => 'local');
});

test('SQL injection lab requires authentication', function () {
    $this->get(route('lab.sql-injection'))
        ->assertRedirect(route('login'));
});

test('normal lab searches work in both vulnerable and secure implementations', function () {
    $user = User::factory()->create();
    $user->achievements()->create([
        'title' => 'Cybersecurity course completed',
        'category' => 'Learning',
        'description' => 'Harmless test record.',
    ]);
    $user->achievements()->create([
        'title' => 'Community cleanup',
        'category' => 'Community',
    ]);

    $this->actingAs($user)
        ->get(route('lab.sql-injection', ['q' => 'Cybersecurity']))
        ->assertOk()
        ->assertSeeText('Cybersecurity course completed')
        ->assertViewHas('vulnerableResults', function ($results) {
            return $results->count() === 1;
        })
        ->assertViewHas('secureResults', function ($results) {
            return $results->count() === 1;
        });
});

test('SQL injection changes only the vulnerable query behavior', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $user->achievements()->create([
        'title' => 'First private test achievement',
        'category' => 'Test',
    ]);
    $user->achievements()->create([
        'title' => 'Second private test achievement',
        'category' => 'Test',
    ]);
    $otherUser->achievements()->create([
        'title' => 'Other account test achievement',
        'category' => 'Test',
    ]);

    $payload = "%' OR 1=1 -- ";

    $this->actingAs($user)
        ->get(route('lab.sql-injection', ['q' => $payload]))
        ->assertOk()
        ->assertViewHas('search', "%' OR 1=1 --")
        ->assertViewHas('vulnerableResults', function ($results) {
            return $results->pluck('title')->sort()->values()->all() === [
                'First private test achievement',
                'Second private test achievement',
            ];
        })
        ->assertViewHas('secureResults', function ($results) {
            return $results->isEmpty();
        })
        ->assertDontSeeText('Other account test achievement');

    $this->assertDatabaseMissing('achievements', [
        'title' => $payload,
    ]);
});

test('SQL errors show a generic message without exposing database details', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('lab.sql-injection', ['q' => "%' OR 1=1"]))
        ->assertOk()
        ->assertViewHas('vulnerableError', function ($error) {
            return $error === 'The vulnerable query could not be completed. Try a different harmless search.';
        })
        ->assertSeeText('The vulnerable query could not be completed.')
        ->assertDontSeeText('SQLSTATE')
        ->assertDontSeeText('syntax error');
});

test('SQL injection lab is unavailable outside the local environment', function () {
    $user = User::factory()->create();

    app()->detectEnvironment(fn () => 'production');

    $this->actingAs($user)
        ->get(route('lab.sql-injection'))
        ->assertNotFound();
});

test('SQL injection lab is unavailable to non-loopback clients', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withServerVariables(['REMOTE_ADDR' => '192.0.2.1'])
        ->get(route('lab.sql-injection'))
        ->assertNotFound();
});

test('SQL injection lab validates the search length', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('lab.sql-injection', ['q' => str_repeat('a', 201)]))
        ->assertSessionHasErrors('q');
});
