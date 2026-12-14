@extends('layouts.app')

@section('title', 'Artikel & Berita - Pustakafilm')

@section('content')
<div class="my-4">
    <div class="text-center mb-4">
        <span class="badge badge-article-yellow px-3 py-2 mb-2">Pustakafilm Editorial</span>
        <h2 class="fw-bold text-dark">Artikel &amp; Berita Film</h2>
        <p class="text-muted">Ulasan film, berita sinema, dan rekomendasi tontonan dari Pustakafilm</p>
    </div>

    <div class="row g-4 justify-content-center">
        @forelse ($daftarArtikel as $artikel)
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm article-card-mocca">
                    @if ($artikel->gambar)
                        <img src="{{ asset('storage/' . $artikel->gambar) }}"
                             alt="{{ $artikel->judul }}"
                             class="card-img-top"
                             style="height: 210px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge badge-article-yellow">{{ $artikel->kategori }}</span>
                        </div>
                        <h5 class="card-title fw-bold text-dark">{{ $artikel->judul }}</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            {{ Str::limit($artikel->isi, 110) }}
                        </p>
                        <div class="text-muted small mb-3">
                            Penulis: {{ $artikel->penulis }}
                        </div>
                        <a href="{{ route('articles.show', $artikel) }}" class="btn btn-primary btn-sm w-100 mt-auto fw-semibold">
                            Baca Artikel
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada artikel yang diterbitkan.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
