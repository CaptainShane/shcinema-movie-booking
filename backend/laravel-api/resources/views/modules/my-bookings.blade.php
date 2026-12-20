@extends('layouts.app')

@section('title', 'My Reservations - SHCinema')

@section('header')
    <div>
        <h1>My Reservations</h1>
        <p>Reserve movie tickets and track your booking approval status</p>
    </div>
    <a href="{{ route('movies.customer') }}" class="btn btn-secondary btn-sm">Back to Movie Catalog</a>
@endsection

@section('content')
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h2>Book a Ticket</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('my.bookings.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Select Showtime</label>
                    <select name="showtime_id" required class="form-control">
                        @foreach ($showtimes as $st)
                            <option value="{{ $st->showtime_id }}">
                                {{ $st->movie->title ?? 'Movie' }} - {{ $st->theater->theater_name ?? 'Hall' }}
                                ({{ \Illuminate\Support\Carbon::parse($st->show_date)->format('M d, Y') }} at {{ $st->show_time }}) - ${{ number_format($st->price ?? 12.50, 2) }}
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
                        <input type="number" name="num_tickets" value="1" min="1" max="10" required class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Reservation</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>My Booking History ({{ $bookings->count() }})</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Booking #</th>
                        <th>Movie & Theater</th>
                        <th>Schedule</th>
                        <th>Seat</th>
                        <th>Tickets</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $b)
                        <tr>
                            <td class="mono">#{{ $b->booking_id }}</td>
                            <td>
                                <strong>{{ $b->movie->title ?? ($b->showtime->movie->title ?? 'Movie') }}</strong>
                                <div style="font-size: 12px; color: var(--muted);">{{ $b->showtime->theater->theater_name ?? 'Theater' }}</div>
                            </td>
                            <td>
                                <div>{{ optional($b->showtime)->show_date ? \Illuminate\Support\Carbon::parse($b->showtime->show_date)->format('Y-m-d') : 'N/A' }}</div>
                                <div style="font-size: 12px; color: var(--muted);">{{ optional($b->showtime)->show_time }}</div>
                            </td>
                            <td class="mono">{{ $b->seat->seat_number ?? 'N/A' }}</td>
                            <td>{{ $b->num_tickets }}</td>
                            <td>${{ number_format($b->total_price ?? 0, 2) }}</td>
                            <td><span class="badge badge-{{ $b->status }}">{{ $b->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--muted); padding: 28px;">
                                You have no reservations yet. Use the form on the left to book your first ticket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
