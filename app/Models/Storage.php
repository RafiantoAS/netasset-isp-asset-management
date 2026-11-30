<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Storage extends Model
{
    use HasFactory;

    protected $table = 'storage';

    protected $primaryKey = 'storage_id';

    protected $fillable = [
        'asset_id',
        'storage_type',
        'capacity_gb',
        'used_gb',
        'raid_type',
        'description',
    ];

    public function asset()
    {
        return $this->belongsTo(
            Asset::class,
            'asset_id',
            'id'
        );
    }
}
