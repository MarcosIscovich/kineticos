<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HitlAdaptationLog extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'id',
        'tenant_id',
        'athlete_id',
        'coach_id',
        'proposed_exercise_id',
        'detected_risk',
        'ai_analysis',
        'substitution_exercise_id',
        'status',
        'reviewed_by_user_id',
        'signature_token',
        'resolved_at',
    ];

    protected $casts = [
        'ai_analysis' => 'array',
        'resolved_at' => 'datetime',
    ];

    public function athlete()
    {
        return $this->belongsTo(User::class, 'athlete_id');
    }

    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function proposedExercise()
    {
        return $this->belongsTo(Exercise::class, 'proposed_exercise_id');
    }

    public function substitutionExercise()
    {
        return $this->belongsTo(Exercise::class, 'substitution_exercise_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by_user_id');
    }
}
