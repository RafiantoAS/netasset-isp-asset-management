<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rack extends Model
{
    use HasFactory;

    protected $table = 'racks';

    protected $primaryKey = 'rack_id';

    protected $fillable = [
        'rack_name',
        'location_id',
        'rack_type',
        'row',
    ];

    public function location()
    {
        return $this->belongsTo(
            Location::class,
            'location_id',
            'id'
        );
    }
}