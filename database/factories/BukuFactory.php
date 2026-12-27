<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->randomElement([
                'Critical Eleven',
                'Bumi (Tere Liye)',
                'Dune',
                'Pembunuhan di Orient Express ',
                'Sewu Dino',
                'Laut Bercerita',
                'Keajaiban Toko Kelontong Namiya',
                'Cantik Itu Luka',
                'Riwayat Singkat Umat Manusia',
                'Dia adalah Dilanku Tahun 1990',
                'The Silent Patient',
                'Robohnya Surau Kami',
                'Persepolis',
                'Cosmos',
                'Perahu Kertas',
                'Aroma Karsa',
                'Supernova: Ksatria, Puteri, dan Bintang Jatuh',
                'Detektif Conan Lokal: Misteri Patung Garam',
                'Katarsis',
                'Danur',
            ]),
            'harga' => fake()->numberBetween(5, 50) * 5000,
            'deskripsi' => fake()->randomElement([
                'Kisah cinta Ale dan Anya yang bertemu di pesawat dari Jakarta ke Sydney, lalu menghadapi duka besar yang menguji pernikahan mereka.',
                'Petualangan remaja bernama Raib yang bisa menghilang dan terseret ke dunia paralel bernama Klan Bulan dengan kekuatan magis.',
                'Perebutan kekuasaan antarbangsawan di planet gurun Arrakis yang menjadi satu-satunya sumber zat paling berharga di alam semesta.',
                'Detektif Hercule Poirot menyelidiki pembunuhan seorang penumpang di kereta api mewah yang terjebak badai salju.',
                'Seorang terapis berusaha mengungkap alasan seorang pelukis terkenal membisu total setelah menembak mati suaminya.',
                'Sri diterima bekerja merawat seorang gadis yang terkena santet mematikan bernama Sewu Dino dan harus bertahan selama 1.000 hari.',
            ]),
            'genre_id' => Genre::query()->inRandomOrder()->value('id') ?? Genre::factory(),
            'gambar_cover' => null,
        ];
    }

    public function tanpaThumbnail(): static
    {
        return $this->state(fn (array $attributes) => [
            'gambar_cover' => null,
        ]);
    }

}
