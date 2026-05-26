<?php

namespace App\Models;

use App\Traits\ModelLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerAddresses extends Model
{
    use HasFactory, ModelLog;

    protected $fillable = [
        'customer_id',
        'flat_number',
        'area',
        'address',
        'route_suggestion',
        'address_type',
        'other',
        'latitude',
        'longitude',
        'pincode'
    ];
}
