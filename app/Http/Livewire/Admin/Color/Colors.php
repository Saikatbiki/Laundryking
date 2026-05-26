<?php
namespace App\Http\Livewire\Admin\Color;
use Livewire\Component;
use App\Models\Color;
use App\Models\Translation;
use App\Models\OrderDetails;
use Auth;
use File;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Colors extends Component
{
    use WithFileUploads;
    public $color_name,$color_code,$colors,$type,$photo,$showphoto,$search,$lang;
    public $deleteId = '';
    public $editMode = false;

    /* validation rules */
    protected $rules = [
        'color_name' => 'required',
        'type' => 'required',
    ];

    /* called before render */
    public function mount(){

        $this->colors = Color::latest()->get();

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
        return view('livewire.admin.color.color');
    }

     /* reset input fields */
    public function resetInputFields(){
        $this->type = '';
        $this->color_name = '';
        $this->color_code = '';
        $this->photo = '';
    }

    /* store expense category details */
    public function store()
    {
        /* if editmode is false */
        if($this->editMode == false)
        {
            $this->validate();
            $color = new Color();

            if($this->photo != ''){
                $filename = time().$this->photo->getClientOriginalName();
                $this->photo->storeAs('uploads/color', $filename, 'public');
            }

            $color->type = $this->type;
            $color->color_name = $this->color_name;
            $color->color_code = $this->color_code;
            $color->image = $filename ?? null;
            $color->save();

            $this->colors = Color::latest()->get();

            $this->resetInputFields();
            $this->emit('closemodal');
            $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => 'Color has been created!']);
        }
    }

     /* process when update the element */
    public function updated($name,$value)
    {
        /* if the updated element is search */
        if($name == 'search' && $value != ''){
            $this->colors = Color::where(function($query) use ($value) {
                $query->where('color_name', 'like', '%' . $value . '%');
            })->latest()->get();
        } else {
            $this->colors = Color::latest()->get();
        }
    }

    /* set the content to edit */
    public function edit($id)
    {
        $this->editMode = true;
        $this->color = Color::where('id',$id)->first();
        $this->type = $this->color->type;
        $this->color_name = $this->color->color_name;
        $this->color_code = $this->color->color_code;
        $this->showphoto = $this->color->image;
    }

    /* update brand*/
    public function update()
    {
        //$this->validate();
        if($this->editMode == true)
        {
            $this->color->type = $this->type; 
            $this->color->color_name = $this->color_name;
            $this->color->color_code = $this->color_code;

            if($this->photo != ''){
                $filename = time().$this->photo->getClientOriginalName();
                $this->photo->storeAs('uploads/color', $filename, 'public');
                $this->color->image = $filename;
            }

            $this->color->save();

            $this->colors = Color::latest()->get();

            $this->resetInputFields();
            $this->editMode = false;
            $this->emit('closemodal');
            $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => 'Color has been updated!']);
        }
    }

    public function deleteId($id)
    {
        $this->deleteId = $id;
    }

    /* brand delete */
    public function delete(){
        $doesntExist = OrderDetails::where('color_id', $this->deleteId)->doesntExist();
        if($doesntExist){
            /* if color has any children */
            Color::where('id', $this->deleteId)->delete();
            $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => 'Color deleted Successfully!']);
        }else{
            /* if Color has no children */
            $this->dispatchBrowserEvent('alert', ['type' => 'error',  'message' => 'Color deletion restricted!']);
        }
        $this->emit('closemodal');
        $this->colors = Color::latest()->get();
    }




}