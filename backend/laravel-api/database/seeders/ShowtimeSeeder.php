<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Theater;
use Illuminate\Database\Seeder;

class ShowtimeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds the Showtime table with movie_id, theater_id, show_date, show_time, available_seats, price.
     */
    public function run(): void
    {
        if (Movie::count() === 0) {
            $this->call(MovieSeeder::class);
        }
        if (Theater::count() === 0) {
            $this->call(TheaterSeeder::class);
        }

        $movies = Movie::all();
        $theaters = Theater::all();

        if ($movies->isEmpty() || $theaters->isEmpty()) {
            return;
        }

        $showtimes = [
            [
                'movie_id' => $movies[0]->movie_id, // Inception
                'theater_id' => $theaters[0]->theater_id,
                'show_date' => now()->addDays(1)->format('Y-m-d'),
                'show_time' => '14:30:00',
                'available_seats' => $theaters[0]->capacity - 2,
                'price' => 12.50,
            ],
            [
                'movie_id' => $movies[1]->movie_id, // Interstellar
                'theater_id' => $theaters[1]->theater_id,
                'show_date' => now()->addDays(1)->format('Y-m-d'),
                'show_time' => '18:00:00',
                'available_seats' => $theaters[1]->capacity,
                'price' => 15.00,
            ],
            [
                'movie_id' => $movies[2]->movie_id, // Dune: Part Two
                'theater_id' => $theaters[1]->theater_id,
                'show_date' => now()->addDays(2)->format('Y-m-d'),
                'show_time' => '20:30:00',
                'available_seats' => $theaters[1]->capacity - 1,
                'price' => 15.00,
            ],
            [
                'movie_id' => $movies[3]->movie_id, // The Dark Knight
                'theater_id' => $theaters[2]->theater_id,
                'show_date' => now()->addDays(2)->format('Y-m-d'),
                'show_time' => '19:00:00',
                'available_seats' => $theaters[2]->capacity,
                'price' => 20.00,
            ],
            [
                'movie_id' => $movies[4]->movie_id, // Oppenheimer
                'theater_id' => $theaters[0]->theater_id,
                'show_date' => now()->addDays(3)->format('Y-m-d'),
                'show_time' => '16:00:00',
                'available_seats' => $theaters[0]->capacity,
                'price' => 14.00,
            ],
        ];

        foreach ($showtimes as $st) {
            Showtime::firstOrCreate([
                'movie_id' => $st['movie_id'],
                'theater_id' => $st['theater_id'],
                'show_date' => $st['show_date'],
                'show_time' => $st['show_time'],
            ], $st);
        }
    }
}
