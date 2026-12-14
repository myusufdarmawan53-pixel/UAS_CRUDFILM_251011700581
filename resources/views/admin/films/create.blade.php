@extends('layouts.dashboard')

@section('title', 'Tambah Data Film')
@section('header_title', 'Tambah Data Film')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Tambah Data Film</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.films.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="id_film" class="form-label fw-semibold">ID Film</label>
                    <input type="text"
                           class="form-control @error('id_film') is-invalid @enderror"
                           id="id_film"
                           name="id_film"
                           value="{{ old('id_film', $suggestedId) }}"
                           required
                           placeholder="Contoh: FLM-022">
                    @error('id_film')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8 mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Film</label>
                    <input type="text"
                           class="form-control @error('judul') is-invalid @enderror"
                           id="judul"
                           name="judul"
                           value="{{ old('judul') }}"
                           required
                           placeholder="Contoh: Avengers: Doomsday">
                    @error('judul')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="genre" class="form-label fw-semibold">Genre (Pilihan Terstruktur)</label>
                    <select class="form-select @error('genre') is-invalid @enderror"
                            id="genre"
                            name="genre"
                            required>
                        <option value="">-- Pilih Genre --</option>
                        @foreach ($genreOptions as $genreOption)
                            <option value="{{ $genreOption }}" {{ old('genre') === $genreOption ? 'selected' : '' }}>
                                {{ $genreOption }}
                            </option>
                        @endforeach
                    </select>
                    @error('genre')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="sutradara" class="form-label fw-semibold">Sutradara</label>
                    <input type="text"
                           class="form-control @error('sutradara') is-invalid @enderror"
                           id="sutradara"
                           name="sutradara"
                           value="{{ old('sutradara') }}"
                           required
                           placeholder="Contoh: Joko Anwar">
                    @error('sutradara')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2 mb-3">
                    <label for="tahun_rilis" class="form-label fw-semibold">Tahun Rilis</label>
                    <input type="number"
                           class="form-control @error('tahun_rilis') is-invalid @enderror"
                           id="tahun_rilis"
                           name="tahun_rilis"
                           value="{{ old('tahun_rilis', date('Y')) }}"
                           required
                           min="1900"
                           max="2100">
                    @error('tahun_rilis')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2 mb-3">
                    <label for="status_tayang" class="form-label fw-semibold">Status Tayang</label>
                    <select class="form-select @error('status_tayang') is-invalid @enderror"
                            id="status_tayang"
                            name="status_tayang"
                            required>
                        <option value="">-- Pilih Status --</option>
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" {{ old('status_tayang', 'tayang') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status_tayang')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="gambar" class="form-label fw-semibold">Gambar Poster</label>
                    <input type="file"
                           class="form-control @error('gambar') is-invalid @enderror"
                           id="gambar"
                           name="gambar"
                           required
                           accept="image/jpeg,image/png,image/jpg,image/webp">
                    <small class="text-muted">Format: jpg, jpeg, png, webp (maksimal 12MB)</small>
                    @error('gambar')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi / Sinopsis</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                              id="deskripsi"
                              name="deskripsi"
                              rows="4"
                              placeholder="Masukkan sinopsis singkat film">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                    <a href="{{ route('admin.films.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
