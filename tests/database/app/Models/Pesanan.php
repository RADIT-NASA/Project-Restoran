<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    
    protected $fillable = [
        'user_id',
        'menu_id',
        'jumlah',
        'total_harga',
        'status'
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'jumlah' => 'integer'
    ];

    /**
     * Relasi ke User (pembeli)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Menu
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id', 'id_menu');
    }

    /**
     * Accessor untuk format harga menu
     */
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->menu->harga, 0, ',', '.');
    }

    /**
     * Accessor untuk format total harga
     */
    public function getFormattedTotalHargaAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }
}