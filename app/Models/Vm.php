<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vm extends Model
{
    protected $fillable = [
        'asset_id',
        'name',
        'hostname',
        'ip_address',
        'operating_system',
        'vcpus',
        'memory_mb',
        'storage_gb',
        'status',
        'description',
        'notes',
    ];

    protected $casts = [
        'vcpus' => 'integer',
        'memory_mb' => 'integer',
        'storage_gb' => 'integer',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
