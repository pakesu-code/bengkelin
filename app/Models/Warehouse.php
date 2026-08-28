<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'slug',
        'address',
        'phone',
        'pic_name',
        'is_active',
        'is_default',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($w) {
            if ($w->isDirty('name')) {
                $w->slug = Str::slug($w->name);
            }
            if (empty($w->code)) {
                $last = self::orderBy('id', 'desc')->first();
                $num = $last ? $last->id + 1 : 1;
                $w->code = 'GDG-' . str_pad($num, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(WarehouseStock::class);
    }

    public static function defaultWarehouse(): ?self
    {
        return self::where('is_default', true)->first()
            ?? self::where('code', 'GDG-001')->first()
            ?? self::first();
    }
}
