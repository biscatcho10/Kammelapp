<?php

namespace App\Http\Livewire\Regulators;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination,WithFileUploads;

    public $search;

    protected $queryString = ['search'];


    public $regulators = [];


    public $name,$phone ,$active=1,$password,$photo,$old_photo;
    
    public $matches = [];
    
    public $add_regulator_tab = "main", $add_regulator;

    public $edit_regulator, $edited_regulator_id, $modal_backdrop;

    public $edit_regulator_tab = "main";

    public $categories , $category_id;
    
    public $listeners = ["OpenEditRegulatorModal" => "OpenEditRegulatorModal","DeleteRegulator"=>"DeleteRegulator", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {


        $this->regulators = User::FilterByType("Regulator")->FilterBySearchKeyWord($this->search)->paginate()->toArray();

        return view('livewire.regulators.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

    }
    


    
        
    public function OpenAddRegulatorModal()
    {
        $this->add_regulator = 1;
        $this->modal_backdrop = 1;
        $this->emit("SelectPickerReFresh");
    }

    public function CloseAddRegulatorModal()
    {
        $this->add_regulator = 0;
        $this->modal_backdrop = 0;
        $this->add_regulator_tab = "main";
    }


    public function ClearAddRegulatorModal()
    {

        $this->name = null;
        $this->phone = null;
        $this->active = 1;
        $this->photo = null;
        $this->password = null;



    }


    public function OpenEditRegulatorModal($id)
    {
        $this->edit_regulator = 1;
        $this->modal_backdrop = 1;
        $this->edited_regulator_id = $id;
        $this->edit_regulator_tab= "main";


        $regulator = User::find($id);


        $this->name = $regulator->name;
        $this->phone = $regulator->phone;
        $this->active = $regulator->active;
        $this->old_photo = $regulator->photo;





        $this->emit("SelectPickerReFresh");
    }



    
    public function CloseEditRegulatorModal()
    {
        $this->edit_regulator = 0;
        $this->modal_backdrop = 0;
        $this->ClearEditRegulatorModal();

    }

    public function ClearEditRegulatorModal()
    {

        $this->name = null;
        $this->phone = null;
        $this->active = 1;
        $this->photo = null;
        $this->password = null;



    }



    

    public function AddRegulatorValidationRules()
    {


        
        
        $rules = [
    
            'name' => 'required',
            'phone' => 'required|unique:users',
            'active' => 'required',
            'password' => 'required'


        ];


        $this->validate($rules);
    }

    



    public function ValidationEditRegulatorRules()
    {


        
        
        $rules = [

            'name' => 'required',
            'phone' => ['required',Rule::unique("users")->ignore($this->edited_regulator_id)],
            'active' => 'required',
        ];


        $this->validate($rules);
    }



    


    
    public function AddRegulator()
    {


        $this->emit("SelectPickerReFresh");

        $this->AddRegulatorValidationRules();



        $arr = [];

        
        $arr["name"] = $this->name;
        $arr["phone"] = $this->phone;
        $arr["photo"] = $this->photo;
        $arr["active"] = $this->active;
        
        $arr["type"] = "Regulator";
        if($this->password!=null && $this->password!=""){
            $arr["password"] = Hash::make($this->password);
        }

        $regulator  = User::CreateRegulator($arr);

        if($regulator){
                       
            $this->emit('SuccessToast', 'Regulator Created');
            $this->emit('TableUpdated');  

        }


        $this->CloseAddRegulatorModal();
        $this->ClearAddRegulatorModal();
 
    }


    public function SaveEditedRegulator()
    {

        $this->emit("SelectPickerReFresh");

        $this->ValidationEditRegulatorRules();


        $regulator = User::find($this->edited_regulator_id);

        $arr = [];

        
        $arr["name"] = $this->name;
        $arr["phone"] = $this->phone;
        $arr["photo"] = $this->photo;
        $arr["active"] = $this->active;
        if($this->password!=null && $this->password!=""){

            $arr["password"] = Hash::make($this->password);
        }

        $regulator = $regulator->UpdateRegulator($arr);

        if($regulator){
                       
            $this->emit('SuccessToast', 'Regulator Updated');
            $this->emit('TableUpdated');  

        }


        $this->CloseEditRegulatorModal();
        $this->ClearEditRegulatorModal();
 
    }


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeleteRegulator($id){

        
        $regulator=User::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }



    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }
    
}
