<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PasswordHistoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request, PasswordHistoryService $passwordHistory): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $authenticatedUser = $request->user();
        abort_if($authenticatedUser === null, 401);

        DB::transaction(function () use ($authenticatedUser, $validated, $passwordHistory): void {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($authenticatedUser->getAuthIdentifier());

            if (! Hash::check($validated['current_password'], $user->getAuthPassword())) {
                throw ValidationException::withMessages([
                    'current_password' => 'The provided password does not match your current password.',
                ])->errorBag('updatePassword');
            }

            try {
                $passwordHistory->ensurePasswordHasNotBeenUsed($user, $validated['password']);
            } catch (ValidationException $exception) {
                throw $exception->errorBag('updatePassword');
            }

            $passwordHistory->archiveCurrentPassword($user);

            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        });

        return back()->with('status', 'password-updated');
    }
}
