<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'customer_code',
        'name',
        'customer_type',
        'contact',
        'email',
        'phone',
        'address',
        'status',
        'notes',
    ];
}
