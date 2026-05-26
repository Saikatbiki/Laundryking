<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Wallet;
use App\Models\Order;
use App\Models\CustomerMembershipLog;
use Carbon\Carbon;

class MembershipCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'membership:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $customers = Customer::where('is_active',1)->get();

       
        foreach($customers as $customer){
            $orderamount_recvd = Payment::where('customer_id', $customer->id)->sum('received_amount');
            $totalwallet_amount = Wallet::where('customer_id', $customer->id)->sum('receive_amount');
            $totalamount_recvd = ($orderamount_recvd - $totalwallet_amount);
            
            if($totalamount_recvd){
                $mebershipcalculate = Membership::where('min_price', '<=', $totalamount_recvd)->orderBy('id', 'DESC')->first();  
                if($mebershipcalculate){
                    $membership_id = $mebershipcalculate->id;
                    $currentcustomer_membership = $customer->membership;
                    
                    if($currentcustomer_membership != $membership_id)
                    {
                        $expiredate = Carbon::now()->addDays(180)->toDateString();
                        $membership_update = Customer::where('id', $customer->id)->update([
                            'membership' => $membership_id,
                            'membership_start_date'=> Carbon::today()->toDateString(),
                            'membership_end_date'=> $expiredate
                        ]);

                        $membershiplog = new CustomerMembershipLog();
                        $membershiplog->membership_id = $membership_id;
                        $membershiplog->customer_id = $customer->id;
                        $membershiplog->membership_start_date = \Carbon\Carbon::today()->toDateString();
                        $membershiplog->membership_end_date = $expiredate;

                        $membershiplog->save();
                    }
                }
            }
        }

        \Log::info("Membership Cron is working fine!");
    }
}
