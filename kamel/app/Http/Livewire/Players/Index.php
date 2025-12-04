<?php

namespace App\Http\Livewire\Players;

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


    public $players = [];


    public $name,$phone ,$active,$password,$photo;
    
    public $matches = [];
    
    public $edit_player, $edited_player_id, $modal_backdrop;

    public $edit_player_tab = "main";

    public $categories , $category_id;

    public $state = "all";
    
    public $listeners = ["OpenEditPlayerModal" => "OpenEditPlayerModal","DeletePlayer"=>"DeletePlayer", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {

        $this->emit('TableUpdated');



        if($this->state=="all"){
            $this->state = null;
        }

        $this->players = User::FilterByType("Player")->FilterByActive($this->state)->FilterBySearchKeyWord($this->search)->paginate()->toArray();

        return view('livewire.players.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

    }
    



    public function OpenEditPlayerModal($id)
    {
        $this->edit_player = 1;
        $this->modal_backdrop = 1;
        $this->edited_player_id = $id;
        $this->edit_player_tab= "main";


        $player = User::find($id);


        $this->name = $player->name;
        $this->phone = $player->phone;
        $this->active = $player->active;
        $this->photo = $player->photo;





        $this->emit("SelectPickerReFresh");
    }

    public function CloseEditPlayerModal()
    {
        $this->edit_player = 0;
        $this->modal_backdrop = 0;
        $this->ClearEditPlayerModal();

    }

    public function ClearEditPlayerModal()
    {

        $this->name = null;
        $this->phone = null;
        $this->active = null;
        $this->photo = null;



    }



    



    public function ValidationEditPlayerRules()
    {


        
        
        $rules = [
    
            'name' => 'required',
            'phone' => 'required',
        ];


        $this->validate($rules);
    }



    



    public function SaveEditedPlayer()
    {


        $this->emit("SelectPickerReFresh");

        $this->ValidationEditPlayerRules();


        $player = User::find($this->edited_player_id);

        $arr = [];

        
        $arr["name"] = $this->name;
        $arr["phone"] = $this->phone;
        $arr["active"] = $this->active;
        if($this->password!=null && $this->password!=""){
            $arr["password"] = Hash::make($this->password);
        }

        
        if($arr["active"]==0){

            foreach($player->tokens as $token) {
                $token->revoke();   
            }
        }
        
        $player->update($arr);

        if($player){
                       
            $this->emit('SuccessToast', 'Player Updated');
            $this->emit('TableUpdated');  

        }


        $this->CloseEditPlayerModal();
        $this->ClearEditPlayerModal();
 
    }


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeletePlayer($id){

        
        $player=User::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }

    

    public function updatedPage(){

        $this->emit('TableUpdated');

    }
}