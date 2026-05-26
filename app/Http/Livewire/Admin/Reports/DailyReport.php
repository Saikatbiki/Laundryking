<?php
namespace App\Http\Livewire\Admin\Reports;
use App\Models\Translation;
use App\Models\Wallet;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class DailyReport extends Component
{
    public $today, $new_order, $delivered_orders,$lk_back_amount, $total_payment, $total_expense, $total_sales,$lang, $net_order_value;
    /* render the page */
    public function render()
    {
        return view('livewire.admin.reports.daily-report');
    }
    /* processed before render */
    public function mount() {

        $this->today =\Carbon\Carbon::today()->toDateString();
        if(session()->has('selected_language'))
        {
            $this->lang = Translation::where('id',session()->get('selected_language'))->first();
        }
        else{
            $this->lang = Translation::where('default',1)->first();
        }
        $this->report();
    }
    /*processed on update of the element */
    public function updated($name,$value) {
        /* any updated on $today model */
        if(($name="today") && ($value!=""))
         {
             $this->today = $value;
        }
        $this->report();
    }
    /* report section */ 
    public function report(){
        if(Auth::user()->user_type==2){
             $this->new_order = \App\Models\Order::whereDate('order_date',$this->today)->where('outlet_id',Auth::user()->outlet_id)->count();
        }else{
            $this->new_order = \App\Models\Order::whereDate('order_date',$this->today)->count();
        }
        if(Auth::user()->user_type==2){
             $this->delivered_orders = \App\Models\Order::whereDate('order_date',$this->today)->where('status',9)->where('outlet_id',Auth::user()->outlet_id)->count();
        }else{
            $this->delivered_orders = \App\Models\Order::whereDate('order_date',$this->today)->where('status',9)->count();
        }
        if(Auth::user()->user_type==2){
        $this->total_payment = \App\Models\Payment::with("orderz")
            ->whereHas('orderz', function($query) {
                $query->where('outlet_id', Auth::user()->outlet_id)->whereDate('order_date', $this->today);
            })
            ->sum('received_amount');

        $this->lk_back_amount =\App\Models\Wallet::with('order')->whereHas('order', function($query) {
            $query->where('outlet_id', Auth::user()->outlet_id)->whereDate('order_date', $this->today);
        })
        ->sum('receive_amount');

        }else{
             $this->total_payment = \App\Models\Payment::with("orderz")
            ->whereHas('orderz', function($query) {
                $query->whereDate('order_date', $this->today);
            })
            ->sum('received_amount');
            $this->lk_back_amount =\App\Models\Wallet::with('order')->whereHas('order', function($query) {
                $query->whereDate('order_date', $this->today);
            })
            ->sum('receive_amount');
        }
             $this->total_expense = \App\Models\Expense::whereDate('expense_date',$this->today)->sum('expense_amount');
        if(Auth::user()->user_type==2){
            $this->total_sales = \App\Models\Order::whereDate('order_date',$this->today)->where('status', '>', 1)->whereNotIn('status', [11, 10])->sum('total');
            $sale_without_cgst = \App\Models\Order::whereDate('order_date',$this->today)->where('status', '>', 1)->whereNotIn('status', [11, 10])->sum('cgst_amount');
            $sale_without_sgst = \App\Models\Order::whereDate('order_date',$this->today)->where('status', '>', 1)->whereNotIn('status', [11, 10])->sum('sgst_amount');
            $this->net_order_value = $this->total_sales - $sale_without_cgst - $sale_without_sgst;
        }else{
            $this->total_sales = \App\Models\Order::whereDate('order_date', $this->today)
            ->where('status', '>', 1)
            ->whereNotIn('status', [11, 10])
            ->sum('total');
            $sale_without_cgst = \App\Models\Order::whereDate('order_date',$this->today)->where('status', '>', 1)->whereNotIn('status', [11, 10])->sum('cgst_amount');
            $sale_without_sgst = \App\Models\Order::whereDate('order_date',$this->today)->where('status', '>', 1)->whereNotIn('status', [11, 10])->sum('sgst_amount');
            $this->net_order_value = $this->total_sales - $sale_without_cgst - $sale_without_sgst;
        }
    }
}