<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class ServiceOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code', 'customer_id', 'vehicle_id', 'user_id', 'technician_id',
        'complaint', 'diagnosis', 'estimated_cost', 'parts_cost', 'service_cost',
        'discount', 'final_amount', 'status', 'payment_method', 'payment_status',
        'started_at', 'completed_at', 'delivered_at', 'notes',
    ];

    protected $casts = [
        'estimated_cost' => 'decimal:2',
        'parts_cost' => 'decimal:2',
        'service_cost' => 'decimal:2',
        'discount' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($order) {
            if (empty($order->invoice_code)) {
                $order->invoice_code = self::generateCode();
            }
            if (empty($order->user_id) && Auth::check()) {
                $order->user_id = Auth::id();
            }
        });
    }

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function vehicle(): BelongsTo { return $this->belongsTo(Vehicle::class); }
    public function technician(): BelongsTo { return $this->belongsTo(Technician::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function items(): HasMany { return $this->hasMany(ServiceOrderItem::class); }
    public function services(): HasMany { return $this->hasMany(ServiceOrderService::class); }

    public static function generateCode(): string
    {
        $prefix = 'SO/' . date('Ymd') . '/';
        $last = self::where('invoice_code', 'like', $prefix . '%')->orderBy('id', 'desc')->first();
        $lastNumber = $last ? (int) substr($last->invoice_code, -4) : 0;
        return $prefix . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }

    public function recalculateTotal(): void
    {
        $this->parts_cost = $this->items()->sum('subtotal');
        $this->service_cost = $this->services()->sum('cost');
        $this->final_amount = $this->parts_cost + $this->service_cost - $this->discount;
        $this->save();
    }
}
