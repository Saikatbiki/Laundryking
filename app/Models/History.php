<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class History extends Model
{
    use HasFactory;

    protected $table = 'history';

    protected $fillable = [
        'reference_table',
        'reference_id',
        'actor_id',
        'body'
    ];

    /* user relation */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'actor_id', 'id');
    }
}
