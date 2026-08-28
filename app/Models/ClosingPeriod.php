<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ClosingPeriod extends Model
{
    protected $fillable = ['month', 'year', 'period_name', 'is_closed', 'closed_by', 'closed_at', 'notes'];

    protected $casts = [
        'closed_at' => 'datetime',
        'is_closed' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    /**
     * Helper: Cek apakah sebuah tanggal berada di periode yang sudah dikunci
     */
    public static function isDateLocked($date)
    {
        $carbonDate = Carbon::parse($date);
        return self::where('month', $carbonDate->month)
                   ->where('year', $carbonDate->year)
                   ->where('is_closed', true)
                   ->exists();
    }
}