<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'plan_name',
        'price',
        'custom_price',
        'exception_reason',
        'due_day',
        'payment_status',
        'starts_at',
        'expires_at',
        'last_payment_date',
        'payment_method',
        'admin_notes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'custom_price' => 'decimal:2',
        'starts_at' => 'date',
        'expires_at' => 'date',
        'last_payment_date' => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
