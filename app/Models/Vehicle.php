<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'brand', 'type', 'year', 'plate_number', 'color', 'engine_number', 'chassis_number', 'notes'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    public function getFullDescriptionAttribute(): string
    {
        return "{$this->brand} {$this->type} (" . ($this->plate_number ?? '-') . ")";
    }
}
