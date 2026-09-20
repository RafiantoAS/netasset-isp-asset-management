<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class License extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'license_code',
        'name',
        'description',
        'type',
        'vendor',
        'product',
        'license_id',
        'seats',
        'used_seats',
        'start_date',
        'expiry_date',
        'lifecycle_status',
        'operational_status',
        'customer',
        'provider',
        'location',
        'related_asset',
    ];


    protected $casts = [
        'seats' => 'integer',
        'used_seats' => 'integer',

        'start_date' => 'date',
        'expiry_date' => 'date',
    ];


    /*
    |--------------------------------------------------------------------------
    | ASSET RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function asset()
    {
        return $this->belongsTo(
            Asset::class
        );
    }
}
