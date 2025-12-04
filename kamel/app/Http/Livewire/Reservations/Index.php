<?php

namespace App\Http\Livewire\Reservations;


use App\Models\Areas;
use App\Models\FootBallMatch;
use App\Models\FootBallMatchPlayer;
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


    public $reservations = [];

    public $name_en,$name_ar,$location,$area_id ,$active=1;
    
    public $areas = [];
    
    public $add_reservation_tab = "main", $add_reservation;

    public $edit_reservation, $edited_reservation_id, $modal_backdrop;

    public $edit_reservation_tab = "main";

    public $categories , $category_id;
    
    public $listeners = ["OpenEditReservationModal" => "OpenEditReservationModal","DeleteReservation"=>"DeleteReservation", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {


        $this->reservations = FootBallMatchPlayer::FilterByAuthUser()->FilterBySearchKeyWord($this->search)->paginate()->toArray();

        foreach($this->reservations["data"] as $key=>$val){

            $arr = [];
            $player = User::find($val["user_id"]);
            $match = FootBallMatch::find($val["foot_ball_match_id"]);

            $val["player_name"] = $player->name;
            $val["player_phone"] = $player->phone;
            $val["match_date"] = $match->date;
            $val["match_time"] = $match->time;
            $val["match_stadium"] = $match->Stadium->name;
            $val["regulator_name"] = $match->MatchRegulator->name;


            $this->reservations["data"][$key] = $val;
        }
        return view('livewire.reservations.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){



    }
    


    
        



    


    


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeleteReservation($id){

        
        $reservation=FootBallMatchPlayer::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }


    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }
    
}
