<div class="card h-100 shadow-sm film-card-mocca">
    <div>
        <img src="{{ asset('storage/' . $film->gambar) }}"
             alt="{{ $film->judul }}"
             class="card-img-top"
             style="height: 260px; object-fit: cover;">
    </div>

    <div class="card-body d-flex flex-column">
        <div class="mb-2 d-flex justify-content-between align-items-center flex-wrap gap-1">
            <div class="d-flex flex-wrap align-items-center gap-1">
                <span class="badge badge-genre-mocca">{{ $film->genre }}</span>
                <span class="badge {{ $film->status_badge_class }}">{{ $film->status_label }}</span>
            </div>
            <small class="text-pf-amber fw-bold">{{ $film->tahun_rilis }}</small>
        </div>

        <h5 class="card-title fw-bold text-dark mb-1">{{ $film->judul }}</h5>
        <p class="text-muted small mb-2">Sutradara: {{ $film->sutradara }}</p>

        <p class="card-text text-muted small flex-grow-1">
            {{ Str::limit($film->deskripsi ?: 'Sinopsis lengkap tersedia di halaman detail film.', 90) }}
        </p>

        <a href="{{ route('films.show', $film) }}" class="btn btn-primary w-100 mt-auto fw-semibold">
            Lihat Detail
        </a>
    </div>
</div>
