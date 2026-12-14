<?php

use App\Models\User;

beforeEach(function () {
    app()->detectEnvironment(fn () => 'local');
});

test('CSRF lab requires authentication', function () {
    $this->get(route('lab.csrf'))
        ->assertRedirect(route('login'));
});

test('CSRF lab renders two forms to the same endpoint with a token only in the protected form', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('lab.csrf'))
        ->assertOk()
        ->assertSeeText('@csrf');

    $document = new DOMDocument;
    $previousErrorSetting = libxml_use_internal_errors(true);

    try {
        $loaded = $document->loadHTML($response->getContent(), LIBXML_NONET);
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);
    }

    expect($loaded)->toBeTrue();

    $xpath = new DOMXPath($document);
    $vulnerableForm = $xpath->query('//*[@id="csrf-vulnerable-form"]')->item(0);
    $protectedForm = $xpath->query('//*[@id="csrf-protected-form"]')->item(0);

    expect($vulnerableForm)->toBeInstanceOf(DOMElement::class)
        ->and($protectedForm)->toBeInstanceOf(DOMElement::class)
        ->and($vulnerableForm->getAttribute('method'))->toBe('POST')
        ->and($protectedForm->getAttribute('method'))->toBe('POST')
        ->and($vulnerableForm->getAttribute('action'))->toBe(route('lab.csrf.submit'))
        ->and($protectedForm->getAttribute('action'))->toBe(route('lab.csrf.submit'))
        ->and($xpath->query('.//input[@name="_token"]', $vulnerableForm)->length)->toBe(0)
        ->and($xpath->query('.//input[@name="_token"]', $protectedForm)->length)->toBe(1);
});

test('valid-token submission updates session state without changing application records', function () {
    $user = User::factory()->create();
    $token = str_repeat('a', 40);

    $this->actingAs($user)
        ->withSession(['_token' => $token])
        ->post(route('lab.csrf.submit'), [
            '_token' => $token,
            'source' => 'protected',
        ])
        ->assertRedirect(route('lab.csrf'))
        ->assertSessionHas('csrf_lab.accepted_submission', 'protected');

    $this->assertDatabaseCount('achievements', 0);
    $this->assertDatabaseCount('goals', 0);
});

test('CSRF lab is unavailable outside the local environment', function () {
    $user = User::factory()->create();
    $token = str_repeat('b', 40);
    app()->detectEnvironment(fn () => 'production');

    $this->actingAs($user)
        ->get(route('lab.csrf'))
        ->assertNotFound();

    $this->actingAs($user)
        ->withSession(['_token' => $token])
        ->post(route('lab.csrf.submit'), [
            '_token' => $token,
            'source' => 'protected',
        ])
        ->assertNotFound();
});

test('CSRF lab is unavailable to non-loopback clients', function () {
    $user = User::factory()->create();
    $token = str_repeat('b', 40);

    $this->actingAs($user)
        ->withServerVariables(['REMOTE_ADDR' => '192.0.2.1'])
        ->get(route('lab.csrf'))
        ->assertNotFound();

    $this->actingAs($user)
        ->withSession(['_token' => $token])
        ->withServerVariables(['REMOTE_ADDR' => '192.0.2.1'])
        ->post(route('lab.csrf.submit'), [
            '_token' => $token,
            'source' => 'protected',
        ])
        ->assertNotFound();
});

test('CSRF lab is unavailable when the default database is not SQLite', function () {
    $user = User::factory()->create();
    $token = str_repeat('b', 40);
    $connectionName = config('database.default');
    $connectionDriver = config("database.connections.{$connectionName}.driver");
    config(["database.connections.{$connectionName}.driver" => 'mysql']);

    try {
        $response = $this->actingAs($user)->get(route('lab.csrf'));
        $postResponse = $this->actingAs($user)
            ->withSession(['_token' => $token])
            ->post(route('lab.csrf.submit'), [
                '_token' => $token,
                'source' => 'protected',
            ]);
    } finally {
        config(["database.connections.{$connectionName}.driver" => $connectionDriver]);
    }

    $response->assertNotFound();
    $postResponse->assertNotFound();
});
