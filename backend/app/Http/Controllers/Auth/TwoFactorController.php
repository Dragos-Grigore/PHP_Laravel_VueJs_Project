<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorController extends Controller
{
    public function index(): Response
    {
        // Display the Two-Factor Authentication page
        return Inertia::render('Auth/TwoFactor');
    }

public function verify(
    Request $request,
    TwoFactorService $twoFactorService
) {
    // Validate the verification code format
    $request->validate([
        'code' => ['required', 'digits:6'],
    ]);

    $user = auth()->user();

    // Redirect to login if the session has expired
    if (!$user) {
        return redirect()->route('login');
    }

    // Verify the submitted code
    if (!$twoFactorService->verify($user, $request->code)) {

        return back()->withErrors([
            'code' => 'Invalid or expired code.',
        ]);

    }

    // Mark the user as successfully verified
    session([
        'two_factor_passed' => true,
    ]);

    return redirect()->route('dashboard');
}
}