@extends('layouts.app')

@section('title', 'Bookings & Reservations Module · SHCinema')

@section('header')
    <div>
        <h1>Bookings & Seat Reservations Module · Form & Display View</h1>
        <p>Create customer seat reservations and process Administrator/Employee approval workflows</p>
    </div>
    <span class="badge badge-approved">{{ $bookings->count() }} Total Bookings</span>
@endsection

@section('content')
<div class="grid-2">
    <!-- New Booking Reservation Form -->
    <div class="card">
        <div class="card-header">
            <h2>New Ticket Reservation Form</h2>
            <span class="badge badge-customer">POST /bookings</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('bookings.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Customer Account</label>
                    <select name="user_id" required class="form-control">
                        @foreach ($users as $u)
                            <option value="{{ $u->user_id }}">{{ $u->name }} ({{ $u->email }} · {{ strtoupper($u->role) }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Select Showtime</label>
                    <select name="showtime_id" required class="form-control">
                        @foreach ($showtimes as $st)
                            <option value="{{ $st->showtime_id }}">
                                {{ $st->movie->title ?? 'Movie' }} — {{ $st->theater->theater_name ?? 'Hall' }} ({{ \Illuminate\Support\Carbon::parse($st->show_date)->format('M d') }} @ {{ $st->show_time }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Preferred Seat</label>
                        <select name="seat_id" class="form-control">
                            @foreach ($seats as $seat)
                                <option value="{{ $seat->seat_id }}">Seat {{ $seat->seat_number }} (Hall #{{ $seat->theater_id }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Number of Tickets</label>
                        <input type="number" name="num_tickets" value="2" min="1" max="10" required class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Initial Reservation Status</label>
                    <select name="status" class="form-control">
                        <option value="pending">Pending (Awaiting Employee/Admin Approval)</option>
                        <option value="approved">Approved (Confirmed Ticket)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">+ Submit Booking Reservation</button>
            </form>
        </div>
    </div>

    <!-- Bookings Display View -->
    <div class="card">
        <div class="card-header">
            <h2>Bookings Table Records & Approval Controls</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer</th>
                        <th>Movie & Theater</th>
                        <th>Seat</th>
                        <th>Tickets</th>
                        <th>Status</th>
                        <th>Approval Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $b)
                        <tr>
                            <td class="mono">#{{ $b->booking_id }}</td>
                            <td>
                                <strong>{{ $b->user->name ?? 'Customer' }}</strong>
                                <div style="font-size: 11.5px; color: var(--muted);">{{ $b->user->email ?? '' }}</div>
                            </td>
                            <td>
                                <strong>{{ $b->movie->title ?? ($b->showtime->movie->title ?? 'Movie') }}</strong>
                                <div style="font-size: 11.5px; color: var(--muted);">
                                    {{ $b->showtime->theater->theater_name ?? 'Theater' }} · {{ optional($b->showtime)->show_time }}
                                </div>
                            </td>
                            <td class="mono">{{ $b->seat->seat_number ?? 'A1' }}</td>
                            <td>{{ $b->num_tickets }}</td>
                            <td><span class="badge badge-{{ $b->status }}">{{ $b->status }}</span></td>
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
                            <td colspan="7" style="text-align: center; color: var(--muted);">No booking records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

