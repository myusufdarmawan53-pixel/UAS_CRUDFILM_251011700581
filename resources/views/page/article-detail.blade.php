@extends('layouts.app')

@section('title', $artikel->judul . ' - Pustakafilm')

@section('content')
<div class="my-4">
    <div class="mb-4">
        <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali ke Daftar Artikel
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm overflow-hidden" style="border-top: 4px solid var(--pf-yellow-gold);">
                @if ($artikel->gambar)
                    <img src="{{ asset('storage/' . $artikel->gambar) }}"
                         alt="{{ $artikel->judul }}"
                         class="img-fluid w-100"
                         style="max-height: 380px; object-fit: cover;">
                @endif
                <div class="card-body p-4">
                    <span class="badge badge-article-yellow mb-2">{{ $artikel->kategori }}</span>
                    <h2 class="fw-bold text-dark mb-2">{{ $artikel->judul }}</h2>
                    <p class="text-muted small mb-4">
                        Ditulis oleh <strong>{{ $artikel->penulis }}</strong> &bull; {{ $artikel->created_at ? $artikel->created_at->format('d M Y') : '' }}
                    </p>
                    <hr>
                    <p class="text-secondary lh-lg" style="white-space: pre-line;">{{ $artikel->isi }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
