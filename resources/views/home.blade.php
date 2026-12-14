@extends('layouts.app')

@section('title', 'Pustakafilm - Katalog & Data Film Bioskop')

@section('content')
{{-- ========================================================
     1. BANNER HERO / SCREEN PENAMPIL FILM HITS
     ======================================================== --}}
<div class="my-4">
    <div class="card shadow-lg text-white overflow-hidden hero-mocca-card">
        <div class="card-body p-4 p-md-5">
            @if ($hitsFilms->isNotEmpty())
                <div id="heroFilmCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000">
                    <div class="carousel-inner">
                        @foreach ($hitsFilms as $index => $heroFilm)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="row align-items-center g-4">
                                    <div class="col-md-4 text-center">
                                        <img src="{{ asset('storage/' . $heroFilm->gambar) }}"
                                             alt="{{ $heroFilm->judul }}"
                                             class="img-fluid hero-poster-frame"
                                             style="max-height: 340px; width: 100%; object-fit: cover;">
                                    </div>
                                    <div class="col-md-8">
                                        <span class="badge badge-status-hits mb-2 px-3 py-2 text-uppercase shadow-sm">
                                            Sedang Hits di Pustakafilm
                                        </span>
                                        <h1 class="fw-bold display-6 text-white mb-2">{{ $heroFilm->judul }}</h1>
                                        <p class="small mb-2" style="color: #E8D5C4;">
                                            Genre: <strong class="text-pf-yellow">{{ $heroFilm->genre }}</strong> &bull; Sutradara: <strong class="text-white">{{ $heroFilm->sutradara }}</strong> &bull; {{ $heroFilm->tahun_rilis }}
                                        </p>
                                        <p class="mb-4" style="max-width: 650px; color: #FAF0E4;">
                                            {{ $heroFilm->deskripsi ?: 'Temukan informasi lengkap dan sinopsis film pilihan hanya di Pustakafilm.' }}
                                        </p>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ route('films.show', $heroFilm) }}" class="btn btn-theme-yellow px-4 shadow-sm">
                                                Lihat Detail Film
                                            </a>
                                            <a href="{{ route('films.catalog') }}" class="btn btn-outline-light fw-semibold px-4">
                                                Buka Katalog Film
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($hitsFilms->count() > 1)
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top border-warning border-opacity-25">
                            <div class="small" style="color: #E8D5C4;">
                                Proyek UAS: <strong class="text-pf-yellow">Muhamad Yusuf Darmawan</strong> (NIM: <strong class="text-white">251011700581</strong> &bull; Kelas: <strong class="text-white">03SIFM002</strong>)
                            </div>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach ($hitsFilms as $index => $heroFilm)
                                    <button type="button"
                                            class="btn btn-sm hero-switch-btn {{ $index === 0 ? 'active-hero' : 'inactive-hero' }}"
                                            data-slide-to="{{ $index }}">
                                        {{ $index + 1 }}. {{ Str::limit($heroFilm->judul, 16) }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center py-4">
                    <h1 class="fw-bold display-5 text-pf-yellow mb-2">Selamat Datang di Pustakafilm</h1>
                    <p class="mb-3" style="color: #FAF0E4;">Katalog dan manajemen data film bioskop oleh Muhamad Yusuf Darmawan (NIM: 251011700581 &bull; Kelas: 03SIFM002).</p>
                    <a href="{{ route('films.catalog') }}" class="btn btn-theme-yellow fw-semibold">Lihat Katalog Film</a>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ========================================================
     2. KELOMPOK PILIHAN FILM 
     ======================================================== --}}
@php
    $filmGroups = [
        [
            'id' => 'unggulan',
            'title' => 'Film Unggulan',
            'subtitle' => 'Koleksi film pilihan terbaik di Pustakafilm',
            'items' => $unggulanFilms,
            'bar_class' => 'accent-yellow',
            'btn_class' => 'btn-theme-yellow-outline',
        ],
        [
            'id' => 'tayang',
            'title' => 'Sudah Tayang / Tersedia',
            'subtitle' => 'Daftar film yang saat ini tersedia di katalog tayang',
            'items' => $tayangFilms,
            'bar_class' => 'accent-mocca',
            'btn_class' => 'btn-theme-mocca-outline',
        ],
        [
            'id' => 'segera',
            'title' => 'Menarik, Terbaru & Akan Segera Tayang',
            'subtitle' => 'Rilisan terbaru yang segera hadir di layar bioskop',
            'items' => $segeraFilms,
            'bar_class' => 'accent-brown',
            'btn_class' => 'btn-outline-primary',
        ],
    ];
@endphp

@foreach ($filmGroups as $group)
    <div class="my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="section-heading-bar {{ $group['bar_class'] }}">
                <h3 class="fw-bold text-dark mb-0">{{ $group['title'] }}</h3>
                <small class="text-muted">{{ $group['subtitle'] }}</small>
            </div>
            <a href="{{ route('films.catalog', ['status' => $group['id']]) }}" class="btn {{ $group['btn_class'] }} btn-sm">
                Lihat di Katalog &rarr;
            </a>
        </div>

        <div class="row g-4">
            @forelse ($group['items'] as $index => $film)
                <div class="col-md-4 col-sm-6 {{ $index >= 3 ? 'd-none extra-film-card' : '' }}">
                    @include('partials.film-card', ['film' => $film])
                </div>
            @empty
                <div class="col-12 text-center py-4 bg-white rounded shadow-sm">
                    <p class="text-muted mb-0">Belum ada data film untuk kategori {{ $group['title'] }}.</p>
                </div>
            @endforelse
        </div>
    </div>
