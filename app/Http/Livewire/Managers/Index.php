<?php

namespace App\Http\Livewire\Managers;

use App\Models\Areas;
use App\Models\City;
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


    public $users = [];


    public $name,$phone ,$active=1,$password;
    
    
    public $add_user_tab = "main", $add_user;

    public $edit_user, $edited_user_id, $modal_backdrop;

    public $edit_user_tab = "main";

    public $areas , $areas_id;
    
    public $cities , $city_id;

    public $listeners = ["OpenEditUserModal" => "OpenEditUserModal","DeleteUser"=>"DeleteUser", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {


        $this->users = User::FilterByType("Manager")->FilterBySearchKeyWord($this->search)->paginate()->toArray();

        if($this->city_id!=null && $this->city_id!="all"){

            $this->areas = Areas::where("city_id",$this->city_id)->get()->toArray();

        }
        else{

            $this->areas = Areas::all()->toArray();
        }


        $this->emit("SelectPickerReFresh");

        return view('livewire.managers.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

        $this->cities = City::all()->toArray();
    }
    


    
        
    public function OpenAddUserModal()
    {
        $this->add_user = 1;
        $this->modal_backdrop = 1;
        $this->emit("SelectPickerReFresh");
    }

    public function CloseAddUserModal()
    {
        $this->add_user = 0;
        $this->modal_backdrop = 0;
        $this->add_user_tab = "main";
    }


    public function ClearAddUserModal()
    {

        $this->name = null;
        $this->phone = null;
        $this->active = 1;
        $this->password = null;
        $this->areas_id = [];
        $this->city_id = null;



    }


    public function OpenEditUserModal($id)
    {
        $this->edit_user = 1;
        $this->modal_backdrop = 1;
        $this->edited_user_id = $id;
        $this->edit_user_tab= "main";


        $user = User::find($id);


        $this->name = $user->name;
        $this->phone = $user->phone;
        $this->active = $user->active;


        $this->areas_id = $user->Areas->pluck("id")->toArray();



        $this->emit("SelectPickerReFresh");
    }



    
    public function CloseEditUserModal()
    {
        $this->edit_user = 0;
        $this->modal_backdrop = 0;
        $this->ClearEditUserModal();

    }

    public function ClearEditUserModal()
    {

        $this->name = null;
        $this->phone = null;
        $this->active = 1;
        $this->password = null;
        $this->areas_id = [];
        $this->city_id = null;


    }



    

    public function AddUserValidationRules()
    {


        
        
        $rules = [
    
            'name' => 'required',
            'phone' => 'required',
            'active' => 'required',
            'password' => 'required',

        ];

               
        $messages = [
            "name"=>"يرجي ادخال اسم",
            "phone"=>"يرجي ادخال رقم",
            "active"=>"يرجي تحديد حالة",
            "password"=>"يرجي ادخال كلمة السر",
        ];


        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }


    }

    



    public function ValidationEditUserRules()
    {


        
        
        $rules = [

            'name' => 'required',
            'phone' => 'required',
            'active' => 'required',

        ];


        $messages = [
            "name"=>"يرجي ادخال اسم",
            "phone"=>"يرجي ادخال رقم",
            "active"=>"يرجي تحديد حالة",
        ];


        
        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }



    }



    


    
    public function AddUser()
    {


        $this->emit("SelectPickerReFresh");

        $this->AddUserValidationRules();



        $arr = [];

        
        $arr["name"] = $this->name;
        $arr["phone"] = $this->phone;
        $arr["active"] = $this->active;
        $arr["type"] = "Manager";
        if($this->password!=null && $this->password!=""){
            $arr["password"] = Hash::make($this->password);
        }

        $user  = User::CreateManager($arr);


        if($user){
                       
            
            if (in_array("all", $this->areas_id)) {
                $this->areas_id = array_slice($this->areas_id, 1);
            }
            $user->Areas()->sync($this->areas_id);
            $this->emit('SuccessToast', 'User Created');
            $this->emit('TableUpdated');  

        }


        $this->CloseAddUserModal();
        $this->ClearAddUserModal();
 
    }


    public function SaveEditedUser()
    {


        $this->emit("SelectPickerReFresh");

        $this->ValidationEditUserRules();


        $user = User::find($this->edited_user_id);

        $arr = [];

        
        $arr["name"] = $this->name;
        $arr["phone"] = $this->phone;
        $arr["active"] = $this->active;
        if($this->password!=null && $this->password!=""){
            $arr["password"] = Hash::make($this->password);
        }

        $user = $user->UpdateManager($arr);

        if($user){
                       
            
            if (in_array("all", $this->areas_id)) {
                $this->areas_id = Areas::all()->pluck("id")->toArray();
            }
            $user->Areas()->sync($this->areas_id);

            $this->emit('SuccessToast', 'User Updated');
            $this->emit('TableUpdated');  

        }


        $this->CloseEditUserModal();
        $this->ClearEditUserModal();
 
    }


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeleteUser($id){

        
        $user=User::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }


    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }

    
    public function updatedCityId(){

        $this->areas_id = [];
        $this->emit('TableUpdated');

    }
    
}