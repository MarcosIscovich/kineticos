<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AthleteRecognition extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'tenant_id',
        'athlete_id',
        'athlete_name',
        'achievement_title',
        'category',
        'achievement_date',
        'badge_label',
        'technical_description',
        'image_url',
        'is_featured',
    ];

    protected $casts = [
        'achievement_date' => 'date',
        'is_featured' => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function athlete()
    {
        return $this->belongsTo(User::class, 'athlete_id');
    }
}
