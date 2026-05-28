<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        // Implement if needed
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        $reviewsCount = 0; // Will implement later
        return view('admin.users.show', compact('user', 'reviewsCount'));
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        // Implement if needed
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        try {
            // Get current authenticated user ID
            $currentUserId = Auth::id();

            // Don't allow deleting yourself
            if ($user->id === $currentUserId) {
                return back()->with('error', 'You cannot delete your own account!');
            }

            $user->delete();

            return redirect()->route('admin.users.index')
                ->with('success', 'User deleted successfully.');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete user.');
        }
    }
}
