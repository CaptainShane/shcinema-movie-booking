@extends('layouts.app')

@section('title', 'Sign In · SHCinema Auth')

@section('header')
    <div>
        <h1>Authentication · Sign In</h1>
        <p>Customized Laravel Jetstream Login Form with Role-Based Access Control (Admin, Employee, Customer)</p>
    </div>
@endsection

@section('content')
<div style="max-width: 520px; margin: 12px auto;">
    <div class="card">
        <div class="card-header">
            <h2>Sign In to SHCinema</h2>
            <span class="badge badge-admin">Laravel Auth</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@shcinema.com') }}" required autofocus class="form-control" placeholder="name@shcinema.com">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" value="password123" required class="form-control" placeholder="••••••••">
                </div>

                <div class="form-group" style="display: flex; align-items: center; justify-content: space-between;">
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #cbd5e1; cursor: pointer;">
                        <input type="checkbox" name="remember" checked>
                        <span>Remember my session</span>
                    </label>
                    <a href="{{ route('register') }}" style="font-size: 13px; color: #fb7185; text-decoration: none;">Need an account? Register →</a>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 11px; font-size: 14px;">
                    Sign In to Portal
                </button>
            </form>

            <!-- Demo Role Quick-Fill Section -->
            <div style="margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--border);">
                <div style="font-size: 12px; color: var(--muted); margin-bottom: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em;">
                    Quick-Fill Pre-Seeded Role Accounts (Password: <code>password123</code>)
                </div>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="fillLogin('admin@shcinema.com')">
                        🛡️ Admin
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="fillLogin('employee@shcinema.com')">
                        🎟️ Employee
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="fillLogin('customer@shcinema.com')">
                        🍿 Customer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function fillLogin(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password123';
    }
</script>
@endsection
