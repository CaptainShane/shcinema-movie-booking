@extends('layouts.app')

@section('title', 'Movies - SHCinema')

@section('header')
    <div>
        <h1>Movies</h1>
        <p>Manage active movie records</p>
    </div>
    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('movies.create') }}" class="btn btn-primary btn-sm">Add Movie</a>
        <a href="{{ route('movies.archived') }}" class="btn btn-secondary btn-sm">
            Show Archived Records ({{ $archivedCount ?? 0 }})
        </a>
        <a href="{{ route('movies.joined') }}" class="btn btn-secondary btn-sm">Joined Bookings</a>
    </div>
@endsection

@section('content')
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h2>Add New Movie</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('movies.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="title">Movie Title</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required class="form-control" placeholder="Enter movie title">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="form-group">
                        <label class="form-label" for="genre">Genre</label>
                        <input id="genre" type="text" name="genre" value="{{ old('genre') }}" required class="form-control" placeholder="Action / Drama">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="duration">Duration (mins)</label>
                        <input id="duration" type="number" name="duration" value="{{ old('duration', 120) }}" required min="1" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="release_date">Release Date</label>
                    <input id="release_date" type="date" name="release_date" value="{{ old('release_date', date('Y-m-d')) }}" required class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label" for="image">Poster Image</label>
                    <input id="image" type="file" name="image" accept="image/*" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" placeholder="Enter movie description">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Save Movie
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="flex-wrap: wrap; gap: 12px;">
            <h2>Active Records</h2>

            <div style="min-width: 320px;">
                <form action="" method="GET">
                    <div class="input-group">
                        <input type="text"
                               name="search"
                               value="{{ $search ?? request('search') }}"
                               class="form-control"
                               placeholder="Search movie...">
                        <button class="btn btn-success" type="submit">
                            Search
                        </button>
                        @if (!empty($search ?? request('search')))
                            <a href="{{ route('movies.index') }}" class="btn btn-secondary">Clear</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 45px;">ID</th>
                        <th style="width: 64px;">Image</th>
                        <th>Image Path</th>
                        <th style="min-width: 130px;">Title</th>
                        <th>Genre</th>
                        <th>Duration</th>
                        <th>Release Date</th>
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
                            <td style="font-size: 12px; color: var(--muted);">
                                {{ $movie->image ?? 'N/A' }}
                            </td>
                            <td style="font-weight: 600; white-space: nowrap;">
                                {{ $movie->title }}
                            </td>
                            <td>{{ $movie->genre }}</td>
                            <td style="white-space: nowrap;">{{ $movie->duration }} mins</td>
                            <td style="white-space: nowrap;">{{ \Illuminate\Support\Carbon::parse($movie->release_date)->format('Y-m-d') }}</td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a href="{{ route('movies.show', $movie->movie_id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST"
                                          action="{{ route('movies.destroy', $movie->movie_id) }}"
                                          style="display: inline;"
                                          onsubmit="return confirmDelete(event, this, '{{ addslashes($movie->title) }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--muted); padding: 28px;">
                                No active records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
