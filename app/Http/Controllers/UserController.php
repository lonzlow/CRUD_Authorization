<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * Display a listing of users (Admin only)
     */
    public function index()
    {
        Gate::authorize('manage-users');

        $users = User::orderBy('created_at', 'desc')->get();

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for editing user role
     */
    public function edit(User $user)
    {
        Gate::authorize('manage-users');

        $roles = ['admin', 'doctor', 'owner', 'guest'];

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update user role
     */
    public function update(Request $request, User $user)
    {
        Gate::authorize('manage-users');

        $validated = $request->validate([
            'role' => 'required|in:admin,doctor,owner,guest',
        ]);

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User role updated successfully!');
    }
}
