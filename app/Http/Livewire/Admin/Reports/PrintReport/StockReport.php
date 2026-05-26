<?php
namespace App\Http\Livewire\Admin\Reports\PrintReport;
use Livewire\Component;
use Auth;
use App\Models\Order;
use App\Models\Outlet;

class StockReport extends Component
{
    public $from_date,$to_date,$orders,$outlet = 0;

    /* render the content */
    public function render()
    {
        return view('livewire.admin.reports.print-report.stock-report')
            ->extends('layouts.print-layout')
            ->section('content');
    }

    /* process before render */
    public function mount($from_date = null,$to_date = null, $outlet = null) {
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->outlet = $outlet;
        if(Auth::user()->user_type == 2){
            $this->orders = Order::where('outlet_id',Auth::user()->outlet_id)->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->groupBy('outlet_id')->get();
        }else{
            if($this->outlet){
                $this->orders = Order::where('outlet_id',$this->outlet)->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->groupBy('outlet_id')->get();
            }else{
                $this->orders = Order::whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->groupBy('outlet_id')->get();
            }
        }
    }
}