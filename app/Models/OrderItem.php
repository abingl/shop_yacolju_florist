<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price_at_buy'
    ];
    protected $keyType = 'string';
    public $incrementing = false;
    public static function booted()
    {
        static::creating(function ($item) {
            if (empty($item->id)) {
                $item->id = (string) Str::uuid();
            }
        });
    }
    // Relasi ke Order induknya
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    // Relasi ke Produk biar bisa ambil nama/gambar bunga
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
