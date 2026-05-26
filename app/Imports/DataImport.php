<?php

namespace App\Imports;
use Maatwebsite\Excel\Concerns\ToModel;
use App\Models\Customer;
use App\Http\Helper\CommonHelper;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\WithStartRow;

class DataImport implements ToModel, WithStartRow
{
    public $data;
    protected $uniqueIdentifiers = [];
    public function model(array $row)
    {
        $refer_code = CommonHelper::myrefercode();
        $existingRecord = Customer::where('phone', $row['6'])->first();
        if (!$existingRecord) {
            $data = [
                'id' => $row[0],
                'salutation' => $row[1],
                'name' => $row[2],
                'dob' => $this->isValidDate($row[3]) ? $row[3] : null,
                'email' => $row[4],
                'country_code' => $row[5] ??'',
                'phone' => $row[6] ?? '',
                'password' => $row[7],
                'image' => $row[8],
                'membership' => $row[9] ??'',
                'membership_start_date' => $row[10] ??'',
                'membership_end_date' => $row[11] ??'',
                'auth_token' => $row[12],
                'tax_number' => $row[13],
                'gst' => $row[14],
                'company_name' => $row[15],
                'company_address' => $row[16],
                'locality' => $row[17],
                'pin' => $row[18] ??'',
                'discount' => $row[19] ??'',
                'rating' => $row[20] ??'',
                'address' => $row[21],
                'refer_code' => $refer_code,
                'referrel_customer_id' => $row[23] ??'',
                'device_token' => $row[24],
                'is_active' => $row[25] ??'',
                'created_by' => $row[26] ??'',
            ];
            Customer::create($data);
        }
        return null;
    }

    function isValidDate($date) {
        return strtotime($date) !== false;
    }

    public function startRow(): int
    {
        return 2;
    }
    
}
