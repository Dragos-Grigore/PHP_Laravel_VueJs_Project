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

            // Apply search filter only if a search term is provided
            ->when(
                $request->search,
                fn ($query) =>
                    $query->where('name', 'ilike', '%' . $request->search . '%')
                          ->orWhere('email', 'ilike', '%' . $request->search . '%')
            )

            // Show newest registered users first
            ->orderBy('created_at', 'desc')

            // Display 10 users per page
            ->paginate(10)

            // Keep search query when navigating between pages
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
        // Prevent administrators from deleting their own account
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Remove the selected user from the database
        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }
}