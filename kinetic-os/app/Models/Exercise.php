<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'id',
        'tenant_id',
        'name',
        'muscle_group',
        'movement_pattern',
        'axial_impact',
        'contraindications',
        'substitution_exercise_id',
        'description',
    ];

    protected $casts = [
        'contraindications' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function substitute()
    {
        return $this->belongsTo(Exercise::class, 'substitution_exercise_id');
    }
}
