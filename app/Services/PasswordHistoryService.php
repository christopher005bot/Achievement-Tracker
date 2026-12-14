<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use LogicException;

class PasswordHistoryService
{
    private const HISTORY_LIMIT = 5;

    public function ensurePasswordHasNotBeenUsed(User $user, string $password): void
    {
        if (Hash::check($password, $user->getAuthPassword())) {
            throw ValidationException::withMessages([
                'password' => 'You cannot reuse your current password.',
            ]);
        }

        $previousPasswords = DB::table('password_histories')
            ->where('user_id', $user->getKey())
            ->orderByDesc('id')
            ->limit(self::HISTORY_LIMIT)
            ->pluck('password');

        foreach ($previousPasswords as $previousPassword) {
            if (Hash::check($password, $previousPassword)) {
                throw ValidationException::withMessages([
                    'password' => 'You cannot reuse any of your previous five passwords.',
                ]);
            }
        }
    }

    public function archiveCurrentPassword(User $user): void
    {
        $passwordHash = $user->getAuthPassword();

        if (! Hash::isHashed($passwordHash)) {
            throw new LogicException('Cannot archive an unhashed user password.');
        }

        DB::table('password_histories')->insert([
            'user_id' => $user->getKey(),
            'password' => $passwordHash,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $retainedIds = DB::table('password_histories')
            ->where('user_id', $user->getKey())
            ->orderByDesc('id')
            ->limit(self::HISTORY_LIMIT)
            ->pluck('id');

        DB::table('password_histories')
            ->where('user_id', $user->getKey())
            ->whereNotIn('id', $retainedIds)
            ->delete();
    }
}
