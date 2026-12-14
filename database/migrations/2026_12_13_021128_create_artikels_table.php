<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel artikel untuk berita dan ulasan film Pustakafilm.
     */
    public function up(): void
    {
        Schema::create('artikel', function (Blueprint $table): void {
            $table->id();
            $table->string('judul');
            $table->string('kategori', 100);
            $table->text('isi');
            $table->string('gambar')->nullable();
            $table->string('penulis', 150);
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel artikel saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('artikel');
    }
};
