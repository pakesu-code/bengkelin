<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockReceipt extends Model
{
    protected $fillable = [
        'document_number',
        'warehouse_id',
        'receipt_date',
        'supplier_name',
        'supplier_id',
        'notes',
        'status',
        'created_by',
    ];

    protected $casts = [
        'receipt_date' => 'date',
    ];

    public function warehouse(): BelongsTo { return $this->belongsTo(Warehouse::class); }
    public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function items(): HasMany { return $this->hasMany(StockReceiptItem::class); }

    public static function generateNumber(): string
    {
        $prefix = 'IN-' . date('Ymd') . '-';
        $last = self::where('document_number', 'like', $prefix . '%')->orderBy('id', 'desc')->first();
        $num = $last ? (int) substr($last->document_number, -4) : 0;
        return $prefix . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
    }
}
