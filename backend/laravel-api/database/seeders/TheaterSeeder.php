<?php

namespace Database\Seeders;

use App\Models\Theater;
use Illuminate\Database\Seeder;

class TheaterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds the Theater table with theater_name, location, capacity.
     */
    public function run(): void
    {
        $theaters = [
            [
                'theater_name' => 'Cinema Hall 1 - Dolby Atmos',
                'location' => 'Level 3, Grand Cineplex Mall',
                'capacity' => 30,
            ],
            [
                'theater_name' => 'IMAX Mega Screen',
                'location' => 'Level 4, North Wing',
                'capacity' => 30,
            ],
            [
                'theater_name' => 'VIP Premiere Lounge',
                'location' => 'Level 2, East Boulevard',
                'capacity' => 20,
            ],
            [
                'theater_name' => 'Starlight Cinema Hall 2',
                'location' => 'Level 3, South Wing',
                'capacity' => 25,
            ],
        ];

        foreach ($theaters as $theater) {
            Theater::firstOrCreate(
                ['theater_name' => $theater['theater_name']],
                $theater
            );
        }
    }
}
