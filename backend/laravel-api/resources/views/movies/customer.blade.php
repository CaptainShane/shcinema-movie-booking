@extends('layouts.app')

@section('title', 'Customer Movie Catalog (Search View) · SHCinema')

@section('header')
    <div>
        <h1>Now Showing</h1>
        <p>Browse movies, search by title or genre, and reserve your seats</p>
    </div>
    <div style="display: flex; gap: 8px; align-items: center;">
        @auth
            @if (auth()->user()->isAdmin() || auth()->user()->isEmployee())
                <a href="{{ route('movies.index') }}" class="btn btn-secondary btn-sm">Manage Movies</a>
            @else
                <a href="{{ route('my.bookings') }}" class="btn btn-primary btn-sm">My Reservations</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Sign In to Book</a>
        @endauth
    </div>
@endsection

@section('content')
    <!-- Top Search Bar Card for Customer View -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-body" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; padding: 16px 22px;">
            <div>
                <h2 style="font-size: 16px; font-weight: 600;">Search Now Showing Movies</h2>
                <p style="font-size: 12.5px; color: var(--muted);">Filter movies by title, genre, or keywords</p>
            </div>

            <!-- Required Search Form Template -->
            <div style="min-width: 380px; flex: 1; max-width: 520px;">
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
                            <a href="{{ route('movies.customer') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Customer Movie Poster Cards Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 20px;">
        @forelse ($movies as $movie)
            <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; gap: 16px; padding: 18px;">
                        @if ($movie->image)
                            <img src="{{ asset('storage/' . $movie->image) }}"
                                 alt="{{ $movie->title }}"
                                 style="width: 96px; height: 136px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border); flex-shrink: 0;">
                        @else
                            <div style="width: 96px; height: 136px; border-radius: 10px; background: #0f172a; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; color: var(--muted); font-size: 12px; flex-shrink: 0;">
                                No Poster
                            </div>
                        @endif

                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <span class="badge badge-customer" style="align-self: flex-start;">{{ $movie->genre }}</span>
                            <h3 style="font-size: 16.5px; font-weight: 700; color: var(--text); line-height: 1.25;">{{ $movie->title }}</h3>
                            <div style="font-size: 12px; color: var(--muted);">
                                ⏱ {{ $movie->duration }} mins &nbsp;·&nbsp; 📅 {{ \Illuminate\Support\Carbon::parse($movie->release_date)->format('M d, Y') }}
                            </div>
                            <p style="font-size: 12.5px; color: #cbd5e1; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $movie->description }}
                            </p>
                        </div>
                    </div>
                </div>

                <div style="padding: 12px 18px; border-top: 1px solid var(--border); background: rgba(15, 23, 42, 0.45); display: flex; align-items: center; justify-content: space-between;">
                    <span class="mono" style="font-size: 11.5px;">ID #{{ $movie->movie_id }}</span>
                    @auth
                        <a href="{{ route('my.bookings', ['movie_id' => $movie->movie_id]) }}" class="btn btn-primary btn-sm">Reserve Tickets</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Sign In to Reserve</a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="card" style="grid-column: 1 / -1; padding: 36px; text-align: center; color: var(--muted);">
                No movies found matching "{{ $search ?? request('search') }}".
            </div>
        @endforelse
    </div>
@endsection

