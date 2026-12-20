@extends('layouts.app')

@section('title', '403 Forbidden - SHCinema')

@section('content')
<div style="max-width: 540px; margin: 48px auto; text-align: center;">
    <div class="card">
        <div class="card-body" style="padding: 36px 28px;">
            <div style="font-size: 42px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">403</div>
            <h1 style="font-size: 20px; margin-bottom: 10px;">Access Denied</h1>
            <p style="font-size: 14px; color: var(--muted); margin-bottom: 24px;">
                {{ $exception->getMessage() ?: 'You do not have permission to access this section.' }}
            </p>
            <div style="display: flex; gap: 10px; justify-content: center;">
                @auth
                    @if (auth()->user()->isCustomer())
                        <a href="{{ route('movies.customer') }}" class="btn btn-primary">Go to Movie Catalog</a>
                        <a href="{{ route('my.bookings') }}" class="btn btn-secondary">My Reservations</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Sign In</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
