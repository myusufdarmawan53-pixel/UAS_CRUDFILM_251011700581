<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Artikel</title>
    <style>
        @page {
            margin: 20px 25px;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #222;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #4e342e;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #3e2723;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #666;
        }
        .meta-info {
            width: 100%;
            margin-bottom: 12px;
            font-size: 10px;
            color: #555;
        }
        .meta-info td {
            border: none;
            padding: 0;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #cccccc;
            padding: 7px 6px;
            vertical-align: middle;
        }
        table.data-table th {
            background-color: #4e342e;
            color: #ffffff;
            font-weight: bold;
            text-align: center;
            font-size: 10.5px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f9f6f4;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .artikel-img {
            width: 45px;
            height: 60px;
            object-fit: cover;
            border-radius: 3px;
            border: 1px solid #ddd;
        }
        .desc-text {
            display: block;
            font-size: 9.5px;
            color: #666;
            margin-top: 2px;
        }
        .badge {
            display: inline-block;
            padding: 3px 6px;
            font-size: 9.5px;
            font-weight: bold;
            border-radius: 3px;
            background-color: #efebe9;
            color: #4e342e;
            border: 1px solid #d7ccc8;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
            color: #555;
        }
        .signature-box {
            display: inline-block;
            text-align: center;
            margin-top: 10px;
            width: 180px;
        }
        .signature-space {
            height: 55px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Data Katalog Artikel</h2>
        <p>Daftar Lengkap Data Artikel, Kategori, Penulis, dan Isi</p>
    </div>

    <table class="meta-info">
        <tr>
            <td><strong>Total Data:</strong> {{ $daftarArtikel->count() }} Artikel</td>
            <td class="text-right"><strong>Tanggal Cetak:</strong> {{ now('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 10%;">ID Artikel</th>
                <th style="width: 9%;">Gambar</th>
                <th style="width: 27%;">Judul Artikel</th>
                <th style="width: 13%;">Kategori</th>
                <th style="width: 16%;">Penulis</th>
                <th style="width: 7%;">Tanggal</th>
                <th style="width: 14%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarArtikel as $index => $artikel)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center fw-bold">{{ $artikel->id_artikel ?? $artikel->id }}</td>
                    <td class="text-center">
                        @if (! empty($artikel->pdf_gambar))
                            <img src="{{ $artikel->pdf_gambar }}" alt="{{ $artikel->judul }}" class="artikel-img">
                        @elseif (! empty($artikel->gambar) && file_exists(public_path('storage/' . $artikel->gambar)))
                            <img src="{{ public_path('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" class="artikel-img">
                        @else
                            <span style="font-size: 9px; color: #888;">No Image</span>
                        @endif
                    </td>
                    <td>
                        <span class="fw-bold">{{ $artikel->judul }}</span>
                        @if (! empty($artikel->isi))
                            <span class="desc-text">{{ \Illuminate\Support\Str::limit(strip_tags($artikel->isi), 75) }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge">{{ $artikel->kategori }}</span>
                    </td>
                    <td>{{ $artikel->penulis ?? '-' }}</td>
                    <td class="text-center fw-bold">{{ $artikel->tanggal ?? optional($artikel->created_at)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <span class="badge">{{ $artikel->status_label ?? 'Publish' }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px;">Tidak ada data artikel tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>