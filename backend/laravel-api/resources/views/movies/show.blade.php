@extends('layouts.app')

@section('title', 'Movie Details & Edit Form · ' . $movie->title)

@section('header')
    <div>
        <h1>Movie Details & Edit Form · {{ $movie->title }}</h1>
        <p>View single record details via <code>Movie::findOrFail({{ $movie->movie_id }})</code> or upload a new poster image</p>
    </div>
    <a href="{{ route('movies.index') }}" class="btn btn-secondary btn-sm">← Back to Movies List</a>
@endsection

@section('content')
<div class="grid-2">
    <!-- Edit Movie Form with Image Upload -->
    <div class="card">
        <div class="card-header">
            <h2>Edit Movie #{{ $movie->movie_id }}</h2>
            <span class="badge badge-employee">PUT /movies/{{ $movie->movie_id }}</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('movies.update', $movie->movie_id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Movie Title</label>
                    <input type="text" name="title" value="{{ old('title', $movie->title) }}" required class="form-control">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Genre</label>
                        <input type="text" name="genre" value="{{ old('genre', $movie->genre) }}" required class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Duration (mins)</label>
                        <input type="number" name="duration" value="{{ old('duration', $movie->duration) }}" required class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Release Date</label>
                    <input type="date" name="release_date" value="{{ old('release_date', \Illuminate\Support\Carbon::parse($movie->release_date)->format('Y-m-d')) }}" required class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Replace Poster Image (Optional)</label>
                    <input type="file" name="image" accept="image/*" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control">{{ old('description', $movie->description) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Movie Record</button>
            </form>
        </div>
    </div>

    <!-- Movie Details Display Card -->
    <div class="card">
        <div class="card-header">
            <h2>Movie Details Display View</h2>
            <span class="mono">ID #{{ $movie->movie_id }}</span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <tr>
                    <th style="width: 180px;">Movie ID</th>
                    <td class="mono">#{{ $movie->movie_id }}</td>
                </tr>
                <tr>
                    <th>Poster Image</th>
                    <td>
                        @if ($movie->image)
                            <div style="display: flex; align-items: center; gap: 14px;">
                                <img src="{{ asset('storage/' . $movie->image) }}" alt="{{ $movie->title }}" style="width: 84px; height: 118px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border);">
                                <span class="mono">{{ $movie->image }}</span>
                            </div>
                        @else
                            <span style="color: var(--muted);">No image uploaded</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Title</th>
                    <td><strong>{{ $movie->title }}</strong></td>
                </tr>
                <tr>
                    <th>Genre</th>
                    <td><span class="badge badge-customer">{{ $movie->genre }}</span></td>
                </tr>
                <tr>
                    <th>Duration</th>
                    <td>{{ $movie->duration }} mins</td>
                </tr>
                <tr>
                    <th>Release Date</th>
                    <td>{{ \Illuminate\Support\Carbon::parse($movie->release_date)->format('Y-m-d') }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $movie->description }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
