<?php
namespace App\Http\Livewire\Admin\Reports\PrintReport;
use Livewire\Component;
use App\Models\Order;
use App\Models\WorkshopReport;

class WorkstationNoteReport extends Component
{
    public $orders,$workstation=0,$ordDetDet, $workshop_report;

    /* render the content */
    public function render()
    {
        return view('livewire.admin.reports.print-report.workstationnote-report')
            ->extends('layouts.print-layout')
            ->section('content');
    }

    /* process before render */
    public function mount($from_date = null,$to_date = null,$workstation = null) {
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->workstation;
        $this->workshop_report =WorkshopReport::whereDate('created_at', '>=', $this->from_date)->whereDate('created_at', '<=', $this->to_date)->get();

    }
}