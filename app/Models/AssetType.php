<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetType extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'status',
        'description',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function fields(): HasMany
    {
        return $this->hasMany(AssetTypeField::class)
            ->orderBy('sort_order');
    }
}
