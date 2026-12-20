@extends('layouts.app')

@section('title', 'User Management · Administrator')

@section('header')
    <div>
        <h1>Administrator · User & Role Management</h1>
        <p>Create user accounts and configure 3-tier Role-Based Access Control (Admin, Employee, Customer)</p>
    </div>
    <span class="badge badge-admin">Admin-Only Module</span>
@endsection

@section('content')
<div class="grid-2">
    <!-- Left: Create User Form -->
    <div class="card">
        <div class="card-header">
            <h2>Add New User Account</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" required class="form-control" placeholder="e.g. Alex Rivera">
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" required class="form-control" placeholder="alex@moviebooking.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Role Assignment</label>
                    <select name="role" class="form-control">
                        <option value="customer">Customer</option>
                        <option value="employee">Employee</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Initial Password</label>
                    <input type="password" name="password" required class="form-control" value="password123">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Create User Account</button>
            </form>
        </div>
    </div>

    <!-- Right: Users Display Table -->
    <div class="card">
        <div class="card-header">
            <h2>Registered Users ({{ $users->count() }})</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Current Role</th>
                        <th>Bookings</th>
                        <th>Change Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td class="mono">#{{ $u->user_id }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    @if (!empty($u->profile_photo))
                                        <img src="{{ asset('storage/' . $u->profile_photo) }}" alt="{{ $u->name }}" class="avatar-sm">
                                    @else
                                        <span class="avatar-initials" style="width: 28px; height: 28px; font-size: 12px;">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </span>
                                    @endif
                                    <strong>{{ $u->name }}</strong>
                                </div>
                            </td>
                            <td>{{ $u->email }}</td>
                            <td><span class="badge badge-{{ $u->role }}">{{ $u->role }}</span></td>
                            <td>{{ $u->bookings_count }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.role', $u->user_id) }}" style="display: flex; gap: 6px;">
                                    @csrf
                                    <select name="role" class="form-control" style="padding: 4px 8px; font-size: 12px; width: auto;">
                                        @foreach (['admin', 'employee', 'customer'] as $roleOption)
                                            <option value="{{ $roleOption }}" {{ $u->role === $roleOption ? 'selected' : '' }}>
                                                {{ ucfirst($roleOption) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-secondary btn-sm">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

