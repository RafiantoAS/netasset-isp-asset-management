<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Asset extends Model
{
    protected $fillable = [
        'asset_code',
        'name',
        'asset_class',
        'asset_type',
        'serial_number',
        'status',
        'location_id',
        'provider_id',
        'description',
    ];

    /**
     * Asset has one OLT.
     */
    public function olt(): HasOne
    {
        return $this->hasOne(Olt::class);
    }

    /**
     * Asset belongs to a location.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Asset belongs to a provider.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }
}
