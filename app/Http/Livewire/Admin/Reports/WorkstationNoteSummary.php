<?php
namespace App\Http\Livewire\Admin\Reports;
use Livewire\Component;
use PDF;
use App\Models\Translation;
use App\Models\Workstation;
use App\Models\WorkshopReport;
use App\Models\OrderDetailsDetail;
use App\Models\OrderDetails;
use App\Models\Order;

class WorkstationNoteSummary extends Component
{
    public $workstations, $report_id, $from_date, $reports_id, $to_date, $rows, $workshop_report, $ordDetDet, $workstation=0, $quantity, $lang, $outlet, $workstationid;

    /* render the page */
    public function render()
    {
        $this->report();
        return view('livewire.admin.reports.workstationnotesummary-report');
    }

    /* processed before render */
    public function mount($id)
    {
        $this->reports_id = $id;
        $this->workshop_report =WorkshopReport::where('id',$id)->first();
        $workshop_report = $this->workshop_report;
        $this->report_id = $workshop_report->report_id;
        $this->workstations = Workstation::get();
        $this->from_date = \Carbon\Carbon::today()->toDateString();
        $this->to_date = \Carbon\Carbon::today()->toDateString();
        if (session()->has('selected_language')) {
            $this->lang = Translation::where('id', session()->get('selected_language'))->first();
        } else {
            $this->lang = Translation::where('default', 1)->first();
        }
    }

    /*processed on update of the element */
    public function updated($name, $value)
    {
        $this->report();
    }

    /* report section */
    public function report()
    {
        $query = OrderDetailsDetail::query();
        $this->ordDetDet = $query->where('workshop_report_id', $this->report_id)->first();
    }

    /* download report */
    public function downloadFile()
    {
        $reports_id = $this->workshop_report->id;
        $pdfContent = PDF::loadView('livewire.admin.reports.download-report.workstationnotesummary-report', compact('reports_id'))->output();

        return response()->streamDownload(fn () => print($pdfContent), "WorkstationNoteSummaryReport".".pdf");
    }
}