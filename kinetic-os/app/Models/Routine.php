<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Routine extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'id',
        'tenant_id',
        'athlete_id',
        'coach_id',
        'name',
        'week_cycle',
        'status',
        'blocks',
    ];

    protected $casts = [
        'blocks' => 'array',
    ];

    public function athlete()
    {
        return $this->belongsTo(User::class, 'athlete_id');
    }

    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function trainingLogs()
    {
        return $this->hasMany(TrainingLog::class);
    }
}
