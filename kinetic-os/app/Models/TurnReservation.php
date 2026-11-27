<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TurnReservation extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'id',
        'tenant_id',
        'athlete_id',
        'date',
        'time_slot',
        'status',
        'overcapacity_approved_by',
    ];

    public function athlete()
    {
        return $this->belongsTo(User::class, 'athlete_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'overcapacity_approved_by');
    }
}
