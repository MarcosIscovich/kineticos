<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'tenant_id',
        'dni',
        'name',
        'nickname',
        'email',
        'phone',
        'emergency_contact_name',
        'emergency_contact_phone',
        'role',
        'status',
        'terms_accepted_at',
        'terms_version',
        'medical_waiver_accepted',
        'legal_accepted_ip',
        'birthdate',
        'must_change_password',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'medical_waiver_accepted' => 'boolean',
            'must_change_password' => 'boolean',
            'birthdate' => 'date',
            'password' => 'hashed',
        ];
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }

    public function routines()
    {
        return $this->hasMany(Routine::class, 'athlete_id');
    }

    public function turnReservations()
    {
        return $this->hasMany(TurnReservation::class, 'athlete_id');
    }

    public function membership()
    {
        return $this->hasOne(Membership::class);
    }
}
