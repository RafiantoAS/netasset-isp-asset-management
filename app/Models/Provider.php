<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    protected $fillable = [
        'provider_code',
        'name',
        'provider_type',
        'asn',
        'contact',
        'email',
        'phone',
        'address',
        'status',
        'notes',
    ];

    /**
     * Provider has many assets.
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}