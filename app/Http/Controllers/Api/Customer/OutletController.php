<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Traits\SMSService;
use App\Models\MasterSettings;
use App\Models\Outlet;
use Illuminate\Support\Facades\Validator;
use App\Models\Pincode;
use App\Models\Service;
use App\Http\Helper\CommonHelper;
use App\Models\User;
use App\Models\ServiceCategory;
use App\Models\ServiceDetail;
use App\Models\ServiceType;
use Illuminate\Support\Facades\Crypt;
use Auth;
use URL;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    protected $customer;
    public function __construct()
    {
        $this->customer = Auth::guard('customer')->user();
    }

    public function index(Request $request)
    {
        // Extract latitude, longitude, radius, service types, and categories from the request
        $latitude = $request->lat;
        $longitude = $request->long;
        $radius = $request->radius ?? 10; // Radius in kilometers (default: 10 km)
        $serviceTypeIds = $request->service_type_ids ?? []; // Array of service_type_ids
        $serviceCategoryIds = $request->service_category_ids ?? []; // Array of service_category_ids

        // Define validation rules
        $rules = [
            'lat' => 'required|numeric',
            'long' => 'required|numeric',
            'service_type_ids' => 'array', // Optional array of integers
            'service_category_ids' => 'array', // Optional array of integers
        ];

        // Create the validator instance
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->messages()->first(),
            ]);
        }

        // Query for nearby outlets within the radius and filter by service types and categories
        $outlets = Outlet::whereHas('services', function ($query) use ($serviceCategoryIds, $serviceTypeIds) {
            // Filter by service categories if provided
            if (!empty($serviceCategoryIds)) {
                $query->whereIn('service_category_id', $serviceCategoryIds);
            }

            // Join with the ServiceDetails table to filter by service types if provided
            if (!empty($serviceTypeIds)) {
                $query->whereHas('servicedetails', function ($subQuery) use ($serviceTypeIds) {
                    $subQuery->whereIn('service_type_id', $serviceTypeIds);
                });
            }
        })
        ->whereRaw(
            "(6371 * acos(cos(radians(?)) *
            cos(radians(outlet_latitude)) *
            cos(radians(outlet_longitude) - radians(?)) +
            sin(radians(?)) *
            sin(radians(outlet_latitude)))) < ?",
            [$latitude, $longitude, $latitude, $radius]
        )->orderBy('outlet_name')
        ->get();

        // Check if any outlets are found
        if ($outlets->isEmpty()) {
            return response()->json([
                'status' => 0,
                'message' => 'No nearby outlets found.',
            ]);
        }

        // Prepare the outlet details array
        $outletDetails = [];
        foreach ($outlets as $outlet) {
            $outletDetails[] = [
                'id' => $outlet->id,
                'outlet_name' => $outlet->outlet_name ?? '',
                'outlet_address' => $outlet->outlet_address ?? '',
                'outlet_phone' => $outlet->outlet_phone ?? '',
            ];
        }

        // Return the response with the list of outlets and count
        return response()->json([
            'status' => 1,
            'message' => 'Nearby outlets retrieved successfully.',
            'count' => count($outletDetails),
            'data' => $outletDetails,
        ]);
    }






}