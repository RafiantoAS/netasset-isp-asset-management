<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetRelationship extends Model
{
    protected $fillable = [
        'source_asset_id',
        'target_asset_id',
        'relationship_type',
        'description',
    ];

    /**
     * Source asset.
     */
    public function sourceAsset(): BelongsTo
    {
        return $this->belongsTo(
            Asset::class,
            'source_asset_id'
        );
    }

    /**
     * Target asset.
     */
    public function targetAsset(): BelongsTo
    {
        return $this->belongsTo(
            Asset::class,
            'target_asset_id'
        );
    }
}
