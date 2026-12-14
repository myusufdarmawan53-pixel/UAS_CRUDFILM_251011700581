<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FilmSeeder extends Seeder
{
    /**
     * Mengisi 21 data film bioskop Pustakafilm menggunakan gambar di public/images/ dan genre terstruktur.
     */
    public function run(): void
    {
        Film::truncate();

        $films = [
            [
                'id_film' => 'FLM-001',
                'source_file' => 'Avengers ENDGAME.png',
                'target_name' => 'avengers-endgame.png',
                'judul' => 'Avengers: Endgame',
                'genre' => 'Aksi',
                'sutradara' => 'Anthony & Joe Russo',
                'tahun_rilis' => 2019,
                'status_tayang' => 'hits',
                'deskripsi' => 'Para Avengers yang tersisa melancarkan misi perjalanan waktu terakhir demi membalikkan kehancuran akibat jentikan Thanos dan memulihkan keseimbangan alam semesta.',
            ],
            [
                'id_film' => 'FLM-002',
                'source_file' => 'GODZILLA MINUS ZERO.png',
                'target_name' => 'godzilla-minus-zero.png',
                'judul' => 'Godzilla Minus Zero',
                'genre' => 'Aksi',
                'sutradara' => 'Takashi Yamazaki',
                'tahun_rilis' => 2026,
                'status_tayang' => 'hits',
                'deskripsi' => 'Sekuel dramatis pasca kehancuran Jepang ketika ancaman kaiju raksasa Godzilla bangkit kembali dengan kekuatan dahsyat yang menguji ketahanan umat manusia.',
            ],
            [
                'id_film' => 'FLM-003',
                'source_file' => 'The odyssey.png',
                'target_name' => 'the-odyssey.png',
                'judul' => 'The Odyssey',
                'genre' => 'Petualangan',
                'sutradara' => 'Christopher Nolan',
                'tahun_rilis' => 2026,
                'status_tayang' => 'hits',
                'deskripsi' => 'Kisah epik mitologi Yunani tentang perjalanan panjang Odysseus selama sepuluh tahun melintasi lautan penuh bahaya demi kembali pulang ke kerajaan Ithaca.',
            ],
            [
                'id_film' => 'FLM-004',
                'source_file' => 'the shawshank redemption.png',
                'target_name' => 'the-shawshank-redemption.png',
                'judul' => 'The Shawshank Redemption',
                'genre' => 'Kriminal',
                'sutradara' => 'Frank Darabont',
                'tahun_rilis' => 1994,
                'status_tayang' => 'unggulan',
                'deskripsi' => 'Andy Dufresne, seorang bankir yang dijebloskan ke penjara atas tuduhan pembunuhan, membangun persahabatan erat bersama Red dan menjaga harapan menuju kebebasan.',
            ],
            [
                'id_film' => 'FLM-005',
                'source_file' => 'the fantastic 4 first steps.png',
                'target_name' => 'the-fantastic-4-first-steps.png',
                'judul' => 'The Fantastic Four: First Steps',
                'genre' => 'Sci-Fi',
                'sutradara' => 'Matt Shakman',
                'tahun_rilis' => 2025,
                'status_tayang' => 'unggulan',
                'deskripsi' => 'Berlatar dunia retro-futuristik era 1960-an, keluarga pahlawan super pertama Marvel harus melindungi Bumi dari ancaman kosmik Galactus dan Silver Surfer.',
            ],
            [
                'id_film' => 'FLM-006',
                'source_file' => 'Satan`s Slaves 2 Communion.png',
                'target_name' => 'satans-slaves-2-communion.png',
                'judul' => "Satan's Slaves 2: Communion",
                'genre' => 'Horor',
                'sutradara' => 'Joko Anwar',
                'tahun_rilis' => 2022,
                'status_tayang' => 'unggulan',
                'deskripsi' => 'Teror mencekam menghantui sebuah rumah susun tua yang terisolasi badai hebat, memaksa Rini dan adik-adiknya bertahan hidup dari sekte pengabdi setan.',
            ],
            [
                'id_film' => 'FLM-007',
                'source_file' => 'Satan`s Slaves.png',
                'target_name' => 'satans-slaves.png',
                'judul' => "Satan's Slaves (Pengabdi Setan)",
                'genre' => 'Horor',
                'sutradara' => 'Joko Anwar',
                'tahun_rilis' => 2017,
                'status_tayang' => 'unggulan',
                'deskripsi' => 'Sepeninggal sang ibu yang sakit bertahun-tahun, keluarga Suwono diteror penampakan gaib dan rahasia kelam persekutuan masa lalu yang mengancam nyawa mereka.',
            ],
            [
                'id_film' => 'FLM-008',
                'source_file' => 'FILOSOFI TERAS.png',
                'target_name' => 'filosofi-teras.png',
                'judul' => 'Filosofi Teras',
                'genre' => 'Drama',
                'sutradara' => 'Affandi Abdul Rachman',
                'tahun_rilis' => 2025,
                'status_tayang' => 'unggulan',
                'deskripsi' => 'Perjalanan seorang profesional muda menghadapi tekanan hidup dan kecemasan modern melalui penerapan prinsip filsafat Stoikisme dalam keseharian.',
            ],
            [
                'id_film' => 'FLM-009',
                'source_file' => 'CATATAN SI BOY REMASTER.png',
                'target_name' => 'catatan-si-boy-remaster.png',
                'judul' => 'Catatan Si Boy (Remastered)',
                'genre' => 'Drama',
                'sutradara' => 'Nasri Cheppy',
                'tahun_rilis' => 2024,
                'status_tayang' => 'unggulan',
                'deskripsi' => 'Edisi restorasi sinema legendaris Indonesia yang mengisahkan kehidupan Boy, mahasiswa tampan bersahaja di Jakarta, di tengah konflik cinta dan persahabatan.',
            ],
            [
                'id_film' => 'FLM-010',
                'source_file' => '3726 MDPL.png',
                'target_name' => '3726-mdpl.png',
                'judul' => '3726 MDPL',
                'genre' => 'Romansa',
                'sutradara' => 'Hendra Gunawan',
                'tahun_rilis' => 2024,
                'status_tayang' => 'tayang',
                'deskripsi' => 'Kisah perjalanan Rangga dan Andini menapaki jalur pendakian Gunung Rinjani hingga puncak 3.726 mdpl sambil menguji ketulusan cinta dan perjuangan hidup.',
            ],
            [
                'id_film' => 'FLM-011',
                'source_file' => 'CATATAN SI BOY.png',
                'target_name' => 'catatan-si-boy.png',
                'judul' => 'Catatan Si Boy',
                'genre' => 'Romansa',
                'sutradara' => 'Hanung Bramantyo',
                'tahun_rilis' => 2023,
                'status_tayang' => 'tayang',
                'deskripsi' => 'Adaptasi modern kisah ikonik Boy ketika hubungannya bersama Nuke terhalang restu keluarga, memicu dilema batin saat sosok Vera hadir dalam hidupnya.',
            ],
            [
                'id_film' => 'FLM-012',
                'source_file' => 'DATANG AKAN PERGI.png',
                'target_name' => 'datang-akan-pergi.png',
                'judul' => 'Datang Akan Pergi',
                'genre' => 'Drama',
                'sutradara' => 'Yandy Laurens',
                'tahun_rilis' => 2025,
                'status_tayang' => 'tayang',
                'deskripsi' => 'Drama emosional yang merefleksikan makna pertemuan, pengorbanan, dan keikhlasan melepaskan orang tercinta di tengah ritme kehidupan metropolitan.',
            ],
            [
                'id_film' => 'FLM-013',
                'source_file' => 'NINGSIH.png',
                'target_name' => 'ningsih.png',
                'judul' => 'Ningsih',
                'genre' => 'Misteri',
                'sutradara' => 'Rizal Mantovani',
                'tahun_rilis' => 2025,
                'status_tayang' => 'tayang',
                'deskripsi' => 'Teror mistis menyelimuti sebuah rumah peninggalan keluarga di pedesaan Jawa saat rahasia tragis masa lalu sosok Ningsih perlahan tersingkap.',
            ],
            [
                'id_film' => 'FLM-014',
                'source_file' => 'Percy Jackson and the olympians.png',
                'target_name' => 'percy-jackson-and-the-olympians.png',
                'judul' => 'Percy Jackson and the Olympians',
                'genre' => 'Fantasi',
                'sutradara' => 'James Bobin',
                'tahun_rilis' => 2024,
                'status_tayang' => 'tayang',
                'deskripsi' => 'Seorang remaja menemukan jati dirinya sebagai putra setengah dewa Poseidon dan harus menempuh misi berbahaya melintasi Amerika untuk menemukan petir Zeus.',
            ],
            [
                'id_film' => 'FLM-015',
                'source_file' => 'Pulang Kampung.png',
                'target_name' => 'pulang-kampung.png',
                'judul' => 'Pulang Kampung',
                'genre' => 'Komedi',
                'sutradara' => 'Bene Dion Rajagukguk',
                'tahun_rilis' => 2025,
                'status_tayang' => 'tayang',
                'deskripsi' => 'Kisah hangat dan jenaka seorang perantau yang akhirnya pulang ke kampung halaman demi memperbaiki hubungan keluarga serta menemukan kembali arti rumah.',
            ],
            [
                'id_film' => 'FLM-016',
                'source_file' => 'Avengers Doomsday.png',
                'target_name' => 'avengers-doomsday.png',
                'judul' => 'Avengers: Doomsday',
                'genre' => 'Aksi',
                'sutradara' => 'Anthony & Joe Russo',
                'tahun_rilis' => 2026,
                'status_tayang' => 'segera',
                'deskripsi' => 'Para pahlawan lintas semesta bersatu menghadapi ancaman terbesar Doctor Doom yang berniat menguasai dan meruntuhkan tatanan multiverse.',
            ],
            [
                'id_film' => 'FLM-017',
                'source_file' => 'Dune Part 3.png',
                'target_name' => 'dune-part-3.png',
                'judul' => 'Dune: Part Three',
                'genre' => 'Sci-Fi',
                'sutradara' => 'Denis Villeneuve',
                'tahun_rilis' => 2026,
                'status_tayang' => 'segera',
                'deskripsi' => 'Kelanjutan kisah Paul Atreides yang menghadapi beban takhta kaisar di planet gurun Arrakis serta pergolakan politik dan perang suci antar-galaksi.',
            ],
            [
                'id_film' => 'FLM-018',
                'source_file' => 'Spiderman Brand new day.png',
                'target_name' => 'spiderman-brand-new-day.png',
                'judul' => 'Spider-Man: Brand New Day',
                'genre' => 'Aksi',
                'sutradara' => 'Destin Daniel Cretton',
                'tahun_rilis' => 2026,
                'status_tayang' => 'segera',
                'deskripsi' => 'Memulai babak hidup baru sebagai pahlawan anonim di New York, Peter Parker menghadapi musuh baru yang menguji tanggung jawab dan pengorbanannya.',
            ],
            [
                'id_film' => 'FLM-019',
                'source_file' => 'Satan`s Slaves origin.png',
                'target_name' => 'satans-slaves-origin.png',
                'judul' => "Satan's Slaves: Origin",
                'genre' => 'Thriller',
                'sutradara' => 'Joko Anwar',
                'tahun_rilis' => 2026,
                'status_tayang' => 'segera',
                'deskripsi' => 'Prekuel mencekam yang menelusuri awal mula perjanjian terlarang Mawarni dengan sekte rahasia sebelum kutukan menghantui keluarganya.',
            ],
            [
                'id_film' => 'FLM-020',
                'source_file' => 'ASTERIX THE KINGDOM OF NUBIA.png',
                'target_name' => 'asterix-the-kingdom-of-nubia.png',
                'judul' => 'Asterix: The Kingdom of Nubia',
                'genre' => 'Animasi',
                'sutradara' => 'Alexandre Heboyan',
                'tahun_rilis' => 2026,
                'status_tayang' => 'segera',
                'deskripsi' => 'Petualangan animasi terbaru Asterix dan Obelix menempuh ekspedisi jauh menuju Kerajaan Nubia demi menemukan ramuan ajaib penyelamat desa mereka.',
            ],
            [
                'id_film' => 'FLM-021',
                'source_file' => 'WILDWOOD.png',
                'target_name' => 'wildwood.png',
                'judul' => 'Wildwood',
                'genre' => 'Animasi',
                'sutradara' => 'Travis Knight',
                'tahun_rilis' => 2026,
                'status_tayang' => 'segera',
                'deskripsi' => 'Film animasi stop-motion tentang Prue McKeel yang memasuki hutan terlarang penuh sihir dan makhluk misterius demi menyelamatkan adik bayinya.',
            ],
        ];

        Storage::disk('public')->makeDirectory('films');

        foreach ($films as $item) {
            $relativePath = 'films/'.$item['target_name'];
            $sourcePath = public_path('images/'.$item['source_file']);
            $destinationPath = Storage::disk('public')->path($relativePath);

            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $destinationPath);
            }

            Film::create([
                'id_film' => $item['id_film'],
                'gambar' => $relativePath,
                'judul' => $item['judul'],
                'genre' => $item['genre'],
                'sutradara' => $item['sutradara'],
                'tahun_rilis' => $item['tahun_rilis'],
                'status_tayang' => $item['status_tayang'],
                'deskripsi' => $item['deskripsi'],
            ]);
        }
    }
}
