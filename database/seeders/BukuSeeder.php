<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var array<int, array{judul: string, harga: int, deskripsi: string}> $ceritaBukus */
        $ceritaBukus = [
            ['judul' => 'Laskar Pelangi', 'harga' => 95000, 'deskripsi' => 'Sepuluh anak dari Belitung bersekolah di sekolah sederhana dan berjuang meraih mimpi bersama guru-guru yang penuh dedikasi.'],
            ['judul' => 'Bumi Manusia', 'harga' => 125000, 'deskripsi' => 'Minke, pribumi terpelajar di masa kolonial, jatuh cinta pada Annelies dan menghadapi ketidakadilan hukum serta diskriminasi.'],
            ['judul' => 'Sang Alkemis', 'harga' => 65000, 'deskripsi' => 'Santiago, seorang penggembala dari Andalusia, mengikuti mimpinya mencari harta karun di Mesir.'],
            ['judul' => 'Harry Potter dan Batu Bertuah', 'harga' => 150000, 'deskripsi' => 'Harry mengetahui bahwa dirinya penyihir dan memulai pendidikan di Hogwarts, tempat ia menemukan rahasia tentang Batu Bertuah.'],
            ['judul' => 'The Hobbit', 'harga' => 135000, 'deskripsi' => 'Bilbo Baggins bergabung dengan Thorin dan para kurcaci dalam perjalanan untuk merebut kembali Erebor dari naga Smaug.'],
            ['judul' => 'Pride and Prejudice', 'harga' => 85000, 'deskripsi' => 'Elizabeth Bennet dan Mr. Darcy menghadapi prasangka, harga diri, serta tuntutan sosial dalam kisah romansa karya Jane Austen.'],
            ['judul' => 'To Kill a Mockingbird', 'harga' => 130000, 'deskripsi' => 'Scout Finch menyaksikan ayahnya membela Tom Robinson dalam perkara rasial di kota kecil Alabama pada era Depresi.'],
            ['judul' => 'Negeri 5 Menara', 'harga' => 90000, 'deskripsi' => 'Alif dan lima sahabatnya di Pondok Madani berpegang pada semboyan man jadda wajada untuk mengejar impian ke luar negeri.'],
            ['judul' => 'Laut Bercerita', 'harga' => 115000, 'deskripsi' => 'Biru Laut dan aktivis mahasiswa menghadapi represi politik Orde Baru, sementara keluarganya terus mencari kejelasan nasibnya.'],
            ['judul' => 'Perahu Kertas', 'harga' => 75000, 'deskripsi' => 'Kugy yang gemar menulis dongeng dan Keenan yang berbakat melukis menjalani persahabatan, cinta, serta pencarian jati diri.'],
            ['judul' => 'Danur', 'harga' => 60000, 'deskripsi' => 'Risa memiliki kemampuan melihat makhluk tak kasatmata dan menjalin persahabatan misterius dengan hantu anak-anak Belanda.'],
            ['judul' => 'Sewu Dino', 'harga' => 80000, 'deskripsi' => 'Sri bekerja merawat seorang gadis yang terkena santet kuno mematikan dan harus bertahan melewati ritual seribu hari.'],
        ];

        $sejarahBukus = [
            ['judul' => 'Sapiens: Riwayat Singkat Umat Manusia', 'harga' => 140000, 'deskripsi' => 'Yuval Noah Harari menelusuri perjalanan manusia dari pemburu-pengumpul hingga revolusi pertanian, ilmiah, dan industri.'],
            ['judul' => 'Guns, Germs, and Steel', 'harga' => 145000, 'deskripsi' => 'Jared Diamond menjelaskan bagaimana geografi, tanaman, dan hewan domestik membentuk perbedaan perkembangan peradaban dunia.'],
            ['judul' => 'Sejarah Indonesia Modern 1200-2008', 'harga' => 250000, 'deskripsi' => 'M.C. Ricklefs memaparkan sejarah Indonesia dari masuknya Islam, masa kolonial, kemerdekaan, hingga era reformasi.'],
            ['judul' => 'Sejarah Dunia yang Disembunyikan', 'harga' => 110000, 'deskripsi' => 'Jonathan Black mengulas sisi lain sejarah dunia lewat tradisi esoteris, mitos, dan kepercayaan kuno.'],
            ['judul' => 'Max Havelaar', 'harga' => 55000, 'deskripsi' => 'Multatuli mengkritik keras sistem tanam paksa dan penindasan pejabat kolonial terhadap rakyat pribumi di Lebak.'],
            ['judul' => 'Di Bawah Bendera Revolusi', 'harga' => 220000, 'deskripsi' => 'Kumpulan tulisan dan pidato Soekarno tentang nasionalisme, kemerdekaan, dan perjuangan bangsa Indonesia.'],
        ];

        $filsafatBukus = [
            ['judul' => 'Filosofi Teras', 'harga' => 100000, 'deskripsi' => 'Henry Manampiring memperkenalkan Stoisisme sebagai pegangan menghadapi emosi negatif dan hidup lebih tenang.'],
            ['judul' => 'Dunia Sophie', 'harga' => 120000, 'deskripsi' => 'Novel Jostein Gaarder tentang Sophie yang belajar sejarah filsafat Barat dari Yunani kuno hingga abad modern.'],
            ['judul' => 'Meditations', 'harga' => 45000, 'deskripsi' => 'Catatan pribadi Kaisar Marcus Aurelius tentang disiplin diri, kebajikan, dan cara menerima hal di luar kendali.'],
            ['judul' => 'The Republic', 'harga' => 95000, 'deskripsi' => 'Plato membahas keadilan, negara ideal, dan peran filsuf dalam memimpin melalui dialog Sokrates.'],
            ['judul' => 'Seni Berpikir Jernih', 'harga' => 70000, 'deskripsi' => 'Rolf Dobelli mengurai puluhan bias kognitif yang sering menjebak manusia saat mengambil keputusan sehari-hari.'],
            ['judul' => 'Animal Farm', 'harga' => 25000, 'deskripsi' => 'Satire politik karya George Orwell tentang hewan peternakan yang memberontak lalu terjebak dalam tirani baru.'],
        ];

        $sainsBukus = [
            ['judul' => 'A Brief History of Time', 'harga' => 105000, 'deskripsi' => 'Stephen Hawking menjelaskan asal-usul alam semesta, lubang hitam, dan hakikat waktu dengan bahasa yang mudah dipahami.'],
            ['judul' => 'Cosmos', 'harga' => 125000, 'deskripsi' => 'Carl Sagan mengajak pembaca menjelajahi sejarah alam semesta, bintang, dan tempat manusia di dalamnya.'],
            ['judul' => 'The Selfish Gene', 'harga' => 115000, 'deskripsi' => 'Richard Dawkins memandang evolusi dari sudut gen dan memperkenalkan konsep meme.'],
            ['judul' => 'Astrophysics for People in a Hurry', 'harga' => 85000, 'deskripsi' => 'Neil deGrasse Tyson merangkum konsep utama astrofisika, dari Big Bang hingga materi gelap, dalam bab-bab singkat.'],
            ['judul' => 'Asal-Usul Spesies', 'harga' => 195000, 'deskripsi' => 'Charles Darwin menguraikan teori evolusi melalui seleksi alam berdasarkan pengamatan panjang terhadap keragaman hayati.'],
            ['judul' => 'Ensiklopedia Astronomi Modern', 'harga' => 235000, 'deskripsi' => 'Panduan lengkap mengenai tata surya, galaksi, eksoplanet, dan teknologi teleskop antariksa terkini.'],
        ];

        $bukuEntries = array_merge($ceritaBukus, $sejarahBukus, $filsafatBukus, $sainsBukus);
        $genres = Genre::query()->get();
        $genreIDSByName = $genres->keyBy('name')->map(fn (Genre $genre): int => (int) $genre->getKey());

        $bukuGenresByTitle = [
            'Laskar Pelangi' => ['Fiksi'],
            'Bumi Manusia' => ['Fiksi', 'Sejarah', 'Romansa'],
            'Sang Alkemis' => ['Fiksi', 'Petualangan', 'Filsafat'],
            'Harry Potter dan Batu Bertuah' => ['Fantasi', 'Petualangan'],
            'The Hobbit' => ['Fantasi', 'Petualangan'],
            'Pride and Prejudice' => ['Romansa', 'Fiksi'],
            'To Kill a Mockingbird' => ['Fiksi'],
            'Negeri 5 Menara' => ['Fiksi'],
            'Laut Bercerita' => ['Fiksi', 'Sejarah'],
            'Perahu Kertas' => ['Romansa', 'Fiksi'],
            'Danur' => ['Horor'],
            'Sewu Dino' => ['Horor'],
            'Sapiens: Riwayat Singkat Umat Manusia' => ['Sejarah', 'Sains'],
            'Guns, Germs, and Steel' => ['Sejarah', 'Sains'],
            'Sejarah Indonesia Modern 1200-2008' => ['Sejarah'],
            'Sejarah Dunia yang Disembunyikan' => ['Sejarah', 'Filsafat'],
            'Max Havelaar' => ['Sejarah', 'Fiksi'],
            'Di Bawah Bendera Revolusi' => ['Sejarah'],
            'Filosofi Teras' => ['Filsafat'],
            'Dunia Sophie' => ['Filsafat', 'Fiksi'],
            'Meditations' => ['Filsafat'],
            'The Republic' => ['Filsafat'],
            'Seni Berpikir Jernih' => ['Filsafat'],
            'Animal Farm' => ['Fiksi', 'Filsafat'],
            'A Brief History of Time' => ['Sains'],
            'Cosmos' => ['Sains'],
            'The Selfish Gene' => ['Sains'],
            'Astrophysics for People in a Hurry' => ['Sains'],
            'Asal-Usul Spesies' => ['Sains'],
            'Ensiklopedia Astronomi Modern' => ['Sains'],
        ];
        $bukuEntriesByGenre = collect($bukuEntries)
            ->groupBy(fn(array $bukuEntry, int $index): int => $index % $genres->count());
        $seededBukus=collect();

        foreach ($bukuEntriesByGenre as $genreIndex => $genreBukuEntries) {
            $genre = $genres->get((int) $genreIndex);
            $createdBukus = Buku::factory()
                ->count($genreBukuEntries->count())
                ->sequence(...$genreBukuEntries->values()->all())
                ->for(Genre::factory())
                ->recycle($genre)
                ->tanpaThumbnail()
                ->create();
            $seededBukus = $seededBukus->concat($createdBukus);
        }

        foreach ($seededBukus as $buku) {
            $primaryGenreName = $bukuGenresByTitle[$buku->judul][0] ?? null;
            $primaryGenreId = $primaryGenreName !== null ? $genreIDSByName->get($primaryGenreName) : null;

            if ($primaryGenreId !== null) {
                $buku->update(['genre_id' => $primaryGenreId]);
            }
        }
    }
}
       

    


