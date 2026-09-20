<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\IpAddress;

class IpPool extends Model
{
    protected $fillable = [
        'name',
        'cidr',
        'description',
        'gateway',
        'dns_servers',
        'vlan_id',
        'status',
        'notes',
    ];

    protected $casts = [
        'vlan_id' => 'integer',
    ];

    public function ipAddresses()
    {
        return $this->hasMany(IpAddress::class, 'ip_pool_id');
    }
}
