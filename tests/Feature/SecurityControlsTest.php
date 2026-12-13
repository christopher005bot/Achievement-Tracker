<?php

use App\Models\User;

test('security headers are present on the login page', function () {
    $response = $this->get('/login');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
});

test('content security policy is enforced', function () { 
    $response = $this->get('/login');

    $response->assertOk()
        ->assertHeader('Content-Security-Policy');

    $policy =$response->headers->get('Content-Security-Policy');

    expect($policy)
        ->toContain("default-src 'self'")
        ->toContain("script-src 'self'")
        ->toContain("object-src 'none'")
        ->toContain("frame-ancestors 'none'")
        ->not->toContain("'unsafe-inline'")
        ->not->toContain("'unsafe-eval'");
});

test('security headers protect authenticated pages', function (){
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Content-Security-Policy');
});

test('registration rejects passwords shorter than 15 characters', function(){
    $response = $this->post('/register', [
        'name' => 'Security Test User',
        'email' => 'security@example.com',
        'password' => 'Short123!',
        'password_confirmation' => 'Short123!',
    ]);

    $response->assertSessionHasErrors('password');

    $this->assertGuest();

    $this->assertDatabaseMissing('users', [
        'email' => 'security@example.com'
    ]);
});

test('users cannot reuse their current password', function(){
    $user = User::factory()->create([
        'password' => 'SecureCurrentPassword2026!',
    ]);

    $response = $this->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'SecureCurrentPassword2026!',
            'password' => 'SecureCurrentPassword2026!',
            'password_confirmation' => 'SecureCurrentPassword2026!',
        ]);

        $response->assertSessionHasErrorsIn('updatePassword', 'password')
            ->assertRedirect('/profile');

        $this->assertDatabaseMissing('password_histories', [
            'user_id' => $user->id,
        ]);
});

test('users cannot reuse a previous password', function(){
    $user = User::factory()->create([
        'password' => 'SecureOrignalPassword2026!'
    ]);

    $this->actingAs($user)
        ->from('/profile')
        ->put('/password',[
            'current_password' => 'SecureOrignalPassword2026!',
            'password' => 'SecureChangedPassword2026!',
            'password_confirmation' => 'SecureChangedPassword2026!',
        ])
        ->assertSessionHasNoErrors();

    $response = $this->put('/password',[
        'current_password' => 'SecureChangedPassword2026!',
        'password' => 'SecureOrignalPassword2026!',
        'password_confirmation' => 'SecureOrignalPassword2026!',
    ]);

    $response->assertSessionHasErrorsIn('updatePassword', 'password');

    expect(\Illuminate\Support\Facades\Hash::check(
        'SecureChangedPassword2026!',
        $user->refresh()->password 
    ))->toBeTrue();

    $this->assertDatabaseCount('password_histories', 1);
});

test('login attempts are rate limited', function(){
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++){
        $this->post('/login',[
            'email' => $user->email,
            'password' => 'incorrect-password',
        ])->assertSessionHasErrors('email');
    }

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('session identifier changes after successful login', function (){
    $user =User::factory()->create();

    $this->withSession(['security_test' => true]);

    $oldSessionId = session()->getId();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertSessionHasNoErrors();

    $this->assertAuthenticatedAs($user);

    expect(session()->getId())->not->toBe($oldSessionId);
});

test('logout invalidates the authenticated session', function (){
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession(['security_test' => true]);

    $oldSessionId = session()->getId();

    $this->post('/logout')->assertRedirect('/');

    $this->assertGuest();

    expect(session()->getId())->not->toBe($oldSessionId);

    expect(session()->has('security_test'))->toBeFalse();

    $this->get('/dashboard')
        ->assertRedirect(route('login'));
});