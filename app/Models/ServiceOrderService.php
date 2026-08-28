<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceOrderService extends Model
{
    use HasFactory;

    protected $fillable = ['service_order_id', 'technician_id', 'service_name', 'cost', 'commission_amount'];

    protected $casts = [
        'cost' => 'decimal:2',
        'commission_amount' => 'decimal:2',
    ];

    public function serviceOrder(): BelongsTo { return $this->belongsTo(ServiceOrder::class); }
    public function technician(): BelongsTo { return $this->belongsTo(Technician::class); }

    protected static function booted(): void
    {
        static::created(function ($svc) {
            if ($svc->technician && $svc->technician->commission_rate > 0) {
                $svc->commission_amount = $svc->cost * ($svc->technician->commission_rate / 100);
                $svc->saveQuietly();
            }
            $svc->serviceOrder->recalculateTotal();
        });

        static::deleted(function ($svc) {
            $svc->serviceOrder->recalculateTotal();
        });
    }
}
