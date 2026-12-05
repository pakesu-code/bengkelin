<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email', 'address', 'is_active','customer_type'];

    protected $casts = ['is_active' => 'boolean'];

    // Compatibility PRD: legacy $member->user->name (koperasi) -> bengkel pakai customer->name
    public function getUserAttribute()
    {
        return $this;
    }

    // Legacy nip_nik alias for koperasi compatibility
    public function getNipNikAttribute()
    {
        return $this->phone ?? $this->id;
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }
}
