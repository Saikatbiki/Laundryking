<?php
namespace App\Http\Livewire\Admin\Reports\PrintReport;
use Auth;
use Livewire\Component;

class SalesReport extends Component
{
    public $from_date,$to_date,$orders,$outlet;

    /* render the page */
    public function render()
    {
        return view('livewire.admin.reports.print-report.sales-report')
            ->extends('layouts.print-layout')
            ->section('content');
    }

    /* process before render */
    public function mount($from_date = null,$to_date = null) {
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        if(Auth::user()->user_type == 2){
            $this->orders = \App\Models\Order::whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('status', 9)->where('outlet_id',Auth::user()->outlet_id)->latest()->get();
        }else{
            if ($this->outlet){
                $this->orders = \App\Models\Order::whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('status', 9)->where('outlet_id',$this->outlet)->latest()->get();
            } else{
                $this->orders = \App\Models\Order::whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('status', 9)->latest()->get();
            }
        }
    }
}