<?php

namespace App\Http\Livewire\Reports;

use App\Models\FootBallMatch;
use App\Models\FootBallMatchPlayer;
use App\Models\Stadium;
use Livewire\Component;
use Livewire\WithPagination;

class StadiumsIndex extends Component

{

    use WithPagination;

    public $search;

    protected $queryString = ['search'];


    public $foot_ball_matches = [];


    public $match_stadium_id;
  
    public $modal_backdrop;


    public $stadiums=[] , $currencies =[];
    
    public $match_players=[];

    public $listeners = ["SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {
        
        $this->emit("SelectPickerReFresh");




        $arr=[];

        if($this->match_stadium_id != ""){

            $arr[] = $this->match_stadium_id;
        }


        $this->foot_ball_matches = FootBallMatch::with("MatchRegulator")->FilterByStadiumId($arr)->FilterBySearchKeyWord($this->search)->paginate()->toArray();


        foreach($this->foot_ball_matches["data"] as $key=>$match){



            $match["reserved_players"] = FootBallMatchPlayer::where("foot_ball_match_id",$match["id"])->where("state","Confirmed")->count() . "/" . $match["max_number_of_players"] ;
            $match["collected_payments"] = FootBallMatchPlayer::where("foot_ball_match_id",$match["id"])->where("state","Confirmed")->where("payment_state","paid")->count();

            $this->foot_ball_matches["data"][$key] = $match;
            

        }
        return view('livewire.reports.stadiums-index-'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){


        $this->stadiums = Stadium::all()->toArray();

    }
    

    

    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }

    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }


    
    public function Filter()
    {
        
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }

    
}

