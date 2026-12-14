@extends('layouts.dashboard')

@section('title', 'Dashboard User')
@section('header_title', 'User Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm stat-card-espresso h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Total Katalog Film</h6>
                <h2 class="fw-bold mb-0 stat-value">{{ $totalFilm }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm stat-card-mocca h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Sudah Tayang</h6>
                <h2 class="fw-bold mb-0">{{ $totalTayang }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm stat-card-yellow h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Film Unggulan</h6>
                <h2 class="fw-bold mb-0">{{ $totalUnggulan }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm stat-card-caramel h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Sedang Hits</h6>
                <h2 class="fw-bold mb-0">{{ $totalHits }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3" style="background-color: #F7EFE5;">
        <h5 class="fw-bold mb-0 text-dark">Menu Akun Pengguna</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 rounded h-100 d-flex flex-column justify-content-between menu-tile-mocca">
                    <div>
                        <h6 class="fw-bold text-pf-brown">Profil Saya</h6>
                        <p class="text-muted small">Lihat informasi profil aplikasi Pustakafilm dan biodata pengembang.</p>
                    </div>
                    <div>
                        <a href="{{ route('profile') }}" class="btn btn-primary btn-sm">Lihat Profil Saya</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded h-100 d-flex flex-column justify-content-between menu-tile-mocca tile-yellow">
                    <div>
                        <h6 class="fw-bold text-pf-amber">Ubah Profil</h6>
                        <p class="text-muted small">Perbarui nama, nomor telepon, alamat, dan kata sandi akun Anda.</p>
                    </div>
                    <div>
                        <a href="{{ route('user.profile') }}" class="btn btn-theme-yellow btn-sm">Ubah Profil</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded h-100 d-flex flex-column justify-content-between menu-tile-mocca tile-mocca">
                    <div>
                        <h6 class="fw-bold text-pf-mocca">Info Akses &amp; API Token</h6>
                        <p class="text-muted small">
                            Role: <strong class="text-uppercase text-pf-brown">{{ $user->role }}</strong><br>
                            Status API Token: <strong>{{ session('api_token') ? 'Aktif' : 'Tidak aktif' }}</strong>
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('home') }}" class="btn btn-theme-mocca btn-sm">Lihat Website</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header py-3" style="background-color: #F7EFE5;">
        <h5 class="fw-bold mb-0 text-dark">Informasi Akun Aktif</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="p-3 rounded border" style="background-color: #FAF3EB;">
                    <small class="text-muted d-block">Nama Lengkap</small>
                    <strong class="text-dark">{{ $user->name }}</strong>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded border" style="background-color: #FAF3EB;">
                    <small class="text-muted d-block">Email</small>
                    <strong class="text-dark">{{ $user->email }}</strong>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded border" style="background-color: #FAF3EB;">
                    <small class="text-muted d-block">No. Telepon</small>
                    <strong class="text-dark">{{ $user->phone ?: '-' }}</strong>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded border" style="background-color: #FAF3EB;">
                    <small class="text-muted d-block">Alamat</small>
                    <strong class="text-dark">{{ $user->address ?: '-' }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
