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
        Genre::factory()
            ->count(8)
            ->sequence(
                ['name' => 'Fiksi'],
                ['name' => 'Fantasi'],
                ['name' => 'Romansa'],
                ['name' => 'Horor'],
                ['name' => 'Petualangan'],
                ['name' => 'Sejarah'],
                ['name' => 'Filsafat'],
                ['name' => 'Sains'],
            )
            ->create();
    }
}
