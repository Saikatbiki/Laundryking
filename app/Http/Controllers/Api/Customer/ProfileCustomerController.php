<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Helper\CommonHelper;
use App\Models\Customer;
use App\Models\Order;
use App\Models\MasterSettings;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Wallet;
use Auth;
use Illuminate\Http\Request;
use Validator;

class ProfileCustomerController extends Controller
{
    protected $customer;

    public function __construct()
    {
        $this->customer = Auth::guard('customer')->user();
    }

    public function index(Request $request)
    {
        $customer = $this->customer;
        $membership = Membership::where('id', $this->customer->membership)->first();
        $lk_credit = Wallet::where('customer_id', $this->customer->id)->sum('receive_amount');
        $lk_debit = Wallet::where('customer_id', $this->customer->id)->sum('deducted_amount');
        $credit = $lk_credit - $lk_debit;
        $order = Order::where('customer_id', $this->customer->id)->get();
        $total_amnt = Order::where('status', 9)->where('customer_id',$this->customer->id)->sum('total');
        $outstanding_amount = 0;
        $payment_done = 0;
        $query = Payment::query();
        $query->whereHas('orderz', function($q) {
            $q->where('status', 9)->where('customer_id',$this->customer->id);
        });
        $payment_done = $query->sum('received_amount');
        $totalorderamount = \App\Models\Order::where('customer_id', $this->customer->id)->sum('total');
        $totalorderrecvd = \App\Models\Payment::where('customer_id', $this->customer->id)->sum('received_amount');
        // $wallet1 = Wallet::where('customer_id', $this->customer->id)->sum('receive_amount');
        $outstanding_amount = ($totalorderamount - $totalorderrecvd );
        if($membership){
            $icon = url('uploads/membership/'.$membership->icon);
        }else{
            $icon = '';
        }
        if($customer->pin == 0){
            $pincode = '';
        } else {
            $pincode = $customer->pin;
        }
        if ($customer) {
            $file = 'uploads/customer/' . $customer->image;
            $image = CommonHelper::file_exists_path($file);
            $customer_data = array(
                'customer_id' => $customer->id,
                'name' => $customer->name,
                'membership' => $membership->membership_name ?? '',
                'membership_image' => $icon,
                'email' => $customer->email ?? '',
                'country_code' => $customer->country_code ?? '',
                'phone' => $customer->phone,
                'address' => $customer->address ?? '',
                'pincode' => (string)$pincode ?? '' ,
                'rating' => $customer->rating ?? '',
                'locality' => $customer->locality ?? '',
                'discount' =>number_format($customer->discount ?? '',2),
                'date-of-birth' => $customer->dob ?? '',
                'gst' => $customer->gst ?? '',
                'company_name' => $customer->company_name ?? '',
                'company_address' => $customer->company_address ?? '',
                'outstanding_amount' => number_format($outstanding_amount, 2),
                'Lk_Credit' => number_format($credit, 2),
                'orders' => $order->count(),
                'image' => $image,
            );
            return response()->json([
                'status' => 1,
                'message' => 'Profile Details.',
                'response' => $customer_data,
            ]);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'No Data Found.',
            ]);
        }
    }

    public function updatecustomer(Request $request)
    {
        //Validation
        $rules = [
            'name' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->messages()->first(),
            ]);
        }
        if($request->gst)  {
            $rules = [
                'company_name' => 'required',
                'company_address' => 'required',
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->messages()->first(),
                ]);
            }
        }

        //Update
        $image = '';
        if ($request->has('image')) {
            $path = 'customer';
            $image = CommonHelper::imageupload($request->file('image'), $path);
        } else {
            $customer = Customer::where('id', $this->customer->id)->first();
            $image = $customer->image;
        }
        $data['name'] = $request->name;
        $data['image'] = $image;
        $data['address'] = $request->address;
        $data['pin'] = $request->pincode;
        $data['locality'] = $request->locality;
        $data['dob'] = $request->dob;
        $data['gst'] = $request->gst;
        $data['company_name'] = $request->company_name;
        $data['company_address'] = $request->company_address;
        Customer::where('id', $this->customer->id)->update($data);

        return response()->json([
            'status' => 1,
            'message' => 'Profile updated successfully.',
        ]);
    }

    public function delete_customer(Request $request)
    {
        $checkuser = Customer::where('id', $this->customer->id)->where('is_active', '1')->first();
        if ($checkuser) {
            $data['is_active'] = 0;
            Customer::where('id', $this->customer->id)->update($data);
            // Customer::where('id', $this->customer->id)->delete();
            return response()->json([
                'status' => 1,
                'message' => 'Deleted Successfully',
            ]);
        }
    }

    public function outstanding_list()
    {
        //Outstanding Orders
        $outstanding_data = [];
        $outstanding_orders = Order::addSelect(['received_amount_sum' => Payment::selectRaw('COALESCE(sum(received_amount), 0) as total')->whereColumn('order_id', 'orders.id')->groupBy('order_id')])
            ->whereNotIn('status', [10])
            ->where('customer_id', $this->customer->id)
            ->havingRaw('COALESCE(received_amount_sum, 0) < orders.total')
            ->latest()
            ->get();

        if ($outstanding_orders) {
            foreach ($outstanding_orders as $u) {
                $due_amount = Order::where('id', $u->id)->where('customer_id', $this->customer->id)->sum('total');
                $paid_amount = Payment::where('order_id', $u->id)->where('customer_id', $this->customer->id)->sum('received_amount');

                $outstanding_data[] = array(
                    'id' => $u->id,
                    'order_number' => $u->order_number,
                    'order_date' => date('D, d M Y', strtotime($u->created_at ?? '')),
                    'customer_name' => $u->customer_name,
                    'sub_total' => number_format($u->sub_total,2),
                    'addon_total' => number_format($u->addon_total,2),
                    'discount' => number_format($u->discount,2),
                    'express_charge' => number_format($u->express_charge,2),
                    'delivery_charge' => number_format($u->delivery_charge, 2),
                    'voucher_discount' => number_format($u->voucher_discount, 2),
                    'cgst_amount' => number_format($u->cgst_amount, 2),
                    'cgst_percentage' => number_format($u->cgst_percentage, 2),
                    'sgst_percentage' => number_format($u->sgst_percentage, 2),
                    'sgst_amount' => number_format($u->sgst_amount, 2),
                    'total_amount' => number_format($u->total,2),
                    'outstanding_amount' => number_format($due_amount ,2),
                    'paid_amount' => number_format($paid_amount ,2)
                );
            }
        }

        //Wallet History
        $credit_data = [];
        $lk_transaction = Wallet::where('customer_id', $this->customer->id)->orderBy('id', 'desc')->get();

        if ($lk_transaction) {
            foreach ($lk_transaction as $lk) {
                if ($lk->order_id) {
                    $orderss = Order::where('id', $lk->order_id)->first();
                    $order_number = $orderss->order_number ;
                } else {
                    $order_number = 'N/A';
                }
                $credit_data[] = [
                    'order_number' => $order_number,
                    'paid_amount' => number_format($lk->receive_amount, 2),
                    'order_date' => date('D, d M Y', strtotime($lk->created_at ?? '')),//Payment date
                    'deducted_amount' => number_format($lk->deducted_amount, 2),
                    'remarks' => $lk->remarks,
                ];
            }
        }

        $responseData = [
            'status' => 1,
            'message' => 'Outstanding and Lk Credit List',
        ];

        if (empty($credit_data) && empty($outstanding_data)) {
            $responseData['message'] = 'No data found for Lk Credit and Outstanding';
        } else {
            $responseData['data']['Outstanding'] = $outstanding_data;
            $responseData['data']['LKCredit'] = $credit_data;
        }

        return response()->json($responseData);

    }

    public function outstandingpayment(Request $request){
        $data = [];
        $financial_year = MasterSettings::where('master_title', 'default_financial_year')->where('is_active', 1)->first();
        $order = Order::with('payment')->where('customer_id', $this->customer->id)->where('status', 9)->get();
        if ($order) {
            foreach ($order as $u) {
                if(($u->total - $u->payment->received_amount) > 0 && $request->outstanding_amount > 0){
                    $data[] = array(
                        'receive_amount' => number_format($u->payment->received_amount ,2),
                        'total_amount'=> number_format($u->total ,2),
                        'order_id' => $u->id,
                    );
                    Payment::create([
                        'payment_date' => \Carbon\Carbon::today()->toDateString(),
                        'customer_id' => $this->customer->id ?? null,
                        'customer_name' => $u->customer_name ?? null,
                        'order_id' => $u->id,
                        'payment_type' => $request->payment_type,
                        'payment_note' => $request->note,
                        'financial_year_id' => $financial_year->id,
                        'received_amount' =>$u->total - $u->payment->received_amount,
                        'created_by' => Auth::user()->id,
                    ]);
                }
            }
            return response()->json([
                'status' => 1,
                'message' => 'Outstanding Payment Successfull',
                'response' => $data,
            ]);
        }else {
            return response()->json([
                'status' => 1,
                'message' => 'Nothing to be paid',
            ]);
        }
    }

    //membership tier 
    public function membership()
    {
        $data = array();
        $membership = Membership::where('is_active', 1)->get();
        foreach($membership as $m){
            if($m->delivery_fee==1)
            {
                $del_applicable = 'Applicable';
            }else{
                $del_applicable = 'Not Applicable';
            }
            $data[] = array(
                'membership_name'=>$m->membership_name,
                'min_price'=>$m->min_price,
                'max_price'=>$m->max_price,
                'discount'=>$m->discount ,
                'express_fee'=>$m->express_fee,
                'delivery_fee'=>$del_applicable,
                'icon'=>asset('/uploads/membership/'.$m->icon),
            );
        }
        return response()->json([
            'status' => 1,
            'message' => 'Membership Tier.',
            'response' => $data,
        ]);
    }
}
