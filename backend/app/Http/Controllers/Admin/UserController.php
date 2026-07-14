<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $users = User::query()
            ->when(
                $request->search,
                fn ($query) =>
                    $query->where('name', 'ilike', '%' . $request->search . '%')
                          ->orWhere('email', 'ilike', '%' . $request->search . '%')
            )
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => [
                'search' => $request->search,
            ],
        ]);
    }
    public function destroy(User $user)
{
    if ($user->id === auth()->id()) {
        return back()->with('error', 'You cannot delete your own account.');
    }

    $user->delete();

    return back()->with('success', 'User deleted successfully.');
}
}