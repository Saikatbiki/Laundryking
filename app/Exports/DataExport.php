<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Customer;

class DataExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Customer::all();
    }

    public function headings(): array
    {
        return [
            'id',
            'salutation',
            'name',
            'dob',
            'email',
            'ountry_code',
            'phone',
            'image',
            'Membership',
            'membership_start_date',
            'membership_end_date',
            'auth_token',
            'tax_number',
            'gst',
            'company_name',
            'company_address',
            'locality',
            'pin',
            'discount',
            'rating',
            'address',
            'refer_code',
            'referrel_customer_id',
            'device_token',
            'is_active',
            'created_by',
            'verified_at',
            'created_at',
            'updated_at',
        ];
    }
}

