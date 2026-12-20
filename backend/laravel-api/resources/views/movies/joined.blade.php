@extends('layouts.app')

@section('title', 'Bookings - SHCinema')

@section('header')
    <div>
        <h1>Bookings</h1>
        <p>Customer ticket reservations with movie, theater, and schedule details</p>
    </div>
    <div style="display: flex; gap: 8px; align-items: center;">
        <a href="{{ route('movies.index') }}" class="btn btn-secondary btn-sm">Active Movies</a>
        <a href="{{ route('movies.archived') }}" class="btn btn-secondary btn-sm">Archived Movies</a>
    </div>
@endsection

@section('content')
<div class="card">
    <div class="card-header" style="flex-wrap: wrap; gap: 12px;">
        <h2>Booking Records</h2>
        <div style="min-width: 320px;">
            <form action="" method="GET">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           value="{{ $search ?? request('search') }}"
                           class="form-control"
                           placeholder="Search customer, movie, theater...">
                    <button class="btn btn-success" type="submit">Search</button>
                    @if (!empty($search ?? request('search')))
                        <a href="{{ route('movies.joined') }}" class="btn btn-secondary">Clear</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Booking #</th>
                    <th>Customer</th>
                    <th>Movie</th>
                    <th>Theater</th>
                    <th>Schedule</th>
                    <th>Seat</th>
                    <th>Tickets</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($joinedRecords as $row)
                    <tr>
                        <td class="mono">{{ $row->booking_id }}</td>
                        <td>
                            <strong>{{ $row->customer_name ?? 'N/A' }}</strong>
                            <div style="font-size: 12px; color: var(--muted);">{{ $row->customer_email }}</div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                @if ($row->movie_image)
                                    <img src="{{ asset('storage/' . $row->movie_image) }}" alt="{{ $row->movie_title }}" style="width: 34px; height: 48px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border);">
                                @endif
                                <div>
                                    <strong>{{ $row->movie_title ?? 'N/A' }}</strong>
                                    <div style="font-size: 12px; color: var(--muted);">{{ $row->movie_genre }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <strong>{{ $row->theater_name ?? 'N/A' }}</strong>
                            <div style="font-size: 12px; color: var(--muted);">{{ $row->theater_location }}</div>
                        </td>
                        <td>
                            <div style="white-space: nowrap;">{{ \Illuminate\Support\Carbon::parse($row->show_date)->format('Y-m-d') }}</div>
                            <div style="font-size: 12px; color: var(--muted);">{{ $row->show_time }}</div>
                        </td>
                        <td>{{ $row->seat_number ?? 'N/A' }}</td>
                        <td>{{ $row->num_tickets }}</td>
                        <td style="white-space: nowrap;">${{ number_format($row->total_price ?? 0, 2) }}</td>
                        <td><span class="badge badge-{{ $row->status }}">{{ $row->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; color: var(--muted); padding: 28px;">
                            No booking records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
