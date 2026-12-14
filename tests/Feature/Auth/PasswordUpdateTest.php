<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('password can be updated', function () {
    $user = User::factory()->create();
    $newPassword = 'SecureUpdatedPassword2026!';

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'password',
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertTrue(Hash::check($newPassword, $user->refresh()->password));
});

test('correct password must be provided to update password', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'wrong-password',
            'password' => 'SecureUpdatedPassword2026!',
            'password_confirmation' => 'SecureUpdatedPassword2026!',
        ]);

    $response
        ->assertSessionHasErrorsIn('updatePassword', 'current_password')
        ->assertRedirect('/profile');
});

test('the current password cannot be reused', function () {
    $password = 'SecureCurrentPassword2026!';
    $user = User::factory()->create(['password' => $password]);

    $this->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => $password,
            'password' => $password,
            'password_confirmation' => $password,
        ])
        ->assertSessionHasErrorsIn('updatePassword', 'password')
        ->assertRedirect('/profile');

    $this->assertDatabaseCount('password_histories', 0);
    expect(Hash::check($password, $user->refresh()->password))->toBeTrue();
});

test('a previous password cannot be reused', function () {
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

    $this->actingAs($user->refresh())
        ->from('/profile')
        ->put('/password', [
            'current_password' => $currentPassword,
            'password' => $previousPassword,
            'password_confirmation' => $previousPassword,
        ])
        ->assertSessionHasErrorsIn('updatePassword', 'password')
        ->assertRedirect('/profile');

    expect(Hash::check($currentPassword, $user->refresh()->password))->toBeTrue();
    $this->assertDatabaseCount('password_histories', 1);
});

test('a successful password change archives only the previous password hash', function () {
    $previousPassword = 'SecurePreviousPassword2026!';
    $newPassword = 'SecureUpdatedPassword2026!';
    $user = User::factory()->create(['password' => $previousPassword]);

    $this->actingAs($user)
        ->put('/password', [
            'current_password' => $previousPassword,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ])
        ->assertSessionHasNoErrors();

    $storedHash = DB::table('password_histories')
        ->where('user_id', $user->id)
        ->value('password');

    expect($storedHash)->not->toBe($previousPassword);
    expect(Hash::isHashed($storedHash))->toBeTrue();
    expect(Hash::check($previousPassword, $storedHash))->toBeTrue();
    expect(Hash::check($newPassword, $storedHash))->toBeFalse();
});

test('only the five most recent previous password hashes are retained', function () {
    $passwords = [];

    for ($index = 0; $index <= 6; $index++) {
        $passwords[] = 'SecureHistoryPassword'.$index.'2026!';
    }

    $user = User::factory()->create(['password' => $passwords[0]]);

    for ($index = 1; $index < count($passwords); $index++) {
        $this->actingAs($user->refresh())
            ->put('/password', [
                'current_password' => $passwords[$index - 1],
                'password' => $passwords[$index],
                'password_confirmation' => $passwords[$index],
            ])
            ->assertSessionHasNoErrors();
    }

    $history = DB::table('password_histories')
        ->where('user_id', $user->id)
        ->orderBy('id')
        ->pluck('password');

    expect($history)->toHaveCount(5);
    expect($history->contains(fn (string $hash): bool => Hash::check($passwords[0], $hash)))->toBeFalse();

    foreach (array_slice($passwords, 1, 5) as $retainedPassword) {
        expect($history->contains(fn (string $hash): bool => Hash::check($retainedPassword, $hash)))->toBeTrue();
    }
});

test('a failed password change leaves existing history unchanged', function () {
    $initialPassword = 'SecureInitialPassword2026!';
    $currentPassword = 'SecureCurrentPassword2026!';
    $user = User::factory()->create(['password' => $initialPassword]);

    $this->actingAs($user)
        ->put('/password', [
            'current_password' => $initialPassword,
            'password' => $currentPassword,
            'password_confirmation' => $currentPassword,
        ])
        ->assertSessionHasNoErrors();

    $historyBefore = DB::table('password_histories')
        ->where('user_id', $user->id)
        ->value('password');

    $this->actingAs($user->refresh())
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'WrongCurrentPassword2026!',
            'password' => 'SecureAnotherPassword2026!',
            'password_confirmation' => 'SecureAnotherPassword2026!',
        ])
        ->assertSessionHasErrorsIn('updatePassword', 'current_password')
        ->assertRedirect('/profile');

    expect(DB::table('password_histories')->where('user_id', $user->id)->value('password'))
        ->toBe($historyBefore);
    expect(Hash::check($currentPassword, $user->refresh()->password))->toBeTrue();
});
