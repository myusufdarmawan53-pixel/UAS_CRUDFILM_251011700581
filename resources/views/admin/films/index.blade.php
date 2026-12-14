@extends('layouts.dashboard')

@section('title', 'Kelola Data Film')
@section('header_title', 'Admin Dashboard')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Halaman Kelola Data Film</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.films.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
                <a href="{{ route('admin.films.create') }}" class="btn btn-primary">Tambah Data</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_films">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Film</th>
                        <th>Gambar</th>
                        <th>Judul Film</th>
                        <th>Genre</th>
                        <th>Sutradara</th>
                        <th>Tahun</th>
                        <th>Status Tayang</th>
                        <th style="width: 190px;">Action</th>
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
                                         style="max-width: 80px; max-height: 90px; object-fit: cover;">
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td class="fw-semibold">
                                {{ $film->judul }}
                                @if ($film->deskripsi)
                                    <small class="d-block text-muted fw-normal">{{ Str::limit($film->deskripsi, 60) }}</small>
                                @endif
                            </td>
                            <td><span class="badge badge-genre-mocca">{{ $film->genre }}</span></td>
                            <td>{{ $film->sutradara }}</td>
                            <td class="text-pf-amber fw-bold">{{ $film->tahun_rilis }}</td>
                            <td><span class="badge {{ $film->status_badge_class }}">{{ $film->status_label }}</span></td>
                            <td>
                                <a href="{{ route('films.show', ['film' => $film, 'from' => 'admin']) }}" class="btn btn-sm btn-theme-mocca">Detail</a>
                                <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus film ini?')">Hapus</button>
                                </form>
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
        $('#tb_films').DataTable({
            order: []
        });
    });
</script>
@endpush
