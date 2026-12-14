<?php

namespace App\Models;

use Database\Factories\FilmFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    /** @use HasFactory<FilmFactory> */
    use HasFactory;

    /**
     * Daftar pilihan genre terstruktur agar pengisian data konsisten.
     *
     * @var list<string>
     */
    public const GENRE_OPTIONS = [
        'Aksi',
        'Animasi',
        'Drama',
        'Fantasi',
        'Horor',
        'Komedi',
        'Kriminal',
        'Misteri',
        'Petualangan',
        'Romansa',
        'Sci-Fi',
        'Thriller',
    ];

    /**
     * Daftar opsi status tayang resmi untuk film Pustakafilm.
     *
     * @var array<string, string>
     */
    public const STATUS_OPTIONS = [
        'hits' => 'Sedang Hits',
        'unggulan' => 'Film Unggulan',
        'tayang' => 'Sudah Tayang / Tersedia',
        'segera' => 'Segera Tayang',
    ];

    /**
     * Nama tabel database yang digunakan model ini.
     */
    protected $table = 'films';

    /**
     * Kolom yang dapat diisi secara massal (Mass Assignment).
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_film',
        'gambar',
        'judul',
        'genre',
        'sutradara',
        'tahun_rilis',
        'status_tayang',
        'deskripsi',
    ];

    /**
     * Konversi tipe atribut otomatis.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun_rilis' => 'integer',
        ];
    }

    /**
     * Mendapatkan label status tayang yang mudah dibaca.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_OPTIONS[$this->status_tayang] ?? ucfirst((string) $this->status_tayang);
    }

    /**
     * Mendapatkan class badge Bootstrap sesuai status tayang film.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status_tayang) {
            'hits' => 'badge-status-hits',
            'unggulan' => 'badge-status-unggulan',
            'tayang' => 'badge-status-tayang',
            'segera' => 'badge-status-segera',
            default => 'bg-secondary',
        };
    }

    /**
     * Mendapatkan URL publik gambar poster film dari storage.
     */
    public function getGambarUrlAttribute(): string
    {
        if (! empty($this->gambar)) {
            return asset('storage/'.$this->gambar);
        }

        return asset('images/no-poster.svg');
    }
}
