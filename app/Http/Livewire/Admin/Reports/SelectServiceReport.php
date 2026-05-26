<?php

namespace App\Http\Livewire\Admin\Reports;

use Livewire\Component;
use PDF;
use Auth;
use App\Models\Translation;
use App\Models\Outlet;
use App\Models\ServiceType;
use App\Models\ServiceCategory;
use App\Models\OrderDetails;

class SelectServiceReport extends Component
{
    public $outlets, $rows, $ordDetDet, $service_id, $outlet=0, $category=0,  $lang, $from_date, $to_date, $service_name;

    /* render the page */
    public function render()
    {
        return view('livewire.admin.reports.selectservice-report');
    }

    /* processed before render */
    public function mount($id,$from_date = null,$to_date = null)
    {
        $this->service_type_id = $id;
        $this->service_name = ServiceType::where('id', $id)->first();
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->outlets = Outlet::get();
        $this->categories = ServiceCategory::get();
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
        $query->whereHas('service', function($q) {
            if($this->category){
                $q->where('service_category_id', $this->category);
            }
        });
        $query->whereHas('order', function($q) {
            if(Auth::user()->user_type==2){
                $q->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('outlet_id', Auth::user()->outlet_id);
            }else{
                if($this->outlet){
                    $q->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('outlet_id', $this->outlet);
                }else{
                    $q->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date);

                }
            }
        });

        $this->ordDetDet = $query->where('service_type_id', $this->service_type_id)->latest()->get();

    }

    public function goBack()
    {
        return redirect()->route('admin.service_report');
    }
}