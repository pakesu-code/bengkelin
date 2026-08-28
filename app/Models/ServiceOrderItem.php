<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceOrderItem extends Model
{
    use HasFactory;

    protected $fillable = ['service_order_id', 'product_id', 'item_name', 'quantity', 'price', 'subtotal'];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function serviceOrder(): BelongsTo { return $this->belongsTo(ServiceOrder::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }

    protected static function booted(): void
    {
        static::created(function ($item) {
            $item->subtotal = $item->quantity * $item->price;
            $item->saveQuietly();
            $item->serviceOrder->recalculateTotal();
        });

        static::updated(function ($item) {
            $item->subtotal = $item->quantity * $item->price;
            $item->saveQuietly();
            $item->serviceOrder->recalculateTotal();
        });

        static::deleted(function ($item) {
            $item->serviceOrder->recalculateTotal();
        });
    }
}
