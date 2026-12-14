@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('header_title', 'Admin Dashboard')

@section('content')
{{-- Ringkasan Jumlah Data (Variasi Coklat Espresso, Mocca, Kuning, Karamel) --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm stat-card-espresso h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Total Data Film</h6>
                <h2 class="fw-bold mb-0 stat-value">{{ $totalFilm }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm stat-card-mocca h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Total Artikel / Berita</h6>
                <h2 class="fw-bold mb-0">{{ $totalArtikel }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm stat-card-yellow h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Film Sedang Hits</h6>
                <h2 class="fw-bold mb-0">{{ $totalHits }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm stat-card-caramel h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Total Users</h6>
                <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- Menu Pengelolaan Sistem --}}
<div class="card shadow-sm">
    <div class="card-header py-3" style="background-color: #F7EFE5;">
        <h5 class="fw-bold mb-0 text-dark">Menu Pengelolaan Sistem</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 rounded h-100 d-flex flex-column justify-content-between menu-tile-mocca">
                    <div>
                        <h6 class="fw-bold text-pf-brown">Kelola Data Film</h6>
                        <p class="text-muted small">Tambah, ubah, hapus data film bioskop, pilih genre terstruktur, dan upload gambar hingga 12 MB.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.films.index') }}" class="btn btn-primary btn-sm">Buka Menu</a>
                        <a href="{{ route('admin.films.create') }}" class="btn btn-outline-primary btn-sm">+ Tambah Film</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded h-100 d-flex flex-column justify-content-between menu-tile-mocca tile-yellow">
                    <div>
                        <h6 class="fw-bold text-pf-amber">Kelola Artikel / Berita</h6>
                        <p class="text-muted small">Publikasi dan perbarui artikel berita sinema serta ulasan film di Pustakafilm.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.artikel.index') }}" class="btn btn-theme-yellow btn-sm">Buka Menu</a>
                        <a href="{{ route('admin.artikel.create') }}" class="btn btn-theme-yellow-outline btn-sm">+ Tambah Artikel</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded h-100 d-flex flex-column justify-content-between menu-tile-mocca tile-mocca">
                    <div>
                        <h6 class="fw-bold text-pf-mocca">Kelola Users</h6>
                        <p class="text-muted small">Kelola akun administrator dan user menggunakan DataTables.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-theme-mocca btn-sm">Buka Menu</a>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-theme-mocca-outline btn-sm">+ Tambah User</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
