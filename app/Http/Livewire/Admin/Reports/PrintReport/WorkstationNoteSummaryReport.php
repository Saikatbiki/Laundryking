<?php
namespace App\Http\Livewire\Admin\Reports\PrintReport;
use Livewire\Component;
use App\Models\Order;
use App\Models\OrderDetailsDetail;
use App\Models\Workstation;
use App\Models\WorkshopReport;
class WorkstationNoteSummaryReport extends Component
{
    public $orders,$workstation=0,$ordDetDet, $workshop_report;

    /* render the content */
    public function render()
    {
        return view('livewire.admin.reports.print-report.workstationnotesummary-report')
            ->extends('layouts.print-layout')
            ->section('content');
    }

    /* process before render */
    public function mount($reports_id) {


        
        $this->reports_id  = $reports_id;

        $this->workshop_report =WorkshopReport::where('id',$reports_id)->first();
        $workshop_report = $this->workshop_report;
        $this->report_id = $workshop_report->report_id;
        $this->workstations = Workstation::get();
        $this->from_date = \Carbon\Carbon::today()->toDateString();
        $this->to_date = \Carbon\Carbon::today()->toDateString();
       
        $wrkshp_rpt = WorkshopReport::where('id', $this->reports_id)->first();
        $this->ordDetDet = OrderDetailsDetail::where('workshop_report_id', $wrkshp_rpt->report_id)->first();
    }
}