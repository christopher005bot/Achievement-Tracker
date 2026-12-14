<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

test('reset password link screen can be rendered', function () {
    $response = $this->get('/forgot-password');

    $response->assertStatus(200);
});

test('reset password link can be requested', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class);
});

test('reset password screen can be rendered', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
        $response = $this->get('/reset-password/'.$notification->token);

        $response->assertStatus(200);

        return true;
    });
});

test('password can be reset with valid token', function () {
    Notification::fake();

    $user = User::factory()->create();
    $newPassword = 'SecureResetPassword2026!';

    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user, $newPassword) {
        $response = $this->post('/reset-password', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('login'));

        return true;
    });

    expect(Hash::check($newPassword, $user->refresh()->password))->toBeTrue();
});

test('password reset cannot reuse a historical password', function () {
    Notification::fake();

    $previousPassword = 'SecurePreviousPassword2026!';
    $currentPassword = 'SecureCurrentPassword2026!';
    $user = User::factory()->create(['password' => $previousPassword]);

    $this->actingAs($user)
        ->put('/password', [
            'current_password' => $previousPassword,
            'password' => $currentPassword,
            'password_confirmation' => $currentPassword,
        ])
        ->assertSessionHasNoErrors();

    $this->post('/logout');
    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user, $previousPassword) {
        $response = $this->from('/reset-password/'.$notification->token)
            ->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => $previousPassword,
                'password_confirmation' => $previousPassword,
            ]);

        $response
            ->assertSessionHasErrors('password')
            ->assertRedirect('/reset-password/'.$notification->token);

        return true;
    });

    expect(Hash::check($currentPassword, $user->refresh()->password))->toBeTrue();
    $this->assertDatabaseCount('password_histories', 1);
});
