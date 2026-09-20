<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IpAddress extends Model
{
    protected $fillable = [
        'ip_pool_id',
        'address',
        'status',
        'assigned_asset_id',
        'hostname',
        'description',
        'notes',
    ];

    protected $casts = [
        'ip_pool_id' => 'integer',
        'assigned_asset_id' => 'integer',
    ];

    /**
     * IP Address belongs to an IP Pool.
     */
    public function ipPool(): BelongsTo
    {
        return $this->belongsTo(IpPool::class);
    }
}
