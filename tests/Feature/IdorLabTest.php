<?php

use App\Models\User;

beforeEach(function () {
    app()->detectEnvironment(fn () => 'local');
});

test('IDOR lab and secure endpoint require authentication', function () {
    $this->get(route('lab.idor'))
        ->assertRedirect(route('login'));

    $this->get(route('lab.idor.secure', ['recordId' => 202]))
        ->assertRedirect(route('login'));
});

test('vulnerable lookup exposes only the fixed synthetic User B record while secure comparison returns 404', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('lab.idor', ['record_id' => 202]))
        ->assertOk()
        ->assertViewHas('syntheticUserA', fn ($identity) => $identity['name'] === 'User A')
        ->assertViewHas('vulnerableRecord', fn ($record) => $record['owner_name'] === 'User B')
        ->assertViewHas('secureRecord', fn ($record) => $record === null)
        ->assertViewHas('secureStatus', 404)
        ->assertSeeText('Synthetic User B achievement')
        ->assertSeeText('404 Not Found');

    $this->assertDatabaseCount('achievements', 0);
    $this->assertDatabaseCount('goals', 0);
});

test('secure lookup returns only the synthetic record owned by User A', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('lab.idor.secure', ['recordId' => 101]))
        ->assertOk()
        ->assertJsonPath('record.owner_name', 'User A')
        ->assertJsonPath('record.title', 'Synthetic User A achievement');
});

test('secure lookup returns an actual 404 for User B synthetic record', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('lab.idor.secure', ['recordId' => 202]))
        ->assertNotFound();
});

test('unknown synthetic IDs return 404 from the secure endpoint and no record in the comparison', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('lab.idor', ['record_id' => 999]))
        ->assertOk()
        ->assertViewHas('vulnerableRecord', fn ($record) => $record === null)
        ->assertViewHas('secureRecord', fn ($record) => $record === null)
        ->assertViewHas('secureStatus', 404)
        ->assertSeeText('No synthetic record exists for ID 999.');

    $this->actingAs($user)
        ->get(route('lab.idor.secure', ['recordId' => 999]))
        ->assertNotFound();
});

test('IDOR lab rejects invalid IDs', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('lab.idor', ['record_id' => 0]))
        ->assertSessionHasErrors('record_id');

    $this->actingAs($user)
        ->get('/lab/idor/secure/not-a-number')
        ->assertNotFound();
});

test('IDOR lab is unavailable outside the local environment', function () {
    $user = User::factory()->create();
    app()->detectEnvironment(fn () => 'production');

    $this->actingAs($user)
        ->get(route('lab.idor'))
        ->assertNotFound();
});

test('IDOR lab is unavailable to non-loopback clients', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withServerVariables(['REMOTE_ADDR' => '192.0.2.1'])
        ->get(route('lab.idor'))
        ->assertNotFound();
});

test('IDOR lab is unavailable when the default database is not SQLite', function () {
    $user = User::factory()->create();
    $connectionName = config('database.default');
    $connectionDriver = config("database.connections.{$connectionName}.driver");
    config(["database.connections.{$connectionName}.driver" => 'mysql']);

    try {
        $response = $this->actingAs($user)->get(route('lab.idor'));
    } finally {
        config(["database.connections.{$connectionName}.driver" => $connectionDriver]);
    }

    $response->assertNotFound();
});
