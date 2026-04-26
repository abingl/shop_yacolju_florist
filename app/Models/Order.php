<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'recipient_name',  // Tambahin ini
        'recipient_phone',
        'total_price',
        'status',
        'address',
        'delivery_date',
        'greeting_card'
    ];
    protected $keyType = 'string';
    public $incrementing = false;
    public static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->id)) {
                $order->id = (string) Str::uuid();
            }
        });
    }
    // Relasi balik ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    // Relasi ke item-item di dalam order ini
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
