@extends('layouts.app')

@section('title', 'Profil Saya - ' . $profil['nama_aplikasi'])

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-7">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">
                    &larr; Kembali ke Dashboard
                </a>
            @else
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">
                    &larr; Kembali ke Beranda
                </a>
            @endauth
        </div>
        <div class="card shadow-sm overflow-hidden">
            <div class="card-header profile-banner-mocca text-center py-4">
                <img src="{{ asset('images/Profil Developer.png') }}"
                     alt="Foto {{ $profil['nama_mahasiswa'] }}"
                     class="rounded-circle mb-3"
                     style="width: 120px; height: 120px; object-fit: cover; object-position: center 20%; border: 3px solid #FFF8DC; box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);">
                <h3 class="mb-1 fw-bold text-white">{{ $profil['nama_mahasiswa'] }}</h3>
                <p class="small mb-2" style="color: #F3E4D4;">{{ $profil['tagline'] }}</p>
                <span class="badge badge-status-hits px-3 py-2">{{ $profil['status'] }}</span>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Nama Aplikasi</span>
                    <span class="fw-bold text-pf-brown">{{ $profil['nama_aplikasi'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Nama Mahasiswa</span>
                    <span class="fw-semibold text-dark">{{ $profil['nama_mahasiswa'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">NIM</span>
                    <span class="fw-semibold text-dark">{{ $profil['nim'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Kelas</span>
                    <span class="badge badge-status-unggulan px-3 py-2">{{ $profil['kelas'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Program Studi</span>
                    <span>{{ $profil['prodi'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Kampus</span>
                    <span>{{ $profil['kampus'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Email</span>
                    <span>{{ $profil['email'] }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
