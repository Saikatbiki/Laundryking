<?php

namespace App\Http\Livewire\Admin\Reports;

use Livewire\Component;
use PDF;
use DB;
use Auth;
use App\Models\Translation;
use App\Models\OrderDetailsDetail;
use App\Models\OrderDetails;
use App\Models\Outlet;
use App\Models\Service;

class SelectedGarmentReport extends Component
{
    public $from_date, $to_date, $outlet=0, $ordDetDet, $lang, $count, $service_price, $service_id, $garment_name;

    /* render the page */
    public function render()
    {
        $this->report();

        return view('livewire.admin.reports.selectedgarment_report');
    }

    /* processed before render */
    public function mount($id,$from_date = null,$to_date = null)
    {
        $this->service_id = $id;
        $this->garment_name = Service::where('id', $id)->first();
        $this->outlets = Outlet::get();
        $this->from_date = $from_date;
        $this->to_date = $to_date;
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
        $query = OrderDetails::query();

        $query->whereHas('order', function($q) {
            if(Auth::user()->user_type == 2){
                $q->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('service_id',$this->service_id)->where('outlet_id', Auth::user()->outlet_id);
            }else{
                if($this->outlet){
                    $q->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('service_id',$this->service_id)->where('outlet_id', $this->outlet);
                }else{
                    $q->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('service_id',$this->service_id);
                }
            }
        });

        $this->ordDetDet = $query->latest()->get();
    }
    public function goBack()
    {
        return redirect()->route('admin.garment_report');
    }
}