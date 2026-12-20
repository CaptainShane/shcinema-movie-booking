<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds the Movie table with title, genre, duration (mins), release_date, description, and image.
     */
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('movies');

        $movies = [
            [
                'title' => 'Inception',
                'genre' => 'Sci-Fi / Action',
                'duration' => 148,
                'release_date' => '2010-07-16',
                'description' => 'A thief who steals corporate secrets through dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                'image' => 'movies/inception.png',
                'colors' => [[15, 23, 42], [225, 29, 72]],
            ],
            [
                'title' => 'Interstellar',
                'genre' => 'Sci-Fi / Adventure',
                'duration' => 169,
                'release_date' => '2014-11-07',
                'description' => 'When Earth becomes uninhabitable in the future, a farmer and ex-NASA pilot is tasked to pilot a spacecraft along with a team of researchers to find a new planet for humans.',
                'image' => 'movies/interstellar.png',
                'colors' => [[17, 24, 39], [245, 158, 11]],
            ],
            [
                'title' => 'Dune: Part Two',
                'genre' => 'Sci-Fi / Drama',
                'duration' => 166,
                'release_date' => '2024-03-01',
                'description' => 'Paul Atreides unites with Chani and the Fremen while seeking revenge against the conspirators who destroyed his family.',
                'image' => 'movies/dune_part_two.png',
                'colors' => [[69, 26, 3], [234, 88, 12]],
            ],
            [
                'title' => 'The Dark Knight',
                'genre' => 'Action / Crime',
                'duration' => 152,
                'release_date' => '2008-07-18',
                'description' => 'When the menace known as the Joker wreaks havoc and chaos on Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.',
                'image' => 'movies/the_dark_knight.png',
                'colors' => [[9, 13, 22], [59, 130, 246]],
            ],
            [
                'title' => 'Oppenheimer',
                'genre' => 'Biography / Drama',
                'duration' => 180,
                'release_date' => '2023-07-21',
                'description' => 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.',
                'image' => 'movies/oppenheimer.png',
                'colors' => [[40, 16, 10], [249, 115, 22]],
            ],
            [
                'title' => 'Spider-Man: Across the Spider-Verse',
                'genre' => 'Animation / Action',
                'duration' => 140,
                'release_date' => '2023-06-02',
                'description' => 'Miles Morales catapults across the Multiverse, where he encounters a team of Spider-People charged with protecting its very existence.',
                'image' => 'movies/spider_verse.png',
                'colors' => [[24, 15, 45], [236, 72, 153]],
            ],
            [
                'title' => 'Avatar: The Way of Water',
                'genre' => 'Sci-Fi / Adventure',
                'duration' => 192,
                'release_date' => '2022-12-16',
                'description' => 'Jake Sully lives with his newfound family formed on the extrasolar moon Pandora. Once a familiar threat returns to finish what was previously started, Jake must work with Neytiri and the army of the Na\'vi race.',
                'image' => 'movies/avatar_way_of_water.png',
                'colors' => [[8, 47, 73], [6, 182, 212]],
            ],
        ];

        foreach ($movies as $movieData) {
            $colors = $movieData['colors'];
            unset($movieData['colors']);

            $this->generatePosterPng($movieData['image'], $movieData['title'], $movieData['genre'], $colors);

            Movie::updateOrCreate(
                ['title' => $movieData['title']],
                $movieData
            );
        }
    }

    /**
     * Generate a movie poster PNG file in storage/app/public/movies.
     */
    private function generatePosterPng(string $relativePath, string $title, string $genre, array $colors): void
    {
        $fullPath = Storage::disk('public')->path($relativePath);
        if (file_exists($fullPath) && filesize($fullPath) > 1000) {
            return;
        }
        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        if (function_exists('imagecreatetruecolor')) {
            $w = 300;
            $h = 420;
            $im = imagecreatetruecolor($w, $h);
            [$bgR, $bgG, $bgB] = $colors[0];
            [$acR, $acG, $acB] = $colors[1];

            for ($y = 0; $y < $h; $y++) {
                $ratio = $y / $h;
                $r = (int) ($bgR * (1 - $ratio * 0.4) + $acR * ($ratio * 0.4));
                $g = (int) ($bgG * (1 - $ratio * 0.4) + $acG * ($ratio * 0.4));
                $b = (int) ($bgB * (1 - $ratio * 0.4) + $acB * ($ratio * 0.4));
                $lineCol = imagecolorallocate($im, $r, $g, $b);
                imageline($im, 0, $y, $w, $y, $lineCol);
            }

            $accent = imagecolorallocate($im, $acR, $acG, $acB);
            $white = imagecolorallocate($im, 248, 250, 252);
            $muted = imagecolorallocate($im, 203, 213, 225);

            // Top & bottom border bars
            imagefilledrectangle($im, 0, 0, $w, 8, $accent);
            imagefilledrectangle($im, 0, $h - 8, $w, $h, $accent);
            imagerectangle($im, 14, 22, $w - 15, $h - 23, $accent);

            // Header badge
            imagestring($im, 3, 28, 38, 'SHCINEMA OFFICIAL POSTER', $accent);

            // Center emblem circle
            imagearc($im, 150, 175, 110, 110, 0, 360, $accent);
            imagearc($im, 150, 175, 86, 86, 0, 360, $white);
            imagestring($im, 5, 128, 167, 'FILM', $white);

            // Movie Title (wrapped)
            $lines = explode("\n", wordwrap(strtoupper($title), 22, "\n"));
            $ty = 275;
            foreach ($lines as $line) {
                imagestring($im, 5, 28, $ty, $line, $white);
                $ty += 22;
            }

            // Genre label
            imagestring($im, 3, 28, $h - 52, strtoupper($genre), $muted);

            imagepng($im, $fullPath);
            imagedestroy($im);
        } else {
            // Fallback minimal valid PNG
            $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
            file_put_contents($fullPath, $png);
        }
    }
}
