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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            
            // Data pesanan (JSON)
            $table->json('items'); // [{menu_id, nama_menu, jumlah, harga, subtotal}]
            
            // Total & Metode Pembayaran
            $table->decimal('total_harga', 15, 2);
            $table->string('metode_pembayaran'); // tunai, qris, transfer, kartu
            
            // Status
            $table->enum('status', ['selesai'])->default('selesai');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};