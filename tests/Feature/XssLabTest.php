<?php

use App\Models\User;

beforeEach(function () {
    app()->detectEnvironment(fn () => 'local');
});

function xssLabOutputPanels(string $html): array
{
    $document = new DOMDocument;
    $previousErrorSetting = libxml_use_internal_errors(true);

    try {
        $loaded = $document->loadHTML($html, LIBXML_NONET);
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);
    }

    if (! $loaded) {
        throw new RuntimeException('Could not parse the rendered XSS lab response.');
    }

    $xpath = new DOMXPath($document);
    $vulnerable = $xpath->query('//*[@id="xss-vulnerable-output"]')->item(0);
    $secure = $xpath->query('//*[@id="xss-secure-output"]')->item(0);

    if (! $vulnerable instanceof DOMElement || ! $secure instanceof DOMElement) {
        throw new RuntimeException('Expected XSS lab output panels were not rendered.');
    }

    return [$vulnerable, $secure, $xpath];
}

test('XSS lab requires authentication', function () {
    $this->get(route('lab.xss'))
        ->assertRedirect(route('login'));
});

test('XSS lab is unavailable outside the local environment', function () {
    $user = User::factory()->create();
    app()->detectEnvironment(fn () => 'production');

    $this->actingAs($user)
        ->get(route('lab.xss'))
        ->assertNotFound();
});

test('XSS lab is unavailable to non-loopback clients', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withServerVariables(['REMOTE_ADDR' => '192.0.2.1'])
        ->get(route('lab.xss'))
        ->assertNotFound();
});

test('XSS lab is unavailable when the default database is not SQLite', function () {
    $user = User::factory()->create();
    $connectionDriver = config('database.connections.sqlite.driver');
    config(['database.connections.sqlite.driver' => 'mysql']);

    try {
        $response = $this->actingAs($user)->get(route('lab.xss'));
    } finally {
        config(['database.connections.sqlite.driver' => $connectionDriver]);
    }

    $response->assertNotFound()
        ->assertDontSeeText('SQLSTATE');
});

test('normal text is rendered by both output implementations without being stored', function () {
    $user = User::factory()->create();
    $text = 'Harmless synthetic lab text.';

    $response = $this->actingAs($user)
        ->get(route('lab.xss', ['payload' => $text]))
        ->assertOk();

    [$vulnerable, $secure] = xssLabOutputPanels($response->getContent());

    expect(trim($vulnerable->textContent))->toBe($text)
        ->and(trim($secure->textContent))->toBe($text);

    $this->assertDatabaseCount('achievements', 0);
    $this->assertDatabaseCount('goals', 0);
});

test('vulnerable output contains the alert element while secure output escapes it', function () {
    $user = User::factory()->create();
    $payload = '<script>alert("XSS lab proof")</script>';

    $response = $this->actingAs($user)
        ->get(route('lab.xss', ['payload' => $payload]))
        ->assertOk();

    [$vulnerable, $secure, $xpath] = xssLabOutputPanels($response->getContent());
    $vulnerableScripts = $xpath->query('.//script', $vulnerable);
    $secureScripts = $xpath->query('.//script', $secure);

    expect($vulnerableScripts->length)->toBe(1)
        ->and($vulnerableScripts->item(0)?->textContent)->toBe('alert("XSS lab proof")')
        ->and(trim($secure->textContent))->toBe($payload)
        ->and($secureScripts->length)->toBe(0);
});

test('XSS lab rejects payloads longer than the configured limit', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('lab.xss', ['payload' => str_repeat('a', 501)]))
        ->assertSessionHasErrors('payload');
});
