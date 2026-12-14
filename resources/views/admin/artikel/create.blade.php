@extends('layouts.dashboard')

@section('title', 'Tambah Artikel')
@section('header_title', 'Tambah Artikel / Berita')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Tambah Artikel / Berita</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Artikel</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label fw-semibold">Kategori Artikel</label>
                    <select class="form-select" id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoriOptions as $option)
                            <option value="{{ $option }}" {{ old('kategori') === $option ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="penulis" class="form-label fw-semibold">Penulis</label>
                    <input type="text" class="form-control" id="penulis" name="penulis" value="{{ old('penulis', Auth::user()->name ?? '') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="gambar" class="form-label fw-semibold">Gambar Artikel (Opsional, maks. 12MB)</label>
                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/jpeg,image/png,image/jpg,image/webp">
                </div>
                <div class="col-md-12 mb-3">
                    <label for="isi" class="form-label fw-semibold">Isi Artikel</label>
                    <textarea class="form-control" id="isi" name="isi" rows="5" required>{{ old('isi') }}</textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
