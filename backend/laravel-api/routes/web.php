<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Role-Based Access Control (RBAC):
| - Public: Homepage Catalog, Login, Registration
| - Authenticated (All Roles): Profile, Customer Reservations
| - Staff (Admin & Employee): Dashboard, Movies CRUD/Soft Delete/Joined, Theaters, Showtimes, Bookings
| - Admin Only: User Management, System Audit Logs, Database Tables Overview
*/

// Public Routes (Accessible to Guests and All Users)
Route::get('/', [MovieController::class, 'customerIndex'])->name('home');
Route::get('/movies/customer', [MovieController::class, 'customerIndex'])->name('movies.customer');

// Authentication Routes (Login, Registration, Google OAuth & Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Authenticated Routes (All Logged-In Users: Admin, Employee, Customer)
Route::middleware(['auth'])->group(function () {
    // User Profile & Password Management
    Route::get('/user/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/user/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/user/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Customer Reservations Portal
    Route::get('/my-bookings', [ModuleController::class, 'myBookings'])->name('my.bookings');
    Route::post('/my-bookings', [ModuleController::class, 'storeCustomerBooking'])->name('my.bookings.store');
});

// Staff Routes (Admin & Employee)
Route::middleware(['auth', 'role:admin,employee'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Movies Module (Active, Archived, Joined, Create, Search, Image Upload, Soft Delete & Restore)
    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/movies/archived', [MovieController::class, 'archived'])->name('movies.archived');
    Route::get('/movies/joined', [MovieController::class, 'joined'])->name('movies.joined');
    Route::get('/movies/create', [MovieController::class, 'create'])->name('movies.create');
    Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');
    Route::get('/movies/get', [MovieController::class, 'getMovies'])->name('movies.get');
    Route::post('/movies/{id}/restore', [MovieController::class, 'restore'])->name('movies.restore');
    Route::get('/movies/{id}', [MovieController::class, 'show'])->name('movies.show');
    Route::put('/movies/{id}', [MovieController::class, 'update'])->name('movies.update');
    Route::delete('/movies/{id}', [MovieController::class, 'destroy'])->name('movies.destroy');

    // Theaters, Showtimes & Bookings Management
    Route::get('/theaters', [ModuleController::class, 'theaters'])->name('theaters.index');
    Route::post('/theaters', [ModuleController::class, 'storeTheater'])->name('theaters.store');

    Route::get('/showtimes', [ModuleController::class, 'showtimes'])->name('showtimes.index');
    Route::post('/showtimes', [ModuleController::class, 'storeShowtime'])->name('showtimes.store');

    Route::get('/bookings', [ModuleController::class, 'bookings'])->name('bookings.index');
    Route::post('/bookings', [ModuleController::class, 'storeBooking'])->name('bookings.store');
    Route::post('/bookings/{id}/status', [ModuleController::class, 'updateBookingStatus'])->name('bookings.status');
});

// Admin-Only Routes (Users Management, Audit Logs & Database Schema Viewer)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::post('/admin/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.role');
    Route::get('/admin/logs', [AdminController::class, 'logs'])->name('admin.logs');

    Route::get('/tables', function () {
        $tables = ['users', 'movies', 'theaters', 'seats', 'showtimes', 'bookings', 'booking_seats', 'logs'];
        $hidden = ['password', 'remember_token'];

        $data = [];
        foreach ($tables as $table) {
            $columns = array_values(array_diff(
                Schema::getColumnListing($table),
                $hidden
            ));
            $data[$table] = [
                'columns' => $columns,
                'rows' => DB::table($table)->select($columns)->get(),
            ];
        }

        return view('tables', compact('data'));
    })->name('tables.index');
});
