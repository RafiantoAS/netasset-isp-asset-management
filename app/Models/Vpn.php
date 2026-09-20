<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vpn extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'name',
        'vpn_type',
        'endpoint',
        'peer',
        'status',
        'description',
        'notes',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
