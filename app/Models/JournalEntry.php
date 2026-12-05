<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

    protected $with = ['account'];

    protected $fillable = [
        'transaction_id',
        'account_id',
        'type', // DEBIT / CREDIT
        'amount',
        'entry_date',
        'description'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'entry_date' => 'date'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
