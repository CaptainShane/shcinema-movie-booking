@extends('layouts.app')

@section('title', 'Register Account · SHCinema Auth')

@section('header')
    <div>
        <h1>Authentication · Create Account</h1>
        <p>Customized Laravel Jetstream Registration Form with Role Selection & Validation</p>
    </div>
@endsection

@section('content')
<div style="max-width: 560px; margin: 12px auto;">
    <div class="card">
        <div class="card-header">
            <h2>Register New SHCinema User</h2>
            <span class="badge badge-customer">New Account</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-control" placeholder="e.g. Juan Dela Cruz">
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="juandelacruz@shcinema.com">
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">Assigned Account Role (RBAC Tier)</label>
                    <select id="role" name="role" class="form-control">
                        <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer (Book Tickets & View Schedules)</option>
                        <option value="employee" {{ old('role') === 'employee' ? 'selected' : '' }}>Employee (Manage Movies, Showtimes & Approve Bookings)</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator (Full System Control, Users & Audit Logs)</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group">
                        <label for="password" class="form-label">Password (min 8 chars)</label>
                        <input id="password" type="password" name="password" required class="form-control" placeholder="••••••••">
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control" placeholder="••••••••">
                    </div>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #cbd5e1; cursor: pointer;">
                        <input type="checkbox" name="terms" required checked>
                        <span>I agree to the SHCinema Terms of Service and Privacy Policy</span>
                    </label>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 18px;">
                    <a href="{{ route('login') }}" style="font-size: 13px; color: #94a3b8; text-decoration: none;">← Already registered? Sign In</a>
                    <button type="submit" class="btn btn-primary" style="padding: 10px 22px;">
                        Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

