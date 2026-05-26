<?php

namespace App\Models;

use App\Traits\ModelLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceAddon extends Model
{
    use HasFactory, ModelLog;

    protected $fillable = [
        'addon_id',
        'service_id',
        'is_active',
    ];
}
