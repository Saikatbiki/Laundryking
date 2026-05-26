<?php
namespace App\Http\Livewire\Admin\Reports;
use Livewire\Component;
use App\helper;
use PDF;
use Auth;
use App\Models\Translation;

class SalesReport extends Component
{
    public $from_date, $to_date, $orders, $lang, $outlet=0;

    /* render the page */
    public function render()
    {
        return view('livewire.admin.reports.sales-report');
    }

    /* processed before render */
    public function mount()
    {
        $this->from_date = \Carbon\Carbon::today()->toDateString();
        $this->to_date = \Carbon\Carbon::today()->toDateString();
        $this->outlets = \App\Models\Outlet::get();
        if (session()->has('selected_language')) {
            $this->lang = Translation::where('id', session()->get('selected_language'))->first();
        } else {
            $this->lang = Translation::where('default', 1)->first();
        }
        $this->report();
    }

    /*processed on update of the element */
    public function updated($name, $value)
    {
        $this->report();
    }

    /* report section */
    public function report()
    {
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

    /* download pdf file */
    public function downloadFile()
    {
        $from_date = $this->from_date;
        $to_date = $this->to_date;
        $outlet = $this->outlet;
        $pdfContent = PDF::loadView('livewire.admin.reports.download-report.sales-report', compact('from_date', 'to_date','outlet'))->output();
        return response()->streamDownload(fn () => print($pdfContent), "SalesReport_from_" . $from_date . ".pdf");
    }
}