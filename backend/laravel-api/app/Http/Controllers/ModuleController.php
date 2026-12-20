<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Log;
use App\Models\Movie;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Theater;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModuleController extends Controller
{
    /**
     * Display the Theaters module form and table view.
     */
    public function theaters()
    {
        $theaters = Theater::withCount(['seats', 'showtimes'])->orderBy('theater_id')->get();
        return view('modules.theaters', compact('theaters'));
    }

    /**
     * Store a new Theater and auto-generate its seats.
     */
    public function storeTheater(Request $request)
    {
        $validated = $request->validate([
            'theater_name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:200'],
        ]);

        $theater = Theater::create($validated);

        // Auto-generate seats matching theater capacity
        $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
        $created = 0;
        foreach ($rows as $row) {
            for ($col = 1; $col <= 10; $col++) {
                if ($created >= $theater->capacity) {
                    break 2;
                }
                Seat::create([
                    'theater_id' => $theater->theater_id,
                    'seat_number' => $row . $col,
                    'seat_status' => 'available',
                ]);
                $created++;
            }
        }

        Log::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_THEATER',
            'table_name' => 'theaters',
            'record_id' => $theater->theater_id,
            'details' => "Created theater '{$theater->theater_name}' at {$theater->location} with {$theater->capacity} seats.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('theaters.index')
            ->with('success', "Theater '{$theater->theater_name}' created with {$created} seats.");
    }

    /**
     * Display the Showtimes module form and table view.
     */
    public function showtimes()
    {
        $showtimes = Showtime::with(['movie', 'theater'])->orderBy('show_date')->orderBy('show_time')->get();
        $movies = Movie::orderBy('title')->get();
        $theaters = Theater::orderBy('theater_name')->get();

        return view('modules.showtimes', compact('showtimes', 'movies', 'theaters'));
    }

    /**
     * Store a new Showtime record.
     */
    public function storeShowtime(Request $request)
    {
        $validated = $request->validate([
            'movie_id' => ['required', 'exists:movies,movie_id'],
            'theater_id' => ['required', 'exists:theaters,theater_id'],
            'show_date' => ['required', 'date'],
            'show_time' => ['required'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $theater = Theater::findOrFail($validated['theater_id']);

        $showtime = Showtime::create([
            'movie_id' => $validated['movie_id'],
            'theater_id' => $validated['theater_id'],
            'show_date' => $validated['show_date'],
            'show_time' => $validated['show_time'],
            'available_seats' => $theater->capacity,
            'price' => $validated['price'] ?? 12.50,
        ]);

        Log::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_SHOWTIME',
            'table_name' => 'showtimes',
            'record_id' => $showtime->showtime_id,
            'details' => "Scheduled movie ID #{$showtime->movie_id} in theater '{$theater->theater_name}' on {$showtime->show_date} at {$showtime->show_time}.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('showtimes.index')
            ->with('success', 'New showtime scheduled successfully!');
    }

    /**
     * Display the Bookings module form and table view.
     */
    public function bookings()
    {
        $bookings = Booking::with(['user', 'movie', 'showtime.theater', 'seat'])
            ->orderByDesc('booking_id')
            ->get();
        $showtimes = Showtime::with(['movie', 'theater'])->get();
        $users = User::orderBy('name')->get();
        $seats = Seat::where('seat_status', 'available')->take(60)->get();

        return view('modules.bookings', compact('bookings', 'showtimes', 'users', 'seats'));
    }

    /**
     * Store a new Booking reservation.
     */
    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,user_id'],
            'showtime_id' => ['required', 'exists:showtimes,showtime_id'],
            'seat_id' => ['nullable', 'exists:seats,seat_id'],
            'num_tickets' => ['required', 'integer', 'min:1', 'max:10'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
        ]);

        $showtime = Showtime::findOrFail($validated['showtime_id']);
        $seatId = $validated['seat_id'] ?? Seat::where('theater_id', $showtime->theater_id)->value('seat_id');

        $booking = Booking::create([
            'user_id' => $validated['user_id'],
            'showtime_id' => $showtime->showtime_id,
            'movie_id' => $showtime->movie_id,
            'seat_id' => $seatId,
            'booking_date' => now(),
            'num_tickets' => $validated['num_tickets'],
            'status' => $validated['status'] ?? 'pending',
            'total_price' => ($showtime->price ?? 12.50) * $validated['num_tickets'],
        ]);

        if ($seatId) {
            $booking->seats()->syncWithoutDetaching([
                $seatId => ['showtime_id' => $showtime->showtime_id],
            ]);
        }

        Log::create([
            'user_id' => Auth::id() ?? $booking->user_id,
            'action' => 'CREATE_BOOKING',
            'table_name' => 'bookings',
            'record_id' => $booking->booking_id,
            'details' => "Created booking #{$booking->booking_id} ({$booking->num_tickets} tickets, status: {$booking->status}).",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('bookings.index')
            ->with('success', "Booking #{$booking->booking_id} created successfully!");
    }

    /**
     * Approve or Reject a booking from the Administrator/Employee action button.
     */
    public function updateBookingStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $booking = Booking::findOrFail($id);
        $oldStatus = $booking->status;
        $booking->update(['status' => $validated['status']]);

        if ($booking->seat_id) {
            Seat::where('seat_id', $booking->seat_id)->update([
                'seat_status' => $validated['status'] === 'approved' ? 'booked' : ($validated['status'] === 'pending' ? 'reserved' : 'available'),
            ]);
        }

        Log::create([
            'user_id' => Auth::id() ?? $booking->user_id,
            'action' => strtoupper($validated['status']) . '_BOOKING',
            'table_name' => 'bookings',
            'record_id' => $booking->booking_id,
            'details' => "Booking #{$booking->booking_id} status changed from '{$oldStatus}' to '{$validated['status']}'.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Booking #{$booking->booking_id} marked as {$validated['status']}.");
    }

    /**
     * Customer Portal: View own reservations and submit a new pending booking.
     */
    public function myBookings(Request $request)
    {
        $userId = Auth::id();
        $selectedMovieId = $request->query('movie_id');

        $bookings = Booking::with(['movie', 'showtime.theater', 'seat'])
            ->where('user_id', $userId)
            ->orderByDesc('booking_id')
            ->get();

        $showtimes = Showtime::with(['movie', 'theater'])
            ->when($selectedMovieId, fn ($q) => $q->where('movie_id', $selectedMovieId))
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->get();

        if ($showtimes->isEmpty()) {
            $showtimes = Showtime::with(['movie', 'theater'])->orderBy('show_date')->get();
        }

        $seats = Seat::where('seat_status', 'available')->take(60)->get();

        return view('modules.my-bookings', compact('bookings', 'showtimes', 'seats', 'selectedMovieId'));
    }

    /**
     * Customer Portal: Store a new pending reservation for the logged-in user.
     */
    public function storeCustomerBooking(Request $request)
    {
        $validated = $request->validate([
            'showtime_id' => ['required', 'exists:showtimes,showtime_id'],
            'seat_id' => ['nullable', 'exists:seats,seat_id'],
            'num_tickets' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $showtime = Showtime::findOrFail($validated['showtime_id']);
        $seatId = $validated['seat_id'] ?? Seat::where('theater_id', $showtime->theater_id)->where('seat_status', 'available')->value('seat_id');

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'showtime_id' => $showtime->showtime_id,
            'movie_id' => $showtime->movie_id,
            'seat_id' => $seatId,
            'booking_date' => now(),
            'num_tickets' => $validated['num_tickets'],
            'status' => 'pending',
            'total_price' => ($showtime->price ?? 12.50) * $validated['num_tickets'],
        ]);

        if ($seatId) {
            Seat::where('seat_id', $seatId)->update(['seat_status' => 'reserved']);
            $booking->seats()->syncWithoutDetaching([
                $seatId => ['showtime_id' => $showtime->showtime_id],
            ]);
        }

        Log::create([
            'user_id' => Auth::id(),
            'action' => 'CUSTOMER_RESERVATION',
            'table_name' => 'bookings',
            'record_id' => $booking->booking_id,
            'details' => "Customer booked #{$booking->booking_id} ({$booking->num_tickets} tickets, status: pending).",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('my.bookings')
            ->with('success', "Reservation #{$booking->booking_id} submitted! Status is currently pending staff approval.");
    }
}

