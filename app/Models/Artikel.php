<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasFactory;

    /**
     * Daftar kategori artikel terstruktur untuk Pustakafilm.
     *
     * @var list<string>
     */
    public const KATEGORI_OPTIONS = [
        'Berita Sinema',
        'Ulasan Film',
        'Rekomendasi Tontonan',
        'Profil Sineas',
    ];

    /**
     * Nama tabel database yang digunakan model ini.
     */
    protected $table = 'artikel';

    /**
     * Kolom yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'judul',
        'kategori',
        'isi',
        'gambar',
        'penulis',
    ];
}
