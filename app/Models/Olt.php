<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Olt extends Model
{
    protected $table = 'olts';

    protected $fillable = [
        'asset_id',
        'hostname',
        'vendor',
        'model',
        'part_number',
        'management_ip',
        'mac_address',
        'olt_type',
        'pon_type',
        'pon_port_count',
        'uplink_port_count',
        'software_version',
        'firmware_version',
        'rack',
        'rack_u',
        'operational_status',
        'notes',
    ];

    /**
     * OLT belongs to one asset.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
