@extends('layouts.app')

@section('title', 'Detail Film - ' . $film->judul)

@section('content')
<div class="my-4">
    <div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="{{ $backUrl }}" class="btn btn-outline-secondary btn-sm">
            &larr; {{ $backLabel }}
        </a>
        @auth
            @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-warning btn-sm">
                    Edit Film di Dashboard
                </a>
            @endif
        @endauth
    </div>

    <div class="row justify-content-center g-4 mb-5">
        <div class="col-md-5">
            <div class="card shadow-sm h-100 p-2" style="border-top: 4px solid var(--pf-yellow-gold);">
                @if ($film->gambar)
                    <img src="{{ asset('storage/' . $film->gambar) }}"
                         alt="{{ $film->judul }}"
                         class="img-fluid rounded"
                         style="width: 100%; max-height: 520px; object-fit: cover;">
                @endif
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm h-100" style="border-top: 4px solid var(--pf-brown);">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="mb-2 d-flex flex-wrap gap-2">
                            <span class="badge badge-genre-mocca">{{ $film->genre }}</span>
                            <span class="badge {{ $film->status_badge_class }}">{{ $film->status_label }}</span>
                        </div>

                        <h2 class="card-title fw-bold text-dark mb-2">{{ $film->judul }}</h2>
                        <p class="text-pf-amber fw-bold mb-3">Tahun Rilis: {{ $film->tahun_rilis }}</p>

                        <hr>

                        <div class="mb-3">
                            <h6 class="fw-bold text-dark mb-2">Sinopsis / Deskripsi Film:</h6>
                            <p class="card-text text-secondary lh-base">
                                {{ $film->deskripsi ?: 'Belum ada sinopsis atau keterangan tambahan untuk film ini.' }}
                            </p>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-2">Spesifikasi Data Film:</h6>
                            <table class="table table-bordered table-sm">
                                <tbody>
                                    <tr>
                                        <th style="width: 35%; background-color: #F4EAE0; color: var(--pf-dark-brown);">Genre</th>
                                        <td>{{ $film->genre }}</td>
                                    </tr>
                                    <tr>
                                        <th style="background-color: #F4EAE0; color: var(--pf-dark-brown);">Sutradara</th>
                                        <td>{{ $film->sutradara }}</td>
                                    </tr>
                                    <tr>
                                        <th style="background-color: #F4EAE0; color: var(--pf-dark-brown);">Tahun Rilis</th>
                                        <td>{{ $film->tahun_rilis }}</td>
                                    </tr>
                                    <tr>
                                        <th style="background-color: #F4EAE0; color: var(--pf-dark-brown);">Status Tayang</th>
                                        <td>{{ $film->status_label }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div>
                        <div class="d-grid gap-2 d-sm-flex">
                            <a href="{{ route('films.catalog') }}" class="btn btn-theme-mocca-outline flex-fill">
                                Lihat Katalog Lainnya
                            </a>
                            <button type="button"
                                    id="btnPesanTiket"
                                    class="btn btn-theme-yellow flex-fill">
                                Pesan Tiket
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Klik "Pesan Tiket" -> tampilkan notifikasi Toastr success
        $('#btnPesanTiket').on('click', function () {
            toastr.success('Tiket untuk film ' + @json($film->judul) + ' berhasil dipesan!', 'Pesan Tiket Berhasil');
        });
    });
</script>
@endpush
