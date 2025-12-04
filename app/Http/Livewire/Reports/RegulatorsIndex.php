<?php

namespace App\Http\Livewire\Reports;

use App\Models\FootBallMatch;
use App\Models\FootBallMatchPlayer;
use App\Models\MatchInfo;
use App\Models\Stadium;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class RegulatorsIndex extends Component
{

    use WithPagination;

    public $search;

    protected $queryString = ['search'];


    public $foot_ball_matches = [];


    public $match_regulator_id;
  
    public $modal_backdrop;


    public $stadiums=[] , $match_regulators=[] , $currencies =[];
    
    public $match_players=[];

    public $listeners = ["SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {
        
        $this->emit("SelectPickerReFresh");


        $this->foot_ball_matches = FootBallMatch::with("MatchRegulator")->FilterByRegulatorId($this->match_regulator_id)->FilterBySearchKeyWord($this->search)->paginate()->toArray();


        foreach($this->foot_ball_matches["data"] as $key=>$match){


            $match_info = MatchInfo::where("foot_ball_match_id",$match["id"])->first();

            if($match_info){

                $match["winner_team"] = $match_info->winner_team;
                $match["looser_team"] = $match_info->loser_team;
                $match["winner_score"] = $match_info->winner_score;
                $match["looser_score"] = $match_info->loser_score;

            }
            else{

                $match["winner_team"] = "";
                $match["looser_team"] = "";
                $match["winner_score"] = "";
                $match["looser_score"] = "";

            }


            $match["reserved_players"] = FootBallMatchPlayer::where("foot_ball_match_id",$match["id"])->where("state","Confirmed")->count() . "/" . $match["max_number_of_players"] ;
            $match["collected_payments"] = FootBallMatchPlayer::where("foot_ball_match_id",$match["id"])->where("state","Confirmed")->where("payment_state","paid")->count();

            $this->foot_ball_matches["data"][$key] = $match;
            

        }
        return view('livewire.reports.regulators-index-'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){


        $this->match_regulators = User::FilterByType("Regulator")->get()->toArray();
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