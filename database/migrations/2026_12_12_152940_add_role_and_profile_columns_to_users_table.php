<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom phone, address, dan role pada tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone', 30)->nullable()->after('password');
            $table->string('address')->nullable()->after('phone');
            $table->string('role', 20)->default('user')->after('address');
        });
    }

    /**
     * Menghapus kolom tambahan saat rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['phone', 'address', 'role']);
        });
    }
};
