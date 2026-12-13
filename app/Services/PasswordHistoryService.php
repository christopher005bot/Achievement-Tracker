<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PasswordHistoryService
{
    public function validatePassword(User $user, string $password): void 
    {
        if (Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'You cannot reuse your current password.',
            ]);
        }

        $previousPasswords = DB::table('password_histories')
        ->where('user_id', $user->id)
        ->orderByDesc('id')
        ->limit(5)
        ->pluck('password');

        foreach ($previousPasswords as $previousPassword) {
            if (Hash::check($password, $previousPassword)){
                throw ValidationException::withMessages([
                    'password' => 'You cannot reuse any of your previous five passwords.',
                ]);
            }
        }
    }

    public function archivePassword(User $user): void 
    {
        DB::table('password_histories')->insert([
            'user_id' => $user->id,
            'password' => $user->password,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $retainedIds = DB::table('password_histories')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(5)
            ->pluck('id');

        DB::table('password_histories')
            ->where('user_id', $user->id)
            ->whereNotIn('id', $retainedIds)
            ->delete();
    }
}
