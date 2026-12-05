<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashierShiftAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'cashier_shift_id',
        'user_id',
        'type', // ADD or SUBTRACT
        'payment_method', // CASH or NON_CASH
        'amount',
        'notes',
    ];

    public function shift()
    {
        return $this->belongsTo(CashierShift::class, 'cashier_shift_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
