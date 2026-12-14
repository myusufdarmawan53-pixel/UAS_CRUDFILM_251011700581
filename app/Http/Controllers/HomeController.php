<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama Pustakafilm beserta Hero Banner,
     * pengelompokan film berdasarkan status tayang, artikel terbaru, dan About Us.
     */
    public function index(): View
    {
        $hitsFilms = Film::where('status_tayang', 'hits')->latest()->get();

        if ($hitsFilms->isEmpty()) {
            $hitsFilms = Film::latest()->take(2)->get();
        }

        $unggulanFilms = Film::where('status_tayang', 'unggulan')->latest()->get();
        $tayangFilms = Film::where('status_tayang', 'tayang')->latest()->get();
        $segeraFilms = Film::where('status_tayang', 'segera')->latest()->get();
        $extraCatalogFilms = Film::latest()->get();
        $daftarArtikel = Artikel::latest()->take(3)->get();

        return view('home', compact(
            'hitsFilms',
            'unggulanFilms',
            'tayangFilms',
            'segeraFilms',
            'extraCatalogFilms',
            'daftarArtikel'
        ));
    }

    /**
     * Menampilkan halaman Katalog Film beserta filter Kategori Status Tayang dan Genre terstruktur.
     */
    public function catalog(Request $request): View
    {
        $statusFilter = $request->query('status', 'semua');
        $genreFilter = $request->query('genre', 'semua');
        $searchQuery = trim((string) $request->query('q', ''));

        $query = Film::latest();

        if ($statusFilter !== 'semua' && array_key_exists($statusFilter, Film::STATUS_OPTIONS)) {
            $query->where('status_tayang', $statusFilter);
        }

        if ($genreFilter !== 'semua' && in_array($genreFilter, Film::GENRE_OPTIONS, true)) {
            $query->where('genre', 'like', '%'.$genreFilter.'%');
        }

        if ($searchQuery !== '') {
            $query->where(function ($subQuery) use ($searchQuery): void {
                $subQuery->where('judul', 'like', '%'.$searchQuery.'%')
                    ->orWhere('genre', 'like', '%'.$searchQuery.'%')
                    ->orWhere('sutradara', 'like', '%'.$searchQuery.'%')
                    ->orWhere('id_film', 'like', '%'.$searchQuery.'%');
            });
        }

        $films = $query->get();
        $statusOptions = Film::STATUS_OPTIONS;
        $genreOptions = Film::GENRE_OPTIONS;

        return view('films.catalog', compact(
            'films',
            'statusOptions',
            'genreOptions',
            'statusFilter',
            'genreFilter',
            'searchQuery'
        ));
    }

    /**
     * Menampilkan daftar artikel & berita seputar perfilman.
     */
    public function articles(): View
    {
        $daftarArtikel = Artikel::latest()->get();

        return view('page.articles', compact('daftarArtikel'));
    }

    /**
     * Menampilkan detail satu artikel perfilman.
     */
    public function articleDetail(Artikel $artikel): View
    {
        return view('page.article-detail', compact('artikel'));
    }

    /**
     * Menampilkan halaman Profil Mahasiswa pengembang Pustakafilm.
     */
    public function profile(): View
    {
        $profil = [
            'nama_aplikasi' => 'Pustakafilm',
            'tagline' => 'Katalog & Manajemen Data Film Bioskop Terstruktur',
            'nama_mahasiswa' => 'Muhamad Yusuf Darmawan',
            'nim' => '251011700581',
            'kelas' => '03SIFM002',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang',
            'email' => 'admin@pustakafilm.com',
            'status' => 'Proyek UAS Pemrograman Web Laravel',
        ];

        return view('page.profile', compact('profil'));
    }

    /**
     * Menampilkan halaman About Us Pustakafilm.
     */
    public function about(): View
    {
        $totalFilms = Film::count();
        $totalGenres = Film::distinct('genre')->count('genre');
        $totalArtikel = Artikel::count();

        return view('about', compact('totalFilms', 'totalGenres', 'totalArtikel'));
    }
}
