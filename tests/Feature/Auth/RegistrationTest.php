<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'SecureRegistrationPassword2026!',
        'password_confirmation' => 'SecureRegistrationPassword2026!',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('registration rejects passwords shorter than fifteen characters', function () {
    $response = $this->post('/register', [
        'name' => 'Short Password User',
        'email' => 'short-password@example.com',
        'password' => 'ShortPass123!',
        'password_confirmation' => 'ShortPass123!',
    ]);

    $response->assertSessionHasErrors('password');
    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['email' => 'short-password@example.com']);
});
