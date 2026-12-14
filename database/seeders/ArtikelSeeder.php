<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ArtikelSeeder extends Seeder
{
    /**
     * Mengisi data artikel awal seputar dunia film untuk halaman Artikel Pustakafilm.
     */
    public function run(): void
    {
        Artikel::truncate();

        $articles = [
            [
                'judul' => 'Gelombang Baru Sinema Indonesia: Dari Horor Klasik hingga Drama Gunung',
                'kategori' => 'Berita Sinema',
                'penulis' => 'Muhamad Yusuf Darmawan',
                'source_file' => '3726 MDPL.png',
                'target_name' => 'artikel-sinema-indonesia.png',
                'isi' => "Industri perfilman Indonesia dalam beberapa tahun terakhir menunjukkan perkembangan yang sangat pesat baik dari segi kualitas sinematografi maupun keragaman tema cerita. Penonton kini tidak hanya disuguhi film horor populer seperti seri Pengabdi Setan, tetapi juga drama inspiratif dan romansa berlatar alam Nusantara seperti 3726 MDPL serta adaptasi buku Filosofi Teras.\n\nKehadiran berbagai rumah produksi independen dan sutradara muda berbakat turut memperkaya pilihan tontonan di bioskop nasional. Melalui katalog terstruktur di Pustakafilm, penikmat film dapat menelusuri kategori genre maupun status tayang dengan lebih mudah dan rapi.",
            ],
            [
                'judul' => 'Mengulas Daya Tarik Film Epik dan Sci-Fi yang Paling Dinantikan Tahun Ini',
                'kategori' => 'Ulasan Film',
                'penulis' => 'Tim Redaksi Pustakafilm',
                'source_file' => 'Dune Part 3.png',
                'target_name' => 'artikel-epik-scifi.png',
                'isi' => "Film bergenre fiksi ilmiah dan petualangan epik kembali mendominasi layar lebar global. Karya-karya berskala besar seperti The Odyssey garapan Christopher Nolan, Dune: Part Three, hingga kembalinya Avengers dalam Avengers: Doomsday menghadirkan pengalaman audio-visual megah yang dirancang khusus untuk layar bioskop.\n\nSelain efek visual mutakhir, kekuatan utama deretan film tersebut terletak pada pembangunan dunia (world-building) dan konflik karakter yang mendalam. Tidak heran jika judul-judul tersebut masuk ke daftar unggulan dan segera tayang yang paling banyak dicari di Pustakafilm.",
            ],
            [
                'judul' => '5 Rekomendasi Film Akhir Pekan untuk Semua Suasana Hati',
                'kategori' => 'Rekomendasi Tontonan',
                'penulis' => 'Muhamad Yusuf Darmawan',
                'source_file' => 'the shawshank redemption.png',
                'target_name' => 'artikel-rekomendasi-film.png',
                'isi' => "Bingung memilih tontonan untuk mengisi waktu luang akhir pekan? Pustakafilm merangkum lima judul lintas genre yang wajib masuk daftar tontonan Anda.\n\n1. The Shawshank Redemption (Drama) untuk kisah persahabatan dan harapan yang tak lekang waktu.\n2. Avengers: Endgame (Aksi) bagi pencinta pertempuran superhero berskala kolosal.\n3. Catatan Si Boy (Romansa) untuk bernostalgia dengan kisah klasik anak muda ibu kota.\n4. Pulang Kampung (Komedi) untuk tawa hangat bersama keluarga.\n5. Wildwood (Animasi) untuk petualangan fantasi penuh imajinasi.",
            ],
            [
                'judul' => 'Mengenal Sentuhan Penyutradaraan Joko Anwar dalam Horor Modern Indonesia',
                'kategori' => 'Profil Sineas',
                'penulis' => 'Tim Redaksi Pustakafilm',
                'source_file' => 'Satan`s Slaves 2 Communion.png',
                'target_name' => 'artikel-joko-anwar.png',
                'isi' => "Nama Joko Anwar telah menjadi salah satu ikon penting kebangkitan film horor berkualitas di Indonesia. Lewat Satan's Slaves (Pengabdi Setan) dan sekuelnya Satan's Slaves 2: Communion, ia membuktikan bahwa ketegangan horor dapat dibangun melalui atmosfer mencekam, tata suara presisi, serta drama keluarga yang kuat.\n\nKini para penggemar menantikan babak prekuel bertajuk Satan's Slaves: Origin yang dijanjikan akan mengupas akar misteri sekte pengabdi setan sejak dekade awal.",
            ],
        ];

        Storage::disk('public')->makeDirectory('artikel');

        foreach ($articles as $item) {
            $relativePath = 'artikel/'.$item['target_name'];
            $sourcePath = public_path('images/'.$item['source_file']);
            $destinationPath = Storage::disk('public')->path($relativePath);

            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $destinationPath);
            }

            Artikel::create([
                'judul' => $item['judul'],
                'kategori' => $item['kategori'],
                'isi' => $item['isi'],
                'gambar' => $relativePath,
                'penulis' => $item['penulis'],
            ]);
        }
    }
}
