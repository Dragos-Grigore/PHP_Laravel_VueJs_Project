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
        return Inertia::render('Auth/TwoFactor');
    }

public function verify(
    Request $request,
    TwoFactorService $twoFactorService
) {
    $request->validate([
        'code' => ['required', 'digits:6'],
    ]);

    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    if (!$twoFactorService->verify($user, $request->code)) {

        return back()->withErrors([
            'code' => 'Invalid or expired code.',
        ]);

    }

    session([
        'two_factor_passed' => true,
    ]);

    return redirect()->route('dashboard');
}
}