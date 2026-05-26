<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Payment;
use App\Models\Wallet;
use App\Models\Order;
use Carbon\Carbon;


class CashbackCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cashback:cron';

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
        $cashbackorders = Order::where('cashback_amount', '>', 0)->where('cashback_flag', 0)->get();
        
        foreach($cashbackorders as $cashbackorder)
        {
            $paid_amount = Payment::where('order_id',$cashbackorder->id)->sum('received_amount');
            if($paid_amount){
                $balance = number_format($cashbackorder->total - $paid_amount,2);
                
                if($cashbackorder->status == 9 && $balance == 0)
                {
                    Wallet::create([
                        'receive_amount' => $cashbackorder->cashback_amount,
                        'customer_id' => $cashbackorder->customer_id,
                        'remarks' =>"Cashback for Membership",
                    ]);

                    $order_update = Order::where('id', $cashbackorder->id)->update([
                        'cashback_flag' => 1,
                    ]);

                }
            } 
        }

        \Log::info("Cashback Cron is working fine!");
    }
}
