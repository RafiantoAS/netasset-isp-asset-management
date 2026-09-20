<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Router extends Model
{
    protected $fillable = [
        'asset_id',
        'hostname',
        'vendor',
        'model',
        'part_number',
        'management_ip',
        'mac_address',
        'rack',
        'rack_u',
        'router_role',
        'operational_status',
        'os',
        'os_version',
        'notes',
    ];

    /**
     * Router belongs to one asset.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
