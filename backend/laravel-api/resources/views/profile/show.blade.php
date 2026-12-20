@extends('layouts.app')

@section('title', 'Profile - SHCinema')

@section('header')
    <div style="display: flex; align-items: center; gap: 14px;">
        @if (!empty($user->profile_photo))
            <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" class="avatar-lg">
        @else
            <div class="avatar-initials" style="width: 64px; height: 64px; font-size: 22px;">
                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
            </div>
        @endif
        <div>
            <h1>Account Profile</h1>
            <p>Manage your profile photo, account details, and password</p>
        </div>
    </div>
    <div>
        <span class="badge badge-{{ $user->role ?? 'admin' }}">{{ strtoupper($user->role ?? 'admin') }}</span>
    </div>
@endsection

@section('content')
<div style="display: grid; gap: 24px;">
    <!-- Section 1: Profile Information & Photo Upload -->
    <div class="grid-2">
        <div>
            <h3 style="font-size: 16px; font-weight: 600;">Profile Information</h3>
            <p style="font-size: 13px; color: var(--muted); margin-top: 4px;">
                Upload a profile photo and update your name or email address. Your photo will appear in the navigation bar and dashboard.
            </p>
        </div>
        <div class="card">
            <div class="card-header">
                <h3>Profile Details</h3>
                <span class="mono">USER #{{ $user->user_id ?? 1 }}</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->user_id ?? 1 }}">

                    <div class="form-group">
                        <label class="form-label" for="profile_photo">Profile Photo</label>
                        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 10px;">
                            @if (!empty($user->profile_photo))
                                <img id="avatarPreview" src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" class="avatar-lg">
                            @else
                                <img id="avatarPreview" src="" alt="Preview" class="avatar-lg" style="display: none;">
                                <div id="avatarFallback" class="avatar-initials" style="width: 64px; height: 64px; font-size: 22px;">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                            <div style="flex: 1;">
                                <input id="profile_photo" type="file" name="profile_photo" accept="image/*" class="form-control" onchange="previewAvatar(event)">
                                <small style="font-size: 11.5px; color: var(--muted); display: block; margin-top: 4px;">
                                    JPG, PNG, GIF, or WEBP (Max 2MB)
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="name">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? 'System Admin') }}" required class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? 'admin@shcinema.com') }}" required class="form-control">
                    </div>

                    @if (auth()->check() && auth()->user()->isAdmin())
                    <div class="form-group">
                        <label class="form-label" for="role">Account Role</label>
                        <select id="role" name="role" class="form-control">
                            @foreach (['admin' => 'Administrator', 'employee' => 'Employee', 'customer' => 'Customer'] as $val => $label)
                                <option value="{{ $val }}" {{ ($user->role ?? 'admin') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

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
                Use a strong password with at least 8 characters to keep your account secure.
            </p>
        </div>
        <div class="card">
            <div class="card-header">
                <h3>Security & Password</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->user_id ?? 1 }}">

                    <div class="form-group">
                        <label class="form-label" for="current_password">Current Password</label>
                        <input id="current_password" type="password" name="current_password" required class="form-control" placeholder="Enter current password">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label" for="new_password">New Password</label>
                            <input id="new_password" type="password" name="password" required class="form-control" placeholder="Enter new password">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control" placeholder="Confirm new password">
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

<script>
    function previewAvatar(event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById('avatarPreview');
            const fallback = document.getElementById('avatarFallback');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            if (fallback) fallback.style.display = 'none';
        }
    }
</script>
@endsection
