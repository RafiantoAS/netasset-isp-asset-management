<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asn extends Model
{
    protected $fillable = [
        'asn',
        'name',
        'organization',
        'description',
        'status',
        'notes',
    ];

    protected $casts = [
        'asn' => 'integer',
    ];
}
