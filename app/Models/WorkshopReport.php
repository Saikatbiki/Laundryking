<?php

namespace App\Models;

use App\Traits\ModelLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkshopReport extends Model
{
    use HasFactory, ModelLog;

    protected $table = 'workshop_report';

    protected $fillable = [
        'outlet_id',
        'workshop_id',
        'report_id',
        'note',
        'created_by',
    ];
}
