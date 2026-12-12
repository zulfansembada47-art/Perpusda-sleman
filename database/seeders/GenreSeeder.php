<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $namaGenreList = [
            'Cerita',
            'Sejarah',
            'Filsafat',
            'Sains',
        ];

        foreach ($namaGenreList as $namaGenre) {
            Genre::firstOrCreate(['name' => $namaGenre]);
        }
    }
}
