<?php
namespace App\Http\Livewire\Admin\Brand;
use Livewire\Component;
use App\Models\Brand;
use App\Models\Translation;
use App\Models\OrderDetails;
use Auth;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\Cursor;
use File;
use DB;
use App\Http\Helper\CommonHelper;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;


class Brands extends Component
{
    use WithFileUploads;
    public $brand_name,$brands,$photo,$showphoto,$search,$lang;
    public $deleteId = '';
    public $editMode = false;
    public $nextCursor;
    protected $currentCursor;
    public $hasMorePages;

    /* validation rules */
    protected $rules = [
        'brand_name' => 'required',
        'photo' => 'image|mimes:jpg,jpeg,png,svg,gif|max:1024',
    ];

    /* called before render */
    public function mount(){
        $this->brands = new EloquentCollection();
        $this->loadBrands();

        if(session()->has('selected_language'))
        { /* if session has selected_language */
            $this->lang = Translation::where('id',session()->get('selected_language'))->first();
        }else{
            $this->lang = Translation::where('default',1)->first();
        }
    }

    /* render the page */
    public function render()
    {
        return view('livewire.admin.brand.brand');
    }

    /* reset input fields */
    public function resetInputFields(){
        $this->brand_name = '';
        $this->photo = '';
    }

    /* store expense category details */
    public function store()
    {
        /* if editmode is false */
        if($this->editMode == false)
        {
            $this->validate();
            $brand = new Brand();

            if($this->photo != ''){
                $filename = time().$this->photo->getClientOriginalName();
                $this->photo->storeAs('uploads/brand', $filename, 'public');
            }

            $brand->brand_name = $this->brand_name;
            $brand->image = $filename ?? null;
            $brand->save();

            $this->resetInputFields();
            $this->emit('closemodal');
            $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => 'Brand has been created!']);
            $this->loadBrands();
        }
    }
    /* set category type value while change the category type */

   

    /* set the content to edit */
    public function edit($id)
    {
        $this->editMode = true;
        $this->brand = Brand::where('id',$id)->first();
        $this->brand_name = $this->brand->brand_name;
        $this->showphoto = $this->brand->image;
    }

    /* update brand*/
    public function update()
    {
        //$this->validate();
        if($this->editMode == true)
        {
            if($this->photo == ''){
                $this->brand->brand_name = $this->brand_name;
                $this->brand->save();
            }else{
                $filename = time().$this->photo->getClientOriginalName();
                $this->photo->storeAs('uploads/brand', $filename, 'public');

                $this->brand->brand_name = $this->brand_name;
                $this->brand->image = $filename;
                $this->brand->save();
            }

            $this->resetInputFields();
            $this->editMode = false;
            $this->emit('closemodal');
            $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => 'Brand has been updated!']);
            $this->loadBrands();
        }
    }

     /* process when update the element */
    public function updated($name,$value)
    {
        if($name == 'search' && $value != '')
        {
           $this->brands = Brand::where(function ($query) use ($value) {
                    $query->where('brand_name', 'like', '%'.$value.'%');
                })->latest()->get();
                $this->reloadBrands();
            }elseif($name == 'search' && $value == ''){
                $this->brands = new EloquentCollection();
                $this->reloadBrands();
            }
    }

    public function loadBrands()
    {

        if ($this->hasMorePages !== null  && ! $this->hasMorePages) {
            return;
        }
        $brandlist = $this->filterdata();
        $this->brands->push(...$brandlist->items());
        if ($this->hasMorePages = $brandlist->hasMorePages()) {
            $this->nextCursor = $brandlist->nextCursor()->encode();
        }
        $this->currentCursor = $brandlist->cursor();
    }

    public function filterdata()
    {
        if($this->search || $this->search != ''){
            $brands = \App\Models\Brand::where('brand_name','like','%'.$this->search.'%')
                ->latest('id')
                ->cursorPaginate(10, ['*'], 'cursor', Cursor::fromEncoded($this->nextCursor));
            return $brands;
        }else{
            $brands = \App\Models\Brand::latest('id')
                ->cursorPaginate(10, ['*'], 'cursor', Cursor::fromEncoded($this->nextCursor));
            return $brands;
        }
    }

    public function reloadBrands()
    {
        $this->brands = new EloquentCollection();
        $this->nextCursor = null;
        $this->hasMorePages = null;
        if ($this->hasMorePages !== null  && ! $this->hasMorePages) {
            return;
        }
        $brands = $this->filterdata();
        $this->brands->push(...$brands->items());
        if ($this->hasMorePages = $brands->hasMorePages()) {
            $this->nextCursor = $brands->nextCursor()->encode();
        }
        $this->currentCursor = $brands->cursor();
    }

    public function toggle($id)
    {
        $brand = Brand::find($id);
        if($brand->is_active == 1){
            $brand->is_active = 0;
        }elseif($brand->is_active == 0){
            $brand->is_active = 1;
        }
        $brand->save();
    }

    public function deleteId($id)
    {
        $this->deleteId = $id;
    }

    /* brand delete */
    public function delete(){
        $doesntExist = OrderDetails::where('brand_id', $this->deleteId)->doesntExist();
        if($doesntExist){
            /* if Brand has any children */
            Brand::where('id', $this->deleteId)->delete();
            $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => 'Brand deleted Successfully!']);
        }else{
            /* if Brand has no children */
            $this->dispatchBrowserEvent('alert', ['type' => 'error',  'message' => 'Brand deletion restricted!']);
        }
        $this->emit('closemodal');
        $this->brands = Brand::latest()->get();
    }
}