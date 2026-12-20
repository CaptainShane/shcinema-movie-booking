@extends('layouts.app')

@section('title', 'Theaters Module · SHCinema')

@section('header')
    <div>
        <h1>Theaters & Seating Module · Form & Display View</h1>
        <p>Configure cinema halls and automatically generate relational seat maps in the <code>seats</code> table</p>
    </div>
    <span class="badge badge-approved">{{ $theaters->count() }} Theaters Active</span>
@endsection

@section('content')
<div class="grid-2">
    <!-- Add Theater Form -->
    <div class="card">
        <div class="card-header">
            <h2>Add New Theater Hall</h2>
            <span class="badge badge-admin">POST /theaters</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('theaters.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Theater Name</label>
                    <input type="text" name="theater_name" required class="form-control" placeholder="e.g. IMAX Laser Hall 4">
                </div>
                <div class="form-group">
                    <label class="form-label">Location / Wing</label>
                    <input type="text" name="location" required class="form-control" placeholder="Level 3, North Wing">
                </div>
                <div class="form-group">
                    <label class="form-label">Seating Capacity (Auto-creates seat records)</label>
                    <input type="number" name="capacity" required min="1" max="200" value="30" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">+ Create Theater & Seats</button>
            </form>
        </div>
    </div>

    <!-- Theaters Display Table -->
    <div class="card">
        <div class="card-header">
            <h2>Theater Table Records</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Theater ID</th>
                        <th>Theater Name</th>
                        <th>Location</th>
                        <th>Capacity</th>
                        <th>Generated Seats</th>
                        <th>Scheduled Showtimes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($theaters as $t)
                        <tr>
                            <td class="mono">#{{ $t->theater_id }}</td>
                            <td><strong>{{ $t->theater_name }}</strong></td>
                            <td>{{ $t->location }}</td>
                            <td>{{ $t->capacity }} seats</td>
                            <td><span class="badge badge-approved">{{ $t->seats_count }} seats in DB</span></td>
                            <td>{{ $t->showtimes_count }} screenings</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--muted);">No theaters found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

