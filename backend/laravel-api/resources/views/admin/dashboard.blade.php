@extends('layouts.app')

@section('title', 'Administrator Dashboard · SHCinema')

@section('header')
    <div style="display: flex; align-items: center; gap: 14px;">
        @if (auth()->check() && !empty(auth()->user()->profile_photo))
            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="{{ auth()->user()->name }}" class="avatar-lg" style="width: 52px; height: 52px;">
        @elseif (auth()->check())
            <div class="avatar-initials" style="width: 52px; height: 52px; font-size: 20px;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        @endif
        <div>
            <h1>Dashboard</h1>
            <p>Welcome back, {{ auth()->user()->name ?? 'Administrator' }} &mdash; manage movies, theaters, showtimes, and reservations</p>
        </div>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('profile.show') }}" class="btn btn-secondary btn-sm">Edit Profile Photo</a>
        <a href="{{ route('movies.index') }}" class="btn btn-secondary btn-sm">Movies</a>
        <a href="{{ route('bookings.index') }}" class="btn btn-primary btn-sm">Manage Bookings</a>
    </div>
@endsection

@section('content')
    <!-- System Metrics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Movies</div>
            <div class="stat-value">{{ $stats['movies'] }}</div>
            <div class="stat-sub">Active in catalog</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Theater Halls</div>
            <div class="stat-value">{{ $stats['theaters'] }}</div>
            <div class="stat-sub">Configured auditoriums</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Scheduled Showtimes</div>
            <div class="stat-value">{{ $stats['showtimes'] }}</div>
            <div class="stat-sub">Upcoming screenings</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Bookings</div>
            <div class="stat-value">{{ $stats['bookings'] }}</div>
            <div class="stat-sub">{{ $stats['pending_bookings'] }} pending · {{ $stats['approved_bookings'] }} approved</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Registered Users</div>
            <div class="stat-value">{{ $stats['users'] }}</div>
            <div class="stat-sub">Admin, Employee, Customer</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Audit Log Entries</div>
            <div class="stat-value">{{ $stats['logs'] }}</div>
            <div class="stat-sub">Tracked system events</div>
        </div>
    </div>

    <!-- Quick Administrator Action Forms + Recent Bookings Approval Table -->
    <div class="grid-2" style="margin-bottom: 24px;">
        <!-- Quick Add Movie Form -->
        <div class="card">
            <div class="card-header">
                <h2>Quick Add Movie Form</h2>
                <span class="badge badge-admin">Admin Form</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('movies.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Movie Title</label>
                        <input type="text" name="title" required class="form-control" placeholder="e.g. Dune: Part Two">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="form-group">
                            <label class="form-label">Genre</label>
                            <input type="text" name="genre" required class="form-control" placeholder="Sci-Fi / Adventure">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Duration (mins)</label>
                            <input type="number" name="duration" required class="form-control" value="166" min="1">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Release Date</label>
                        <input type="date" name="release_date" required class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Synopsis / Description</label>
                        <textarea name="description" class="form-control" placeholder="Enter movie synopsis..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">+ Save Movie Record</button>
                </form>
            </div>
        </div>

        <!-- Recent Bookings & Administrator Approval Queue -->
        <div class="card">
            <div class="card-header">
                <h2>Reservation Approval Queue (Admin / Employee)</h2>
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary btn-sm">View All →</a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Movie & Showtime</th>
                            <th>Seat / Tickets</th>
                            <th>Status</th>
                            <th>Admin Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $b)
                            <tr>
                                <td class="mono">#{{ $b->booking_id }}</td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        @if (!empty($b->user->profile_photo))
                                            <img src="{{ asset('storage/' . $b->user->profile_photo) }}" alt="{{ $b->user->name }}" class="avatar-sm">
                                        @else
                                            <span class="avatar-initials" style="width: 28px; height: 28px; font-size: 12px;">
                                                {{ strtoupper(substr($b->user->name ?? 'C', 0, 1)) }}
                                            </span>
                                        @endif
                                        <div>
                                            <strong>{{ $b->user->name ?? 'Customer' }}</strong>
                                            <div style="font-size: 11.5px; color: var(--muted);">{{ $b->user->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $b->movie->title ?? ($b->showtime->movie->title ?? 'Movie') }}</strong>
                                    <div style="font-size: 11.5px; color: var(--muted);">
                                        {{ $b->showtime->theater->theater_name ?? 'Theater' }} · {{ optional($b->showtime)->show_time }}
                                    </div>
                                </td>
                                <td>
                                    <span class="mono">{{ $b->seat->seat_number ?? 'A1' }}</span>
                                    <span style="color: var(--muted); font-size: 12px;">({{ $b->num_tickets }}x)</span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $b->status }}">{{ $b->status }}</span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 6px;">
                                        <form method="POST" action="{{ route('bookings.status', $b->booking_id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('bookings.status', $b->booking_id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--muted);">No booking records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent System Audit Logs (Admin-Only Visibility) -->
    @if (auth()->check() && auth()->user()->isAdmin())
    <div class="card">
        <div class="card-header">
            <h2>Recent System Audit Logs (Admin-Only Visibility)</h2>
            <a href="{{ route('admin.logs') }}" class="btn btn-secondary btn-sm">Full Audit Trail</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Log ID</th>
                        <th>Actor</th>
                        <th>Action</th>
                        <th>Target Table</th>
                        <th>Details</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentLogs as $log)
                        <tr>
                            <td class="mono">#{{ $log->log_id }}</td>
                            <td>{{ $log->user->name ?? 'System' }}</td>
                            <td><span class="badge badge-employee">{{ $log->action }}</span></td>
                            <td class="mono">{{ $log->table_name }} #{{ $log->record_id }}</td>
                            <td>{{ $log->details }}</td>
                            <td style="color: var(--muted); font-size: 12px;">{{ $log->created_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--muted);">No logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
@endsection

