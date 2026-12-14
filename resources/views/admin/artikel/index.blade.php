@extends('layouts.dashboard')

@section('title', 'Kelola Artikel / Berita')
@section('header_title', 'Admin Dashboard')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Halaman Kelola Artikel / Berita</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.artikel.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
                <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">Tambah Artikel</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_artikel">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul Artikel</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Isi Singkat</th>
                        <th style="width: 140px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarArtikel as $index => $artikel)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($artikel->gambar)
                                    <img src="{{ asset('storage/' . $artikel->gambar) }}"
                                         alt="{{ $artikel->judul }}"
                                         class="img-thumbnail"
                                         style="max-width: 90px; max-height: 90px; object-fit: cover;">
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $artikel->judul }}</td>
                            <td><span class="badge badge-article-yellow">{{ $artikel->kategori }}</span></td>
                            <td>{{ $artikel->penulis }}</td>
                            <td>{{ Str::limit($artikel->isi, 75) }}</td>
                            <td>
                                <a href="{{ route('admin.artikel.edit', $artikel) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.artikel.destroy', $artikel) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">Hapus</button>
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
        $('#tb_artikel').DataTable();
    });
</script>
@endpush
