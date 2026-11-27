<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'id',
        'tenant_id',
        'user_id',
        'blood_type',
        'emergency_contact_name',
        'emergency_contact_phone',
        'pathologies',
        'motor_screening_score',
        'medical_clearance_status',
        'medical_clearance_file_url',
        'kinesiologist_notes',
    ];

    protected $casts = [
        'pathologies' => 'array',
        'motor_screening_score' => 'integer',
    ];

    public function athlete()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
