<?php
namespace App\Http\Livewire\Admin\Service;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Translation;
use Livewire\Component;
class ServiceList extends Component
{
    public $services,$search_query,$category_filter,$lang,$deleteId;
    protected $queryString = ['search_query', 'category_filter'];

    /* render the page */
    public function render()
    {
        return view('livewire.admin.service.service-list');
    }

    /* process before render */
    public function mount()
    {
        $this->services = $this->filterdata();

        $this->allcategory = ServiceCategory::where('is_active', 1)->get();

        if(session()->has('selected_language')) {
            /* if session has selected language */
            $this->lang = Translation::where('id',session()->get('selected_language'))->first();
        } else{
            /* if session has no selected language */
            $this->lang = Translation::where('default',1)->first();
        }
    }

    public function filterdata()
    {
        $service = Service::with(['servicedetails' => function ($query) {
            $query->with('service_type');
        }]);

        if($this->search_query || $this->search_query != '') {
            $service->where('service_name','like','%'.$this->search_query.'%');
        }

        if($this->category_filter || $this->category_filter != ''){
            $service->where('service_category_id', $this->category_filter);
        }

        $service = $service->orderBy('position', 'ASC')->get();

        return $service;
    }

    public function deleteID($id)
    {
        $this->deleteId = $id;
    }

    /* delete the service */
    public function delete()
    {
        $doesntExist = \App\Models\OrderDetails::where('service_id', $this->deleteId)->doesntExist();

        if ($doesntExist) {
            /* if addon has any childen */
            $addon = Service::where('id', $this->deleteId)->delete();
            $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => 'Service deleted Successfully!']);
        } else {
            /* if addon has no children */
            $this->dispatchBrowserEvent('alert', ['type' => 'error',  'message' => 'Service deletion restricted!']);
        }

        $this->services = $this->filterdata();
        $this->emit('closemodal');
    }

    /* process while update the content */
    public function updated($name,$value)
    {
        /* if the updated element is search_query */
        $this->services = $this->filterdata();
    }

    public function updateTaskOrder($position){
        foreach ($position as $p){
            Service::where("id", $p["value"])->update(["position" => $p["order"]]);
        }

        $this->services = $this->filterdata();
    }
}