@extends('layouts.app')

@section('title', 'User Profile · Customized Laravel Jetstream')

@section('header')
    <div>
        <h1>Account Settings & Customized Jetstream Profile</h1>
        <p>Manage profile metadata, RBAC role permissions, password security, and active session status</p>
    </div>
    <div>
        <span class="badge badge-{{ $user->role ?? 'admin' }}">Current Role: {{ strtoupper($user->role ?? 'admin') }}</span>
    </div>
@endsection

@section('content')
<div style="display: grid; gap: 24px;">
    <!-- Section 1: Profile Information -->
    <div class="grid-2">
        <div>
            <h3 style="font-size: 16px; font-weight: 600;">Profile Information</h3>
            <p style="font-size: 13px; color: var(--muted); margin-top: 4px;">
                Update your account's profile details, email address, and customized SHCinema RBAC role assignment.
            </p>
        </div>
        <div class="card">
            <div class="card-header">
                <h3>Jetstream Profile Details</h3>
                <span class="mono">USER_ID #{{ $user->user_id ?? 1 }}</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->user_id ?? 1 }}">

                    <div class="form-group">
                        <label class="form-label" for="name">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? 'System Admin') }}" required class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? 'admin@moviebooking.com') }}" required class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="role">Application Role (Jetstream RBAC Customization)</label>
                        <select id="role" name="role" class="form-control">
                            @foreach (['admin' => 'Administrator (All Modules + Users & Audit Logs)', 'employee' => 'Employee (Movies, Theaters, Showtimes, Bookings)', 'customer' => 'Customer (Movie Catalog & Seat Reservation)'] as $val => $label)
                                <option value="{{ $val }}" {{ ($user->role ?? 'admin') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary">Save Profile Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Section 2: Update Password -->
    <div class="grid-2">
        <div>
            <h3 style="font-size: 16px; font-weight: 600;">Update Password</h3>
            <p style="font-size: 13px; color: var(--muted); margin-top: 4px;">
                Ensure your account is using a long, random password to stay secure.
            </p>
        </div>
        <div class="card">
            <div class="card-header">
                <h3>Security & Password</h3>
                <span class="badge badge-approved">Bcrypt Hashed</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->user_id ?? 1 }}">

                    <div class="form-group">
                        <label class="form-label" for="current_password">Current Password</label>
                        <input id="current_password" type="password" name="current_password" required class="form-control" placeholder="••••••••">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label" for="new_password">New Password</label>
                            <input id="new_password" type="password" name="password" required class="form-control" placeholder="••••••••">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control" placeholder="••••••••">
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

