<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the login form view.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();

            Log::create([
                'user_id' => $user->user_id,
                'action' => 'USER_LOGIN',
                'table_name' => 'users',
                'record_id' => $user->user_id,
                'details' => "User {$user->email} ({$user->role}) signed in.",
                'ip_address' => $request->ip(),
            ]);

            $targetRoute = $user->isCustomer() ? route('movies.customer') : route('dashboard');

            return redirect()->intended($targetRoute)
                ->with('success', "Welcome back, {$user->name}!");
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the registration form view.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['nullable', 'in:customer,employee,admin'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'] ?? 'customer',
            'password' => Hash::make($validated['password']),
        ]);

        Log::create([
            'user_id' => $user->user_id,
            'action' => 'USER_REGISTERED',
            'table_name' => 'users',
            'record_id' => $user->user_id,
            'details' => "New user registered: {$user->name} ({$user->email}) with role '{$user->role}'.",
            'ip_address' => $request->ip(),
        ]);

        Auth::login($user);

        $targetRoute = $user->isCustomer() ? route('movies.customer') : route('dashboard');

        return redirect($targetRoute)
            ->with('success', 'Account registered and signed in successfully!');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            Log::create([
                'user_id' => $user->user_id,
                'action' => 'USER_LOGOUT',
                'table_name' => 'users',
                'record_id' => $user->user_id,
                'details' => "User {$user->email} logged out.",
                'ip_address' => $request->ip(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been signed out.');
    }
}

