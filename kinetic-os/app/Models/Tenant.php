<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'id',
        'slug',
        'brand_name',
        'legal_name',
        'cuit_cuil',
        'location',
        'city',
        'address',
        'phone',
        'alias_transfer',
        'hourly_capacity_max',
        'capacity_type',
        'plan_name',
        'status',
        'primary_color',
        'bg_color',
        'surface_color',
        'accent_color',
        'logo_url',
        'website_url',
        'has_public_landing',
        'ai_injury_suggestions_enabled',
    ];

    protected $casts = [
        'has_public_landing' => 'boolean',
        'ai_injury_suggestions_enabled' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function notices()
    {
        return $this->hasMany(GymNotice::class);
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }
}
