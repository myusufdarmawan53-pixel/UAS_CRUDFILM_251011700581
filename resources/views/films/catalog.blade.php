@extends('layouts.app')

@section('title', 'Katalog Film - Pustakafilm')

@section('content')
<div class="card shadow-sm p-4 mb-4" style="border-top: 4px solid var(--pf-yellow-gold);">
    <div class="row align-items-center g-3">
        <div class="col-lg-6">
            <div class="section-heading-bar accent-brown">
                <h2 class="fw-bold text-dark mb-1">Katalog Film Pustakafilm</h2>

            </div>
        </div>
        <div class="col-lg-6">
            <form action="{{ route('films.catalog') }}" method="GET" class="d-flex gap-2">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <input type="hidden" name="genre" value="{{ $genreFilter }}">
                <input type="text"
                       id="catalogSearchInput"
                       name="q"
                       value="{{ $searchQuery }}"
                       class="form-control"
                       placeholder="Cari judul, sutradara, genre, atau ID film...">
                <button type="submit" class="btn btn-theme-yellow px-4">Cari</button>
            </form>
        </div>
    </div>

    <hr class="my-3">

    {{-- Kategori Status Tayang di dalam Katalog --}}
    <div class="mb-3">
        <div class="small fw-bold text-pf-brown mb-2">Kategori Status Tayang:</div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('films.catalog', ['status' => 'semua', 'genre' => $genreFilter, 'q' => $searchQuery]) }}"
               class="btn btn-sm {{ $statusFilter === 'semua' ? 'btn-primary' : 'btn-outline-primary' }}">
                Semua Film
            </a>
            @foreach ($statusOptions as $key => $label)
                <a href="{{ route('films.catalog', ['status' => $key, 'genre' => $genreFilter, 'q' => $searchQuery]) }}"
                   class="btn btn-sm {{ $statusFilter === $key ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Kategori Genre Terstruktur di dalam Katalog --}}
    <div>
        <div class="small fw-bold text-pf-mocca mb-2">Kategori Genre Film:</div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('films.catalog', ['status' => $statusFilter, 'genre' => 'semua', 'q' => $searchQuery]) }}"
               class="btn btn-sm {{ $genreFilter === 'semua' ? 'btn-theme-yellow' : 'btn-theme-mocca-outline' }}">
                Semua Genre
            </a>
            @foreach ($genreOptions as $genreName)
                <a href="{{ route('films.catalog', ['status' => $statusFilter, 'genre' => $genreName, 'q' => $searchQuery]) }}"
                   class="btn btn-sm {{ $genreFilter === $genreName ? 'btn-theme-yellow' : 'btn-theme-mocca-outline' }}">
                    {{ $genreName }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="row g-4" id="catalogGrid">
    @forelse ($films as $film)
        <div class="col-lg-4 col-md-6 catalog-card-item"
             data-search="{{ strtolower($film->id_film . ' ' . $film->judul . ' ' . $film->genre . ' ' . $film->sutradara) }}">
            @include('partials.film-card', ['film' => $film])
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-white p-5 text-center">
                <h5 class="fw-bold text-dark mb-2">Film Tidak Ditemukan</h5>
                <p class="text-muted mb-3">Tidak ada data film yang cocok dengan kombinasi kategori dan pencarian saat ini.</p>
                <a href="{{ route('films.catalog') }}" class="btn btn-primary btn-sm px-4">Reset Filter</a>
            </div>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#catalogSearchInput').on('keyup', function () {
            const keyword = $(this).val().toLowerCase().trim();
            $('.catalog-card-item').each(function () {
                const haystack = $(this).data('search') || '';
                if (haystack.indexOf(keyword) !== -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
    });
</script>
@endpush
