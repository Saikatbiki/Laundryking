<?php

namespace App\Models;

use App\Traits\ModelLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderDetailsDetail extends Model
{
    use HasFactory, SoftDeletes, ModelLog;

    protected $fillable = [
        'order_id',
        'order_detail_id',
        'image',
        'garment_tag_id',
        'garment_name',
        'remarks',
        'rewash_image',
        'rewash_note',
        'is_active',
        'accepted',
        'ready_at',
        'status',
        'delivered_at',
        'rewash_confirm'
    ];

    public function order_details()
    {
        return $this->belongsTo(\App\Models\OrderDetails::class, 'order_detail_id', 'id');
    }
}
