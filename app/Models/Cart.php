<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];
    protected $keyType = 'string';
    public $incrementing = false;
    public static function booted()
    {
        static::creating(function ($cart) {
            if (empty($cart->id)) {
                $cart->id = (string) Str::uuid();
            }
        });
    }
    // Relasi ke user induknya
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    // Relasi ke Produk biar bisa ambil nama/gambar bunga
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
