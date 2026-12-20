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

            <div style="display: flex; align-items: center; gap: 12px; margin: 18px 0;">
                <div style="flex: 1; height: 1px; background: var(--border);"></div>
                <span style="font-size: 12px; color: var(--muted);">OR</span>
                <div style="flex: 1; height: 1px; background: var(--border);"></div>
            </div>

            <a href="{{ route('auth.google') }}" class="btn" style="width: 100%; padding: 10px 14px; font-size: 14px; background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; display: inline-flex; align-items: center; justify-content: center; gap: 10px;">
                <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                <span>Sign up with Google</span>
            </a>
        </div>
    </div>
</div>
@endsection

