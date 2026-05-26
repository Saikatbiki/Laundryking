<?php
namespace App\Http\Livewire\Admin\Reports;
use Livewire\Component;
use App\helper;
use PDF;
use Auth;
use App\Models\Customer;
use App\Models\Wallet;
use App\Models\Translation;

class ReferReport extends Component
{
    public $from_date, $to_date, $search, $referlist, $lang, $outlet=0;

    /* render the page */
    public function render()
    {
        return view('livewire.admin.reports.refer-report');
    }

    /* processed before render */
    public function mount()
    {
        $this->from_date = \Carbon\Carbon::today()->toDateString();
        $this->to_date = \Carbon\Carbon::today()->toDateString();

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

    	// $query = Customer::query();

    	// $query->whereDate('created_at', '>=', $this->from_date)
    	// 			   ->whereDate('created_at', '<=', $this->to_date);

    	// $query->where('referrel_customer_id', '!=', NULL)
    	// 			   ->orWhere('referrel_customer_id', '>', 0);

   		// $query->whereHas('refer', function($q) {
        // 	$q->where('name', 'like', '%' . $search . '%');
    	// });

    	// $this->referlist = $query->where('remarks', 'referral bonus')->latest()->get();

    	$query = Customer::query();

    	$query->whereDate('created_at', '>=', $this->from_date)
    	->whereDate('created_at', '<=', $this->to_date);

    	$query->whereHas('referredBy', function($q) {
        	//$q->where('name', 'like', '%' . $search . '%');
    	})->with('referredBy');

    	$query->where(function ($query) {
		    $query->where('referrel_customer_id', '!=', 0)
		          ->Where('referrel_customer_id', '!=', NULL);
		});

		$this->referlist = $query->latest()->get();
		//dd($this->referlist);
    }

    /* download pdf file */
    public function downloadFile()
    {
        $from_date = $this->from_date;
        $to_date = $this->to_date;
        $search = $this->search;
        $pdfContent = PDF::loadView('livewire.admin.reports.download-report.refer-report', compact('from_date', 'to_date','search'))->output();
        return response()->streamDownload(fn () => print($pdfContent), "ReferReport_from_" . $from_date . ".pdf");
    }
}