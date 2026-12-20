<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds the Movie table with latest 2025-2026 releases and classic blockbusters with real poster images.
     */
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('movies');

        // Copy committed poster files into storage/app/public/movies if present
        $seedPostersDir = public_path('seed-posters');
        if (is_dir($seedPostersDir)) {
            foreach (glob($seedPostersDir . '/*') as $file) {
                $dest = Storage::disk('public')->path('movies/' . basename($file));
                if (!file_exists($dest)) {
                    copy($file, $dest);
                }
            }
        }

        $movies = [
            [
                'title' => 'Avengers: Doomsday',
                'genre' => 'Action / Sci-Fi',
                'duration' => 165,
                'release_date' => '2026-12-18',
                'description' => 'Earth\'s mightiest heroes reunite across collapsing realities to confront Doctor Doom and prevent the total destruction of the multiverse.',
                'image' => 'movies/avengers_doomsday.jpg',
            ],
            [
                'title' => 'Avatar: Fire and Ash',
                'genre' => 'Sci-Fi / Adventure',
                'duration' => 188,
                'release_date' => '2025-12-19',
                'description' => 'Jake Sully and Neytiri encounter a fierce volcanic Na\'vi clan known as the Ash People as new tensions ignite across Pandora.',
                'image' => 'movies/avatar_fire_and_ash.jpg',
            ],
            [
                'title' => 'Superman',
                'genre' => 'Action / Adventure',
                'duration' => 138,
                'release_date' => '2025-07-11',
                'description' => 'Clark Kent reconciles his Kryptonian heritage with his human upbringing as a reporter in Metropolis while standing as a beacon of hope.',
                'image' => 'movies/superman_2025.jpg',
            ],
            [
                'title' => 'Dune: Part Two',
                'genre' => 'Sci-Fi / Drama',
                'duration' => 166,
                'release_date' => '2024-03-01',
                'description' => 'Paul Atreides unites with Chani and the Fremen while seeking revenge against the conspirators who destroyed his family.',
                'image' => 'movies/dune_part_two.jpg',
            ],
            [
                'title' => 'Oppenheimer',
                'genre' => 'Biography / Drama',
                'duration' => 180,
                'release_date' => '2023-07-21',
                'description' => 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.',
                'image' => 'movies/oppenheimer.jpg',
            ],
            [
                'title' => 'Inception',
                'genre' => 'Sci-Fi / Action',
                'duration' => 148,
                'release_date' => '2010-07-16',
                'description' => 'A thief who steals corporate secrets through dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                'image' => 'movies/inception.jpg',
            ],
            [
                'title' => 'Interstellar',
                'genre' => 'Sci-Fi / Adventure',
                'duration' => 169,
                'release_date' => '2014-11-07',
                'description' => 'When Earth becomes uninhabitable in the future, a farmer and ex-NASA pilot is tasked to pilot a spacecraft along with a team of researchers to find a new planet for humans.',
                'image' => 'movies/interstellar.jpg',
            ],
            [
                'title' => 'The Dark Knight',
                'genre' => 'Action / Crime',
                'duration' => 152,
                'release_date' => '2008-07-18',
                'description' => 'When the menace known as the Joker wreaks havoc and chaos on Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.',
                'image' => 'movies/the_dark_knight.jpg',
            ],
            [
                'title' => 'Spider-Man: Across the Spider-Verse',
                'genre' => 'Animation / Action',
                'duration' => 140,
                'release_date' => '2023-06-02',
                'description' => 'Miles Morales catapults across the Multiverse, where he encounters a team of Spider-People charged with protecting its very existence.',
                'image' => 'movies/spider_verse.png',
            ],
            [
                'title' => 'Avatar: The Way of Water',
                'genre' => 'Sci-Fi / Adventure',
                'duration' => 192,
                'release_date' => '2022-12-16',
                'description' => 'Jake Sully lives with his newfound family formed on the extrasolar moon Pandora. Once a familiar threat returns, Jake must work with Neytiri and the army of the Na\'vi race.',
                'image' => 'movies/avatar_way_of_water.png',
            ],
        ];

        foreach ($movies as $movieData) {
            Movie::updateOrCreate(
                ['title' => $movieData['title']],
                $movieData
            );
        }
    }
}
