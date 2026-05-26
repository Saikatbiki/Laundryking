<?php
namespace App\Http\Livewire\Admin\Customers;
use App\Models\Wallet;
use App\Models\Customer;

use App\Http\Helper\CommonHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class Referhistorys extends Component
{
	public $logdetails;

 public function mount($id)
    {
        $this->id = $id;
        $this->referdetails();
    }

    public function referdetails()
    {
        $this->logdetails = Wallet::where('customer_id', $this->id)
	    ->where(function ($query) {
	        $query->where('receive_amount', '>', 0)
	              ->orWhere('deducted_amount', '>', 0);
	    })
	    ->get();
    }

    public function render()
    {
        return view('livewire.admin.customers.referhistory');
    }

}
