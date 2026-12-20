<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Log;
use App\Models\Movie;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Theater;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display the main Administrator / Jetstream Dashboard.
     */
    public function dashboard()
    {
        $stats = [
            'movies' => Movie::count(),
            'theaters' => Theater::count(),
            'showtimes' => Showtime::count(),
            'bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'approved_bookings' => Booking::where('status', 'approved')->count(),
            'users' => User::count(),
            'logs' => Log::count(),
        ];

        $recentBookings = Booking::with(['user', 'movie', 'showtime.theater', 'seat'])
            ->latest('booking_id')
            ->take(6)
            ->get();

        $recentLogs = Log::with('user')
            ->latest('log_id')
            ->take(6)
            ->get();

        $movies = Movie::orderBy('movie_id')->get();
        $theaters = Theater::orderBy('theater_id')->get();
        $users = User::orderBy('user_id')->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentBookings',
            'recentLogs',
            'movies',
            'theaters',
            'users'
        ));
    }

    /**
     * Display the Administrator User Management page.
     */
    public function users()
    {
        $users = User::withCount('bookings')->orderBy('user_id')->get();
        return view('admin.users', compact('users'));
    }

    /**
     * Store a new user from the Administrator form.
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,employee,customer'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        Log::create([
            'user_id' => Auth::id() ?? $newUser->user_id,
            'action' => 'CREATE_USER',
            'table_name' => 'users',
            'record_id' => $newUser->user_id,
            'details' => "Admin created user {$newUser->name} ({$newUser->email}) with role '{$newUser->role}'.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.users')
            ->with('success', "User '{$newUser->name}' created successfully.");
    }

    /**
     * Update user role from Administrator panel.
     */
    public function updateUserRole(Request $request, $id)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,employee,customer'],
        ]);

        $user = User::findOrFail($id);
        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        Log::create([
            'user_id' => Auth::id() ?? $user->user_id,
            'action' => 'UPDATE_USER_ROLE',
            'table_name' => 'users',
            'record_id' => $user->user_id,
            'details' => "Changed role for {$user->email} from '{$oldRole}' to '{$user->role}'.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Updated role for {$user->name} to {$user->role}.");
    }

    /**
     * Display the Administrator Audit Logs page.
     */
    public function logs()
    {
        $logs = Log::with('user')->latest('log_id')->get();
        return view('admin.logs', compact('logs'));
    }
}