@endforeach

{{-- ========================================================
     3. TOMBOL "TAMPILKAN LEBIH BANYAK LAGI" 
     ======================================================== --}}
<div class="my-4 text-center">
    <button type="button" id="btnTampilkanLebihBanyak" class="btn btn-theme-yellow px-4 py-2 shadow-sm">
        Tampilkan Lebih Banyak Lagi
    </button>
</div>

<div id="extraFilmsDrawer" class="my-4" style="display: none;">
    <div class="card shadow-sm p-4 drawer-mocca-box">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-heading-bar accent-brown">
                <h4 class="fw-bold text-dark mb-0">Semua Koleksi Katalog Pustakafilm</h4>
                <small class="text-muted">Menampilkan seluruh film dari semua kategori tayang dan genre</small>
            </div>
            <a href="{{ route('films.catalog') }}" class="btn btn-primary btn-sm">Buka Katalog</a>
        </div>
        <div class="row g-4">
            @foreach ($extraCatalogFilms as $extraFilm)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    @include('partials.film-card', ['film' => $extraFilm])
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ========================================================
     4. ARTIKEL & BERITA TERBARU
     ======================================================== --}}
@if (isset($daftarArtikel) && $daftarArtikel->isNotEmpty())
<div class="my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="section-heading-bar accent-yellow">
            <h3 class="fw-bold text-dark mb-0">Artikel &amp; Berita Film</h3>
            <small class="text-muted">Ulasan, berita sinema, dan rekomendasi tontonan dari Pustakafilm</small>
        </div>
        <a href="{{ route('articles.index') }}" class="btn btn-theme-mocca-outline btn-sm">
            Semua Artikel &rarr;
        </a>
    </div>

    <div class="row g-4">
        @foreach ($daftarArtikel as $artikel)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm article-card-mocca">
                    @if ($artikel->gambar)
                        <img src="{{ asset('storage/' . $artikel->gambar) }}"
                             alt="{{ $artikel->judul }}"
                             class="card-img-top"
                             style="height: 185px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div>
                            <span class="badge badge-article-yellow mb-2">{{ $artikel->kategori }}</span>
                        </div>
                        <h6 class="card-title fw-bold text-dark">{{ $artikel->judul }}</h6>
                        <p class="card-text text-muted small flex-grow-1">
                            {{ Str::limit($artikel->isi, 90) }}
                        </p>
                        <a href="{{ route('articles.show', $artikel) }}" class="btn btn-outline-primary btn-sm mt-2 fw-semibold">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- ========================================================
     5. ABOUT US
     ======================================================== --}}
<div id="about-us" class="my-5">
    <div class="card shadow-sm p-4 about-mocca-box">
        <div class="row align-items-center g-4">
            <div class="col-md-8">
                <h3 class="fw-bold text-dark mb-2">Tentang <span class="text-pf-brown">Pustakafilm</span></h3>
                <p class="text-secondary lh-base mb-2">
                    <strong>Pustakafilm</strong> adalah aplikasi katalog dan manajemen data film bioskop yang bersih, terstruktur, dan mudah digunakan. Pengunjung dapat menjelajahi film berdasarkan kategori status tayang maupun genre, serta membaca artikel seputar dunia perfilman.
                </p>
                <p class="text-muted small mb-0">
                    Dikembangkan oleh <strong>Muhamad Yusuf Darmawan</strong> (NIM: <strong>251011700581</strong>, Kelas: <strong>03SIFM002</strong>) &bull; Program Studi Sistem Informasi, Universitas Pamulang.
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('profile') }}" class="btn btn-theme-mocca-outline me-1 mb-2">Lihat Profil</a>
                <a href="{{ route('about') }}" class="btn btn-theme-yellow mb-2">Tentang Aplikasi</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        const heroCarouselEl = document.getElementById('heroFilmCarousel');
        if (heroCarouselEl) {
            const heroCarousel = bootstrap.Carousel.getOrCreateInstance(heroCarouselEl);

            $('.hero-switch-btn').on('click', function () {
                heroCarousel.to($(this).data('slide-to'));
            });

            heroCarouselEl.addEventListener('slid.bs.carousel', function (event) {
                $('.hero-switch-btn').removeClass('active-hero').addClass('inactive-hero');
                $('.hero-switch-btn[data-slide-to="' + event.to + '"]')
                    .removeClass('inactive-hero')
                    .addClass('active-hero');
            });
        }

        let isExpanded = false;
        $('#btnTampilkanLebihBanyak').on('click', function () {
            isExpanded = !isExpanded;
            if (isExpanded) {
                $('.extra-film-card').removeClass('d-none').hide().fadeIn(300);
                $('#extraFilmsDrawer').slideDown(300);
                $(this).text('Tampilkan Lebih Sedikit');
            } else {
                $('.extra-film-card').fadeOut(200, function () {
                    $(this).addClass('d-none');
                });
                $('#extraFilmsDrawer').slideUp(250);
                $(this).text('Tampilkan Lebih Banyak Lagi');
            }
        });
    });
</script>
@endpush
