<?php
namespace App\Http\Livewire\Admin\Reports\PrintReport;
use Auth;
use Livewire\Component;

class ReferReport extends Component
{
    public $from_date,$to_date,$referlist,$search;

    /* render the page */
    public function render()
    {
        return view('livewire.admin.reports.print-report.refer-report')
            ->extends('layouts.print-layout')
            ->section('content');
    }

    /* process before render */
    public function mount($from_date = null,$to_date = null, $search= null) {
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->search = $search;

    	$query = \App\Models\Customer::query();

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
}