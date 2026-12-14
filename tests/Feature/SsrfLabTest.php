<?php

use App\Models\User;
use App\Services\SsrfLabHttpClient;
use Illuminate\Http\Client\StrayRequestException;

beforeEach(function () {
    app()->detectEnvironment(fn () => 'local');
});

test('SSRF lab requires authentication', function () {
    $this->get(route('lab.ssrf'))
        ->assertRedirect(route('login'));
});

test('vulnerable path records a request to the fixed unapproved mock destination', function () {
    $user = User::factory()->create();
    $token = str_repeat('c', 40);

    $this->actingAs($user)
        ->withSession(['_token' => $token])
        ->post(route('lab.ssrf.compare'), [
            '_token' => $token,
            'destination' => 'unapproved',
        ])
        ->assertOk()
        ->assertViewHas('vulnerableResult', function ($result) {
            return $result['destination'] === SsrfLabHttpClient::UNAPPROVED_MOCK_URL
                && $result['request_urls'] === [SsrfLabHttpClient::UNAPPROVED_MOCK_URL]
                && $result['status'] === 200
                && $result['body']['source'] === 'unapproved-mock';
        })
        ->assertViewHas('secureResult', fn ($result) => $result === null)
        ->assertViewHas('secureRequestUrls', []);
});

test('secure path accepts the explicitly approved mock destination', function () {
    $user = User::factory()->create();
    $token = str_repeat('c', 40);

    $this->actingAs($user)
        ->withSession(['_token' => $token])
        ->post(route('lab.ssrf.compare'), [
            '_token' => $token,
            'destination' => 'approved',
        ])
        ->assertOk()
        ->assertViewHas('secureResult', function ($result) {
            return $result['destination'] === SsrfLabHttpClient::APPROVED_MOCK_URL
                && $result['request_urls'] === [SsrfLabHttpClient::APPROVED_MOCK_URL]
                && $result['status'] === 200
                && $result['body']['source'] === 'approved-mock';
        })
        ->assertViewHas('secureRequestUrls', [SsrfLabHttpClient::APPROVED_MOCK_URL])
        ->assertSeeText('Approved by the destination allowlist');
});

test('secure path rejects the unapproved destination before recording a request', function () {
    $user = User::factory()->create();
    $token = str_repeat('c', 40);

    $this->actingAs($user)
        ->withSession(['_token' => $token])
        ->post(route('lab.ssrf.compare'), [
            '_token' => $token,
            'destination' => 'unapproved',
        ])
        ->assertOk()
        ->assertViewHas('secureResult', fn ($result) => $result === null)
        ->assertViewHas('secureRequestUrls', [])
        ->assertSeeText('Rejected by the destination allowlist before making a request.');
});

test('unmatched mock destinations are blocked before any network request', function () {
    expect(fn () => app(SsrfLabHttpClient::class)->fetch(
        'https://unexpected-ssrf-mock.test:8443/synthetic/status'
    ))->toThrow(StrayRequestException::class);
});

test('SSRF route rejects URL input instead of accepting arbitrary destinations', function () {
    $user = User::factory()->create();
    $token = str_repeat('c', 40);

    $this->actingAs($user)
        ->withSession(['_token' => $token])
        ->post(route('lab.ssrf.compare'), [
            '_token' => $token,
            'destination' => SsrfLabHttpClient::UNAPPROVED_MOCK_URL,
        ])
        ->assertSessionHasErrors('destination');
});

test('mock client does not follow redirects to another destination', function () {
    $result = app(SsrfLabHttpClient::class)->fetch(SsrfLabHttpClient::REDIRECT_TEST_MOCK_URL);

    expect($result['status'])->toBe(302)
        ->and($result['request_urls'])->toBe([SsrfLabHttpClient::REDIRECT_TEST_MOCK_URL]);
});

test('SSRF lab is unavailable outside the local environment', function () {
    $user = User::factory()->create();
    app()->detectEnvironment(fn () => 'production');

    $this->actingAs($user)
        ->get(route('lab.ssrf'))
        ->assertNotFound();
});

test('SSRF lab is unavailable to non-loopback clients', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withServerVariables(['REMOTE_ADDR' => '192.0.2.1'])
        ->get(route('lab.ssrf'))
        ->assertNotFound();
});

test('SSRF lab is unavailable when the default database is not SQLite', function () {
    $user = User::factory()->create();
    $connectionName = config('database.default');
    $connectionDriver = config("database.connections.{$connectionName}.driver");
    config(["database.connections.{$connectionName}.driver" => 'mysql']);

    try {
        $response = $this->actingAs($user)->get(route('lab.ssrf'));
    } finally {
        config(["database.connections.{$connectionName}.driver" => $connectionDriver]);
    }

    $response->assertNotFound();
});
