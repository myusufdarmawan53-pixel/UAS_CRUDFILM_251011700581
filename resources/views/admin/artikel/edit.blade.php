@extends('layouts.dashboard')

@section('title', 'Edit Artikel')
@section('header_title', 'Edit Artikel / Berita')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Edit Artikel / Berita</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.artikel.update', $artikel) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Artikel</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $artikel->judul) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label fw-semibold">Kategori Artikel</label>
                    <select class="form-select" id="kategori" name="kategori" required>
                        @foreach ($kategoriOptions as $option)
                            <option value="{{ $option }}" {{ old('kategori', $artikel->kategori) === $option ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="penulis" class="form-label fw-semibold">Penulis</label>
                    <input type="text" class="form-control" id="penulis" name="penulis" value="{{ old('penulis', $artikel->penulis) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="gambar" class="form-label fw-semibold">Gambar Artikel (maks. 12MB)</label>
                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/jpeg,image/png,image/jpg,image/webp">
                    @if ($artikel->gambar)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="Preview" class="img-thumbnail" style="max-height: 120px; object-fit: cover;">
                            <small class="text-muted d-block mt-1">Gambar saat ini: {{ $artikel->gambar }} (kosongkan jika tidak ingin mengubah)</small>
                        </div>
                    @endif
                </div>
                <div class="col-md-12 mb-3">
                    <label for="isi" class="form-label fw-semibold">Isi Artikel</label>
                    <textarea class="form-control" id="isi" name="isi" rows="5" required>{{ old('isi', $artikel->isi) }}</textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary px-4">Ubah</button>
                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
