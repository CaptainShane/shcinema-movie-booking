@extends('layouts.app')

@section('title', 'Movies Admin View (Search & Image Upload) · SHCinema')

@section('header')
    <div>
        <h1>Movies Module · Admin Display View with Search & Image Upload</h1>
        <p>Search movies by title, genre, or description and upload movie poster images to <code>storage/app/public/movies</code></p>
    </div>
    <div style="display: flex; gap: 8px; align-items: center;">
        <a href="{{ route('movies.customer') }}" class="btn btn-secondary btn-sm">🍿 Switch to Customer View</a>
        <a href="{{ route('movies.create') }}" class="btn btn-primary btn-sm">+ Dedicated Upload Form</a>
        <span class="badge badge-admin">Admin View ({{ $movies->count() }})</span>
    </div>
@endsection

@section('content')
<div class="grid-2">
    <!-- Left Column: Form for Chosen Table (movies) with Image Upload Input -->
    <div class="card">
        <div class="card-header">
            <h2>Add Movie + Image Upload</h2>
            <span class="badge badge-admin">POST /movies</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('movies.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="title">Movie Title</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required class="form-control" placeholder="e.g. Gladiator II">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="form-group">
                        <label class="form-label" for="genre">Genre</label>
                        <input id="genre" type="text" name="genre" value="{{ old('genre') }}" required class="form-control" placeholder="Action / Drama">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="duration">Duration (mins)</label>
                        <input id="duration" type="number" name="duration" value="{{ old('duration', 148) }}" required min="1" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="release_date">Release Date</label>
                    <input id="release_date" type="date" name="release_date" value="{{ old('release_date', date('Y-m-d')) }}" required class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label" for="image">Movie Poster Image Upload</label>
                    <input id="image" type="file" name="image" accept="image/*" class="form-control">
                    <small style="font-size: 11px; color: var(--muted); display: block; margin-top: 4px;">
                        Saved to <code>storage/app/public/movies/</code> (JPG, PNG, WEBP)
                    </small>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description / Synopsis</label>
                    <textarea id="description" name="description" class="form-control" placeholder="Brief summary of the movie plot...">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    + Upload & Save Movie
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Admin Display View with Search Module -->
    <div class="card">
        <div class="card-header" style="flex-wrap: wrap; gap: 12px;">
            <h2>Movie Table Records (Admin View)</h2>

            <!-- Search Module Template -->
            <div style="min-width: 340px;">
                <form action="" method="GET">
                    <div class="input-group">
                        <input type="text"
                               name="search"
                               value="{{ $search ?? request('search') }}"
                               class="form-control"
                               placeholder="Search movie..."
                               >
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
                        <th style="width: 64px;">Poster</th>
                        <th>Image Field / Path</th>
                        <th style="min-width: 130px;">Title</th>
                        <th>Genre</th>
                        <th>Duration</th>
                        <th>Release Date</th>
                        <th style="min-width: 180px;">Description</th>
                        <th style="text-align: right;">Admin Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movies as $movie)
                        <tr>
                            <td class="mono">#{{ $movie->movie_id }}</td>
                            <td>
                                @if ($movie->image)
                                    <img src="{{ asset('storage/' . $movie->image) }}" alt="{{ $movie->title }}" class="poster-thumb">
                                @else
                                    <div class="poster-thumb" style="display: flex; align-items: center; justify-content: center; font-size: 10px; color: var(--muted);">No Img</div>
                                @endif
                            </td>
                            <td>
                                <span class="mono" style="font-size: 11.5px; background: rgba(15, 23, 42, 0.7); padding: 4px 8px; border-radius: 6px; border: 1px solid var(--border); display: inline-block;">
                                    {{ $movie->image ?? 'NULL' }}
                                </span>
                            </td>
                            <td style="font-weight: 600; white-space: nowrap;">
                                {{ $movie->title }}
                            </td>
                            <td><span class="badge badge-customer">{{ $movie->genre }}</span></td>
                            <td style="white-space: nowrap;">{{ $movie->duration }} mins</td>
                            <td style="white-space: nowrap;">{{ \Illuminate\Support\Carbon::parse($movie->release_date)->format('Y-m-d') }}</td>
                            <td style="color: #cbd5e1; font-size: 12.5px; line-height: 1.45; max-width: 320px;">
                                <div style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="{{ $movie->description }}">
                                    {{ $movie->description }}
                                </div>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a href="{{ route('movies.show', $movie->movie_id) }}" class="btn btn-secondary btn-sm">Edit / View</a>
                                    <form method="POST" action="{{ route('movies.destroy', $movie->movie_id) }}" style="display: inline;">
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
                                No movie records found matching "{{ $search ?? request('search') }}".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
