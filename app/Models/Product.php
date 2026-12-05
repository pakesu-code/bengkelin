<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'category_id',
        'unit_id',
        'supplier_id',
        'brand_id',
        'name',
        'description',
        'image_path',
        'sku',
        'barcode',
        'part_number',
        'price_capital',    // Harga perolehan awal
        'current_value',    // Nilai buku saat ini (setelah penyusutan)
        'depreciation_rate', // Tarif penyusutan tahunan (%)
        'last_depreciation_date',
        'price_selling',
        'price_reseller',
        'commission_fee',
        'stock_current',
        'stock_min_alert',
        'stock_max',
        'ownership_type', // 'owned' atau 'consignment'
        'is_active',
    ];

    protected $casts = [
        'price_capital' => 'decimal:2',
        'current_value' => 'decimal:2',
        'depreciation_rate' => 'decimal:2',
        'last_depreciation_date' => 'date',
        'price_selling' => 'decimal:2',
        'price_reseller' => 'decimal:2',
        'stock_current' => 'integer',
        'stock_min_alert' => 'integer',
        'stock_max' => 'integer',
        'is_active' => 'boolean',
    ];

    // Relasi
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function warehouseStocks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WarehouseStock::class);
    }

    public function stockLedgers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StockLedger::class);
    }

    // Helper: Hitung Margin (Keuntungan per unit)
    public function getMarginAttribute()
    {
        return $this->price_selling - $this->price_capital;
    }

    // Helper: URL Gambar
    public function getImageUrlAttribute()
    {
        return $this->image_path 
            ? Storage::url($this->image_path) 
            : 'https://placeholder.co/150?text=No+Image';
    }

    public function getAccumulatedDepreciationAttribute()
    {
        if ($this->type !== 'ASSET') return 0;
        return $this->price_capital - $this->current_value;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scopes untuk mempermudah query di masing-masing modul
    public function scopeGoods($query)
    {
        return $query->where('type', 'GOODS');
    }

    public function scopeSparePart($query)
    {
        return $query->where('type', 'SPARE_PART');
    }

    // Scope Khusus Jasa
    public function scopeService($query)
    {
        return $query->where('type', 'SERVICE');
    }

    public function scopeAsset($query)
    {
        return $query->where('type', 'ASSET');
    }
}
