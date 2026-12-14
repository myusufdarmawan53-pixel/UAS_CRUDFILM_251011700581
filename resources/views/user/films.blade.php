@extends('layouts.dashboard')

@section('title', 'Daftar Film - User')
@section('header_title', 'User Dashboard')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0">Daftar Film Bioskop Pustakafilm</h5>
                <small class="text-muted">Tampilan khusus User (Read-Only) — klik Detail untuk melihat sinopsis lengkap.</small>
            </div>
            <a href="{{ route('films.catalog') }}" class="btn btn-outline-primary btn-sm">Lihat Katalog Publik</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_user_films">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Film</th>
                        <th>Poster</th>
                        <th>Judul Film</th>
                        <th>Genre</th>
                        <th>Sutradara</th>
                        <th>Tahun</th>
                        <th>Status Tayang</th>
                        <th style="width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($films as $index => $film)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><code>{{ $film->id_film }}</code></td>
                            <td>
                                @if ($film->gambar)
                                    <img src="{{ asset('storage/' . $film->gambar) }}"
                                         alt="{{ $film->judul }}"
                                         class="img-thumbnail"
                                         style="max-width: 75px; max-height: 85px; object-fit: cover;">
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $film->judul }}</td>
                            <td><span class="badge badge-genre-mocca">{{ $film->genre }}</span></td>
                            <td>{{ $film->sutradara }}</td>
                            <td class="text-pf-amber fw-bold">{{ $film->tahun_rilis }}</td>
                            <td><span class="badge {{ $film->status_badge_class }}">{{ $film->status_label }}</span></td>
                            <td>
                                <a href="{{ route('films.show', ['film' => $film, 'from' => 'user']) }}" class="btn btn-sm btn-primary w-100">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tb_user_films').DataTable({
            order: []
        });
    });
</script>
@endpush
