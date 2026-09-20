<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterfaceModel extends Model
{
    use HasFactory;

    protected $table = 'interfaces';

    protected $fillable = [
        'asset_id',
        'name',
        'type',
        'mac_address',
        'mtu',
        'status',
        'description',
        'notes',
    ];

    protected $casts = [
        'asset_id' => 'integer',
        'mtu' => 'integer',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
