<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel 'films' pada aplikasi NoirScreen.
     */
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table): void {
            $table->id();
            $table->string('id_film', 20)->unique();
            $table->string('gambar')->nullable();
            $table->string('judul');
            $table->string('genre', 100);
            $table->string('sutradara', 150);
            $table->unsignedSmallInteger('tahun_rilis');
            $table->string('status_tayang', 20)->default('tayang');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration dengan menghapus tabel 'films'.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
