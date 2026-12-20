<?php

namespace Database\Seeders;

use App\Models\Seat;
use App\Models\Theater;
use Illuminate\Database\Seeder;

class SeatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds the Seat table for every theater matching theater capacity.
     * Fields: seat_id, theater_id, seat_number, seat_status
     */
    public function run(): void
    {
        if (Theater::count() === 0) {
            $this->call(TheaterSeeder::class);
        }

        $theaters = Theater::all();
        $seatsPerRow = 10;

        foreach ($theaters as $theater) {
            for ($i = 0; $i < $theater->capacity; $i++) {
                $row = chr(ord('A') + intdiv($i, $seatsPerRow));
                $num = ($i % $seatsPerRow) + 1;
                $seatNumber = $row . $num;

                Seat::firstOrCreate([
                    'theater_id' => $theater->theater_id,
                    'seat_number' => $seatNumber,
                ], [
                    'seat_status' => 'available',
                ]);
            }
        }
    }
}
