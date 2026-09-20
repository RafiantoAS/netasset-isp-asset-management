<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'certificate_code',
        'name',
        'description',
        'type',
        'issuer',
        'serial_number',
        'domain',
        'san',
        'valid_from',
        'valid_until',
        'lifecycle_status',
        'operational_status',
        'customer',
        'provider',
        'location',
        'related_asset',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_until' => 'date',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
