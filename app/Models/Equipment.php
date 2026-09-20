<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'asset_id',
        'hostname',
        'vendor',
        'model',
        'part_number',
        'management_ip',
        'mac_address',
        'equipment_type',
        'rack',
        'rack_u',
        'operational_status',
        'notes',
    ];

    /**
     * Equipment belongs to one asset.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
