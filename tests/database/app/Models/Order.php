<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice',
        'nama',
        'email',
        'telepon',
        'alamat',
        'metode',
        'status',
        'subtotal',
        'pajak',
        'service',
        'diskon',
        'total',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
    