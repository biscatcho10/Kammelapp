<?php

namespace App\Http\Livewire\Users;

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


    public $users = [];


    public $name,$phone ,$active=1,$password;
    
    
    public $add_user_tab = "main", $add_user;

    public $edit_user, $edited_user_id, $modal_backdrop;

    public $edit_user_tab = "main";

    public $categories , $category_id;
    
    public $listeners = ["OpenEditUserModal" => "OpenEditUserModal","DeleteUser"=>"DeleteUser", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {



        $this->users = User::FilterByType("Admin")->FilterBySearchKeyWord($this->search)->paginate()->toArray();

        return view('livewire.users.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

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



    }



    

    public function AddUserValidationRules()
    {


        
        
        $rules = [
    
            'name' => 'required',
            'phone' => 'required|unique:users',
            'active' => 'required',
            'password' => 'required',


        ];


        $this->validate($rules);
    }

    



    public function ValidationEditUserRules()
    {


        
        
        $rules = [

            'name' => 'required',
            'phone' => ['required',Rule::unique("users")->ignore($this->edited_user_id)],
            'active' => 'required',
            'password' => 'required',

        ];


        $this->validate($rules);
    }



    


    
    public function AddUser()
    {


        $this->emit("SelectPickerReFresh");

        $this->AddUserValidationRules();



        $arr = [];

        
        $arr["name"] = $this->name;
        $arr["phone"] = $this->phone;
        $arr["active"] = $this->active;
        $arr["type"] = "Admin";
        if($this->password!=null && $this->password!=""){
            $arr["password"] = Hash::make($this->password);
        }

        $user  = User::CreateAdmin($arr);

        if($user){
                       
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

        $user = $user->UpdateAdmin($arr);

        if($user){
                       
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
    
}
