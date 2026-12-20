<nav style="background: #0b1120; border-bottom: 1px solid #1e293b; position: sticky; top: 0; z-index: 40;">
    <div style="max-width: 1440px; margin: 0 auto; padding: 10px 20px; min-height: 58px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 18px; flex-wrap: wrap;">
            <a href="{{ auth()->check() && !auth()->user()->isCustomer() ? route('dashboard') : route('movies.customer') }}"
               style="text-decoration: none; color: #f8fafc; font-weight: 700; font-size: 16px; white-space: nowrap;">
                SHCinema
            </a>

            <div style="display: flex; align-items: center; gap: 4px; flex-wrap: wrap;">
                @php
                    $navLinks = [];
                    if (!auth()->check()) {
                        $navLinks = [
                            ['route' => 'movies.customer', 'label' => 'Now Showing'],
                        ];
                    } elseif (auth()->user()->isCustomer()) {
                        $navLinks = [
                            ['route' => 'movies.customer', 'label' => 'Now Showing'],
                            ['route' => 'my.bookings', 'label' => 'My Reservations'],
                        ];
                    } elseif (auth()->user()->isEmployee()) {
                        $navLinks = [
                            ['route' => 'dashboard', 'label' => 'Dashboard'],
                            ['route' => 'movies.index', 'label' => 'Movies'],
                            ['route' => 'movies.archived', 'label' => 'Archived'],
                            ['route' => 'movies.joined', 'label' => 'Bookings (Joined)'],
                            ['route' => 'movies.customer', 'label' => 'Catalog'],
                            ['route' => 'theaters.index', 'label' => 'Theaters'],
                            ['route' => 'showtimes.index', 'label' => 'Showtimes'],
                            ['route' => 'bookings.index', 'label' => 'Bookings'],
                        ];
                    } else {
                        // Admin sees all modules including Users, Audit Logs, and Tables
                        $navLinks = [
                            ['route' => 'dashboard', 'label' => 'Dashboard'],
                            ['route' => 'movies.index', 'label' => 'Movies'],
                            ['route' => 'movies.archived', 'label' => 'Archived'],
                            ['route' => 'movies.joined', 'label' => 'Bookings (Joined)'],
                            ['route' => 'movies.customer', 'label' => 'Catalog'],
                            ['route' => 'theaters.index', 'label' => 'Theaters'],
                            ['route' => 'showtimes.index', 'label' => 'Showtimes'],
                            ['route' => 'bookings.index', 'label' => 'Bookings'],
                            ['route' => 'admin.users', 'label' => 'Users'],
                            ['route' => 'admin.logs', 'label' => 'Audit Logs'],
                            ['route' => 'tables.index', 'label' => 'Tables'],
                        ];
                    }
                @endphp
                @foreach ($navLinks as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       style="text-decoration: none; font-size: 13px; font-weight: 500; padding: 6px 10px; border-radius: 6px; white-space: nowrap; {{ $active ? 'background: #1e293b; color: #f8fafc;' : 'color: #94a3b8;' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px; white-space: nowrap;">
            @auth
                <span class="badge badge-{{ auth()->user()->role }}">{{ auth()->user()->role }}</span>
                <a href="{{ route('profile.show') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 7px;">
                    @if (!empty(auth()->user()->profile_photo))
                        <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="{{ auth()->user()->name }}" class="avatar-sm" style="width: 22px; height: 22px;">
                    @else
                        <span class="avatar-initials" style="width: 22px; height: 22px; font-size: 11px;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    @endif
                    <span>{{ auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Log Out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Log In</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
            @endauth
        </div>
    </div>
</nav>
