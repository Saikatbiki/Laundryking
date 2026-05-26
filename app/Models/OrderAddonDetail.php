<?php

namespace App\Models;

use App\Traits\ModelLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class OrderAddonDetail extends Model
{
    use HasFactory, SoftDeletes, ModelLog;

    protected $fillable = [
        'order_id',
        'order_detail_id',
        'addon_id',
        'addon_name',
        'addon_price',
        'is_active'
    ];

    public function order_details()
    {
        return $this->belongsTo(\App\Models\OrderDetails::class, 'order_detail_id', 'id');
    }

    public function order()
    {
        return $this->belongsTo(\App\Models\Order::class, 'order_id', 'id');
    }
}
