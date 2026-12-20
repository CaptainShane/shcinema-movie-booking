<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Calls individual table seeders in topological/foreign-key order:
     * 1. Users (admin, employee, customer)
     * 2. Movies
     * 3. Theaters
     * 4. Seats (mapped to theaters)
     * 5. Showtimes (movies + theaters)
     * 6. Bookings (showtimes + users + movies + seats)
     * 7. Logs (audit trail)
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MovieSeeder::class,
            TheaterSeeder::class,
            SeatSeeder::class,
            ShowtimeSeeder::class,
            BookingSeeder::class,
            LogSeeder::class,
        ]);
    }
}
