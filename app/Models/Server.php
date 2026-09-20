<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Server extends Model
{
    protected $fillable = [
        'asset_id',
        'hostname',
        'vendor',
        'model',
        'cpu',
        'cpu_cores',
        'ram',
        'storage',
        'raid',
        'os',
        'os_version',
        'management_ip',
        'rack',
        'rack_u',
        'operational_status',
        'notes',
    ];

    /**
     * Server belongs to one asset.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
