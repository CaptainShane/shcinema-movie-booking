@extends('layouts.app')

@section('title', 'Archived Movies - SHCinema')

@section('header')
    <div>
        <h1>Archived Movies</h1>
        <p>Deleted movie records that can be restored</p>
    </div>
    <div style="display: flex; gap: 8px; align-items: center;">
        <a href="{{ route('movies.index') }}" class="btn btn-primary btn-sm">
            Back to Active Records ({{ $activeCount ?? 0 }})
        </a>
    </div>
@endsection

@section('content')
<div class="card">
    <div class="card-header" style="flex-wrap: wrap; gap: 12px;">
        <h2>Archived Records</h2>
        <div style="min-width: 320px;">
            <form action="" method="GET">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           value="{{ $search ?? request('search') }}"
                           class="form-control"
                           placeholder="Search archived movie...">
                    <button class="btn btn-success" type="submit">Search</button>
                    @if (!empty($search ?? request('search')))
                        <a href="{{ route('movies.archived') }}" class="btn btn-secondary">Clear</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 55px;">ID</th>
                    <th style="width: 68px;">Image</th>
                    <th>Title</th>
                    <th>Genre</th>
                    <th>Duration</th>
                    <th>Release Date</th>
                    <th>Date Deleted</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movies as $movie)
                    <tr>
                        <td class="mono">{{ $movie->movie_id }}</td>
                        <td>
                            @if ($movie->image)
                                <img src="{{ asset('storage/' . $movie->image) }}" alt="{{ $movie->title }}" class="poster-thumb">
                            @else
                                <span style="font-size: 12px; color: var(--muted);">No image</span>
                            @endif
                        </td>
                        <td style="font-weight: 600;">{{ $movie->title }}</td>
                        <td>{{ $movie->genre }}</td>
                        <td>{{ $movie->duration }} mins</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($movie->release_date)->format('Y-m-d') }}</td>
                        <td>{{ $movie->deleted_at }}</td>
                        <td style="text-align: right; white-space: nowrap;">
                            <form method="POST"
                                  action="{{ route('movies.restore', $movie->movie_id) }}"
                                  style="display: inline;"
                                  onsubmit="return confirmRestore(event, this, '{{ addslashes($movie->title) }}');">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Restore</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--muted); padding: 36px;">
                            No archived records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
