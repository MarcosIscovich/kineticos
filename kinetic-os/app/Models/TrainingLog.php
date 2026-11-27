<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingLog extends Model
{
    use HasFactory, HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'id',
        'tenant_id',
        'athlete_id',
        'routine_id',
        'day_letter',
        'exercise_id',
        'set_number',
        'weight_kg',
        'reps_performed',
        'rpe_rating',
        'rir_estimated',
        'logged_at',
    ];

    protected $casts = [
        'weight_kg' => 'decimal:2',
        'logged_at' => 'datetime',
    ];

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function routine()
    {
        return $this->belongsTo(Routine::class);
    }
}
