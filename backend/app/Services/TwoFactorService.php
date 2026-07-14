<?php

namespace App\Services;

use App\Mail\TwoFactorCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class TwoFactorService
{
    public function sendCode(User $user): void
    {
        $code = random_int(100000, 999999);

        $user->update([
            'two_factor_code' => $code,
            'two_factor_expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($user->email)
            ->send(new TwoFactorCodeMail($code));
    }

    public function verify(User $user, string $code): bool
    {
        if (
            $user->two_factor_code !== $code ||
            $user->two_factor_expires_at === null ||
            $user->two_factor_expires_at->isPast()
        ) {
            return false;
        }

        $user->update([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ]);

        return true;
    }
}