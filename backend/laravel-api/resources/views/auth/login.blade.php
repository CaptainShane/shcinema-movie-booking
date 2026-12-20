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
                <span>Continue with Google</span>
            </a>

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
