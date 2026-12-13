<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\PasswordHistoryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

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

        DB::transaction(function () use ($request, $validated, $passwordHistory){
            $user = $request->user();
            abort_if($user === null, 401);

            try {
                $passwordHistory->validatePassword($user, $validated['password']);
            }   catch (ValidationException $exception){
                        throw $exception->errorBag('updatePassword');
            }

            $passwordHistory->archivePassword($user);

            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        });

        return back()->with('status', 'password-updated');
    }
}
