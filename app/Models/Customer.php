<?php

namespace App\Models;


use App\Traits\ModelLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, ModelLog;

    protected $table = 'customers';
    protected $guard = 'customer';

    protected $fillable = [
        'salutation',
        'name',
        'dob',
        'email',
        'phone',
        'country_code',
        'password',
        'image',
        'auth_token',
        'update_device_token',
        'tax_number',
        'gst',
        'company_name',
        'company_address',
        'locality',
        'pin',
        'discount',
        'rating',
        'address',
        'is_active',
        'created_by',
        'referrel_customer_id',
        'refer_code',

    ];

    public static $salutations = [
        "Mr." => "Mr.",
        "Ms." => "Ms.",
        "Mrs." => "Mrs.",
        "Miss." => "Miss.",
        "Dr." => "Dr."
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function system_log()
    {
        return $this->morphMany(\App\Models\SystemLog::class,'system_logable');
    }

    // Referring customer (the one whose referral code was used)
    public function referredBy()
    {
        return $this->belongsTo(\App\Models\Customer::class, 'referrel_customer_id', 'id');
    }

    // Wallet transactions related to the customer
    public function wallet()
    {
        return $this->hasMany(\App\Models\Wallet::class, 'customer_id');
    }

}
