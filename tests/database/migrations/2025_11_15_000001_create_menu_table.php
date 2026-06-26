<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            // Tambah kolom kategori (Daging, Chinese Food, Indonesian Food)
            $table->enum('kategori', ['Daging', 'Chinese Food', 'Indonesian Food'])
                  ->default('Indonesian Food')
                  ->after('nama');
            
            // Tambah kolom deskripsi untuk detail makanan
            $table->text('deskripsi')->nullable()->after('harga');
            
            // Tambah kolom stok tersedia (true = tersedia, false = habis)
            $table->boolean('stok_tersedia')->default(true)->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'deskripsi', 'stok_tersedia']);
        });
    }
};