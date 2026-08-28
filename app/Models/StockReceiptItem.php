<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockReceiptItem extends Model
{
    protected $fillable = [
        'stock_receipt_id',
        'product_id',
        'qty',
        'price_buy',
        'subtotal',
        'notes',
    ];

    protected $casts = [
        'qty' => 'integer',
        'price_buy' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function receipt(): BelongsTo { return $this->belongsTo(StockReceipt::class, 'stock_receipt_id'); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}
