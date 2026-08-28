<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAuditLock extends Model
{
    protected $fillable = ['period_name', 'is_locked', 'locked_by', 'locked_at'];
}