<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds the Booking table with:
     * - booking_id (PK)
     * - showtime_id (FK -> showtimes)
     * - user_id (FK -> users)
     * - movie_id (FK -> movies)
     * - seat_id (FK -> seats)
     * - booking_date
     * - num_tickets
     * - status ('approved', 'pending', etc.)
     * - total_price
     */
    public function run(): void
    {
        if (Showtime::count() === 0) {
            $this->call(ShowtimeSeeder::class);
        }
        if (Seat::count() === 0) {
            $this->call(SeatSeeder::class);
        }
        if (User::count() === 0) {
            $this->call(UserSeeder::class);
        }

        $customer = User::where('role', 'customer')->first() ?? User::first();
        $showtimes = Showtime::with(['movie', 'theater'])->get();

        if ($showtimes->isEmpty() || !$customer) {
            return;
        }

        // 1. Approved Booking for Customer
        $showtime1 = $showtimes[0];
        $sampleSeat1 = Seat::where('theater_id', $showtime1->theater_id)->where('seat_number', 'A1')->first();
        $sampleSeat2 = Seat::where('theater_id', $showtime1->theater_id)->where('seat_number', 'A2')->first();

        $booking1 = Booking::firstOrCreate([
            'showtime_id' => $showtime1->showtime_id,
            'user_id' => $customer->user_id,
        ], [
            'movie_id' => $showtime1->movie_id,
            'seat_id' => $sampleSeat1?->seat_id,
            'booking_date' => now()->subDay(),
            'num_tickets' => 2,
            'status' => 'approved',
            'total_price' => $showtime1->price * 2,
        ]);

        if ($sampleSeat1 && $sampleSeat2) {
            BookingSeat::firstOrCreate([
                'booking_id' => $booking1->booking_id,
                'seat_id' => $sampleSeat1->seat_id,
                'showtime_id' => $showtime1->showtime_id,
            ]);
            BookingSeat::firstOrCreate([
                'booking_id' => $booking1->booking_id,
                'seat_id' => $sampleSeat2->seat_id,
                'showtime_id' => $showtime1->showtime_id,
            ]);

            $sampleSeat1->update(['seat_status' => 'booked']);
            $sampleSeat2->update(['seat_status' => 'booked']);
        }

        // 2. Pending Booking for Customer
        if (isset($showtimes[2])) {
            $showtime2 = $showtimes[2];
            $sampleSeat3 = Seat::where('theater_id', $showtime2->theater_id)->where('seat_number', 'B5')->first();

            $booking2 = Booking::firstOrCreate([
                'showtime_id' => $showtime2->showtime_id,
                'user_id' => $customer->user_id,
            ], [
                'movie_id' => $showtime2->movie_id,
                'seat_id' => $sampleSeat3?->seat_id,
                'booking_date' => now(),
                'num_tickets' => 1,
                'status' => 'pending',
                'total_price' => $showtime2->price,
            ]);

            if ($sampleSeat3) {
                BookingSeat::firstOrCreate([
                    'booking_id' => $booking2->booking_id,
                    'seat_id' => $sampleSeat3->seat_id,
                    'showtime_id' => $showtime2->showtime_id,
                ]);
                $sampleSeat3->update(['seat_status' => 'reserved']);
            }
        }
    }
}
