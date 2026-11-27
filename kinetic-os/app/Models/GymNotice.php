<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GymNotice extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'tenant_id',
        'author_id',
        'title',
        'body',
        'category',
        'duration_type',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
