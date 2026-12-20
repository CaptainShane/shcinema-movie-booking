<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the customized Jetstream user profile view.
     */
    public function show()
    {
        $user = Auth::user() ?? User::first();
        return view('profile.show', compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user() ?? User::findOrFail($request->input('user_id', 1));

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->user_id, 'user_id'),
            ],
            'role' => ['nullable', 'in:admin,employee,customer'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'] ?? $user->role,
        ]);

        Log::create([
            'user_id' => $user->user_id,
            'action' => 'UPDATE_PROFILE',
            'table_name' => 'users',
            'record_id' => $user->user_id,
            'details' => "Updated profile information for {$user->email}.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Profile information updated successfully.');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user() ?? User::findOrFail($request->input('user_id', 1));

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'The provided password does not match your current password.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        Log::create([
            'user_id' => $user->user_id,
            'action' => 'UPDATE_PASSWORD',
            'table_name' => 'users',
            'record_id' => $user->user_id,
            'details' => "Password updated for user {$user->email}.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}

