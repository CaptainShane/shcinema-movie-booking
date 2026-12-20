@extends('layouts.app')

@section('title', 'Showtimes Module · SHCinema')

@section('header')
    <div>
        <h1>Showtimes Scheduling Module · Form & Display View</h1>
        <p>Assign movies to theater halls with screening dates, times, ticket pricing, and seat availability</p>
    </div>
    <span class="badge badge-approved">{{ $showtimes->count() }} Showtimes Scheduled</span>
@endsection

@section('content')
<div class="grid-2">
    <!-- Schedule Showtime Form -->
    <div class="card">
        <div class="card-header">
            <h2>Schedule New Showtime</h2>
            <span class="badge badge-admin">POST /showtimes</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('showtimes.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Select Movie</label>
                    <select name="movie_id" required class="form-control">
                        @foreach ($movies as $m)
                            <option value="{{ $m->movie_id }}">{{ $m->title }} ({{ $m->genre }} · {{ $m->duration }}m)</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Select Theater Hall</label>
                    <select name="theater_id" required class="form-control">
                        @foreach ($theaters as $t)
                            <option value="{{ $t->theater_id }}">{{ $t->theater_name }} ({{ $t->location }} · Cap: {{ $t->capacity }})</option>
                        @endforeach
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Screening Date</label>
                        <input type="date" name="show_date" value="{{ date('Y-m-d') }}" required class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="show_time" value="19:30" required class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ticket Price ($)</label>
                    <input type="number" step="0.50" name="price" value="14.50" required class="form-control">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">+ Publish Showtime</button>
            </form>
        </div>
    </div>

    <!-- Showtimes Display View -->
    <div class="card">
        <div class="card-header">
            <h2>Showtimes Schedule Display Table</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Movie</th>
                        <th>Theater Hall</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Available Seats</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($showtimes as $s)
                        <tr>
                            <td class="mono">#{{ $s->showtime_id }}</td>
                            <td><strong>{{ $s->movie->title ?? 'Movie' }}</strong></td>
                            <td>{{ $s->theater->theater_name ?? 'Theater' }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($s->show_date)->format('Y-m-d') }}</td>
                            <td class="mono">{{ $s->show_time }}</td>
                            <td><span class="badge badge-approved">{{ $s->available_seats }} open</span></td>
                            <td>${{ number_format($s->price ?? 12.50, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--muted);">No showtimes scheduled.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

