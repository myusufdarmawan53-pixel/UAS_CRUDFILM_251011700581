@extends('layouts.app')

@section('title', 'About - Pustakafilm')

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-8">
        <div class="card shadow-sm p-4 mb-4 about-mocca-box">
            <h2 class="fw-bold text-dark mb-3">Tentang <span class="text-pf-brown">Pustakafilm</span></h2>
            <p class="text-secondary lh-base">
                <strong>Pustakafilm</strong> Pustakafilm merupakan aplikasi berbasis Laravel untuk mengelola dan menampilkan katalog film bioskop. Tampilannya dibuat rapi dan mudah dibaca, lengkap dengan detail seperti kode unik film, poster resmi, genre, sutradara, tahun rilis, status tayang, hingga sinopsis.

            </p>
            <p class="text-secondary lh-base">
                Untuk keamanannya, aplikasi ini menggunakan autentikasi session yang membagi hak akses dashboard secara terpisah antara Admin dan User.
            </p>

            <hr class="my-4">

            <div class="row g-3 text-center">
                <div class="col-md-4">
                    <div class="p-3 rounded h-100 about-stat-yellow">
                        <h3 class="fw-bold text-pf-amber mb-1">{{ $totalFilms }}</h3>
                        <small class="text-dark fw-semibold">Total Film di Katalog</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded h-100 about-stat-mocca">
                        <h3 class="fw-bold text-pf-brown mb-1">{{ $totalGenres }}</h3>
                        <small class="text-dark fw-semibold">Kategori Genre Aktif</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded h-100 about-stat-brown">
                        <h3 class="fw-bold text-pf-yellow mb-1">{{ $totalArtikel }}</h3>
                        <small class="opacity-75">Artikel &amp; Berita Film</small>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="small text-muted">
                <strong>Catatan Akademik:</strong> Aplikasi <strong>Pustakafilm</strong> (<code>crud_uas_251011700581</code>) ini dikembangkan oleh <strong>Muhamad Yusuf Darmawan</strong> (NIM: <strong>251011700581</strong>, Kelas: <strong>03SIFM002</strong>) pada Program Studi Sistem Informasi, Universitas Pamulang.
            </div>
        </div>
    </div>
</div>
@endsection
