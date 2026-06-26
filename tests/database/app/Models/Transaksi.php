<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'items',
        'total_harga',
        'metode_pembayaran',
        'bukti_pembayaran', // TAMBAHAN
        'status'
    ];

    protected $casts = [
        'items' => 'array', // Auto convert JSON ke array
        'total_harga' => 'decimal:2',
        'created_at' => 'datetime'
    ];

    /**
     * Accessor untuk format total harga
     */
    public function getFormattedTotalHargaAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    /**
     * Accessor untuk format tanggal
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d M Y, H:i');
    }

    /**
     * Accessor untuk hitung total item
     */
    public function getTotalItemsAttribute()
    {
        return collect($this->items)->sum('jumlah');
    }
}