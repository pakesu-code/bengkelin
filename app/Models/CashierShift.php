<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashierShift extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shift_name',
        'opened_at',
        'closed_at',
        'status',
        'opening_cash',
        'opening_notes',
        'system_cash_sales',
        'system_non_cash_sales',
        'cash_additions',
        'cash_subtractions',
        'system_expected_cash',
        'physical_cash',
        'physical_non_cash',
        'cash_difference',
        'reconciliation_status',
        'denominations',
        'closing_notes',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'opening_cash' => 'decimal:2',
        'system_cash_sales' => 'decimal:2',
        'system_non_cash_sales' => 'decimal:2',
        'cash_additions' => 'decimal:2',
        'cash_subtractions' => 'decimal:2',
        'system_expected_cash' => 'decimal:2',
        'physical_cash' => 'decimal:2',
        'physical_non_cash' => 'decimal:2',
        'cash_difference' => 'decimal:2',
        'denominations' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(CashierShiftAdjustment::class);
    }

    public static function getActiveShift($userId)
    {
        return self::where('user_id', $userId)
            ->where('status', 'OPEN')
            ->latest('opened_at')
            ->first();
    }
}
