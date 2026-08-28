<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLedger extends Model
{
    protected $fillable = [
        'product_id',
        'warehouse_id',
        'user_id',
        'type',
        'reference_type',
        'reference_id',
        'qty_in',
        'qty_out',
        'balance',
        'notes',
    ];

    protected $casts = [
        'qty_in' => 'integer',
        'qty_out' => 'integer',
        'balance' => 'integer',
    ];

    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function warehouse(): BelongsTo { return $this->belongsTo(Warehouse::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    // Helper kartu stok
    public function scopeForProduct($q, $productId, $warehouseId = null)
    {
        return $q->where('product_id', $productId)
                 ->when($warehouseId, fn($qq) => $qq->where('warehouse_id', $warehouseId))
                 ->orderBy('created_at');
    }
}
