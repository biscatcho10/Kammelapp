<?php

namespace App\Http\Livewire\Stadiums;

use App\Models\Areas;
use App\Models\Stadium;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination,WithFileUploads;

    public $search;

    protected $queryString = ['search'];


    public $stadiums = [];

    public $name_en,$name_ar,$location,$area_id ,$active=1,$photo,$old_photo;
    
    public $areas = [];
    
    public $add_stadium_tab = "main", $add_stadium;

    public $edit_stadium, $edited_stadium_id, $modal_backdrop;

    public $edit_stadium_tab = "main";

    public $categories , $category_id;
    
    public $listeners = ["OpenEditStadiumModal" => "OpenEditStadiumModal","DeleteStadium"=>"DeleteStadium", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {


        $this->stadiums = Stadium::FilterBySearchKeyWord($this->search)->paginate()->toArray();

        return view('livewire.stadiums.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

        $this->areas = Areas::all()->toArray();


    }
    


    
        
    public function OpenAddStadiumModal()
    {
        $this->add_stadium = 1;
        $this->modal_backdrop = 1;
        $this->emit("SelectPickerReFresh");
    }

    public function CloseAddStadiumModal()
    {
        $this->add_stadium = 0;
        $this->modal_backdrop = 0;
        $this->add_stadium_tab = "main";
    }


    public function ClearAddStadiumModal()
    {

        $this->name_en = null;
        $this->name_ar = null;
        $this->location = null;
        $this->active = 1;
        $this->area_id = null;
        $this->photo = null;
        $this->old_photo = null;


    }


    public function OpenEditStadiumModal($id)
    {
        $this->edit_stadium = 1;
        $this->modal_backdrop = 1;
        $this->edited_stadium_id = $id;
        $this->edit_stadium_tab= "main";


        $stadium = Stadium::find($id);



        $this->name_en = $stadium->name_en;
        $this->name_ar = $stadium->name_ar;
        $this->location = $stadium->location;
        $this->area_id = $stadium->area_id;
        $this->active = $stadium->active;
        $this->old_photo = $stadium->photo;





        $this->emit("SelectPickerReFresh");
    }



    
    public function CloseEditStadiumModal()
    {
        $this->edit_stadium = 0;
        $this->modal_backdrop = 0;
        $this->ClearEditStadiumModal();

    }

    public function ClearEditStadiumModal()
    {

        $this->name_en = null;
        $this->name_ar = null;
        $this->location = null;
        $this->active = 1;
        $this->area_id = null;
        $this->photo = null;
        $this->old_photo = null;



    }



    

    public function AddStadiumValidationRules()
    {


        
        
        $rules = [
            'name_en' => 'required',
            'name_ar' => 'required',
            'location' => 'required',
            'active' => 'required',
            'area_id'=>'required',
            'photo' => 'required',

        ];


        $this->validate($rules);
    }

    



    public function ValidationEditStadiumRules()
    {


        
        
        $rules = [
        
            'name_en' => 'required',
            'name_ar' => 'required',
            'location' => 'required',
            'active' => 'required',
            'area_id'=>'required',
            'photo' => 'required',

        ];


        $this->validate($rules);
    }



    


    
    public function AddStadium()
    {


        $this->emit("SelectPickerReFresh");

        $this->AddStadiumValidationRules();


        $arr = [];        
        $arr["name_en"] = $this->name_en;
        $arr["name_ar"] = $this->name_ar;
        $arr["location"] = $this->location;
        $arr["active"] = $this->active;
        $arr["area_id"] = $this->area_id;
        $arr["photo"] = $this->photo;


        $stadium  = Stadium::CreateStadium($arr);

        if($stadium){
                       
            $this->emit('SuccessToast', 'Stadium Created');
            $this->emit('TableUpdated');  

        }


        $this->CloseAddStadiumModal();
        $this->ClearAddStadiumModal();
 
    }


    public function SaveEditedStadium()
    {


        $this->emit("SelectPickerReFresh");

        $this->ValidationEditStadiumRules();


        $stadium = Stadium::find($this->edited_stadium_id);

        $arr = [];
        $arr["name_en"] = $this->name_en;
        $arr["name_ar"] = $this->name_ar;
        $arr["location"] = $this->location;
        $arr["active"] = $this->active;
        $arr["area_id"] = $this->area_id;
        $arr["photo"] = $this->photo;

        $stadium = $stadium->UpdateStadium($arr);

        if($stadium){
                       
            $this->emit('SuccessToast', 'Stadium Updated');
            $this->emit('TableUpdated');  

        }


        $this->CloseEditStadiumModal();
        $this->ClearEditStadiumModal();
 
    }


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeleteStadium($id){

        
        $stadium=Stadium::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }

    

    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }
}
