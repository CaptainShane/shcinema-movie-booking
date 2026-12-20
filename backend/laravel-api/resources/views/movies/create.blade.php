@extends('layouts.app')

@section('title', 'Upload Movie Poster & Create Record · SHCinema')

@section('header')
    <div>
        <h1>Movies Table · Create Form with Image Upload</h1>
        <p>Add a new movie record with poster image upload saved to <code>storage/app/public/movies</code></p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('movies.index') }}" class="btn btn-secondary btn-sm">← Back to Admin View</a>
        <a href="{{ route('movies.customer') }}" class="btn btn-secondary btn-sm">🍿 Customer View</a>
    </div>
@endsection

@section('content')
<div style="max-width: 680px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h2>Create Movie Record & Upload Poster Image</h2>
            <span class="badge badge-admin">enctype="multipart/form-data"</span>
        </div>
        <div class="card-body">
            <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="title">Movie Title</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required class="form-control" placeholder="Enter movie title (e.g. Top Gun: Maverick)">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group">
                        <label class="form-label" for="genre">Genre</label>
                        <input id="genre" type="text" name="genre" value="{{ old('genre') }}" required class="form-control" placeholder="e.g. Action / Adventure">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="duration">Duration (Minutes)</label>
                        <input id="duration" type="number" name="duration" value="{{ old('duration', 130) }}" required min="1" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="release_date">Release Date</label>
                    <input id="release_date" type="date" name="release_date" value="{{ old('release_date', date('Y-m-d')) }}" required class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label" for="image">Upload Movie Poster Image (<code>name="image"</code>)</label>
                    <input id="image" type="file" name="image" accept="image/*" required class="form-control" onchange="previewPoster(event)">
                    <small style="font-size: 12px; color: var(--muted); display: block; margin-top: 6px;">
                        Supported formats: JPG, JPEG, PNG, GIF, WEBP (Max 2MB). Stored in <code>storage/app/public/movies/</code>.
                    </small>
                    <div id="previewContainer" style="display: none; margin-top: 12px; align-items: center; gap: 12px;">
                        <img id="posterPreview" src="#" alt="Poster Preview" style="width: 90px; height: 128px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border);">
                        <span style="font-size: 12px; color: #6ee7b7;">✓ Image ready to upload</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Movie Description / Synopsis</label>
                    <textarea id="description" name="description" class="form-control" placeholder="Write the movie plot synopsis...">{{ old('description') }}</textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px;">
                    <a href="{{ route('movies.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Upload Image & Save Movie</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewPoster(event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById('posterPreview');
            const container = document.getElementById('previewContainer');
            preview.src = URL.createObjectURL(file);
            container.style.display = 'flex';
        }
    }
</script>
@endsection

