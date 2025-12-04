<?php

namespace App\Http\Livewire\Reports;

use App\Models\Areas;
use App\Models\City;
use App\Models\Coupon;
use App\Models\FootBallMatch;
use App\Models\FootBallMatchPlayer;
use App\Models\Stadium;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class PlayerMatchesIndex extends Component
{


    use WithPagination;


    public  $modal_backdrop;

    
    public $search;

    protected $queryString = ['search'];

    public $players = [];

    public $cities , $areas ,$stadiums ,$from_date ,$to_date;


    public $city_id=[] , $area_id=[] ,$stadium_id=[];

    public $listeners = ["GetPlayerMatches"=>"GetPlayerMatches"];

    public function render()
    {


        $this->emit("SelectPickerReFresh");

        $this->areas = Areas::FilterByCityId($this->city_id)->get()->toArray();

        $this->stadiums = Stadium::FilterByCityId($this->city_id)->FilterByAreaId($this->area_id)->get()->toArray();
        
        $this->players = User::FilterByType("Player")->paginate()->toArray();


        $matches_ids = FootBallMatch::
        FilterByCityId($this->city_id)
        ->FilterByAreaId($this->area_id)
        ->FilterByStadiumId($this->stadium_id)
        ->FilterByFromDate($this->from_date)
        ->FilterByToDate($this->to_date)->pluck("id")->toArray();

        foreach($this->players["data"] as $key=>$player){


            $player["no_of_matches"] = FootBallMatchPlayer::whereIn("foot_ball_match_id",$matches_ids)->where("user_id",$player["id"])->count(); 

            $player["confirmed_matches"] = FootBallMatchPlayer::whereIn("foot_ball_match_id",$matches_ids)->where("user_id",$player["id"])->where("state","Confirmed")->count(); 

            $player["canceled_matches"] = FootBallMatchPlayer::whereIn("foot_ball_match_id",$matches_ids)->where("user_id",$player["id"])->where("state","Canceled")->count(); 

            $player["paid_matches"] = FootBallMatchPlayer::whereIn("foot_ball_match_id",$matches_ids)->where("user_id",$player["id"])->where("payment_state","Paid")->count(); 

            $player["pending_matches"] = FootBallMatchPlayer::whereIn("foot_ball_match_id",$matches_ids)->where("user_id",$player["id"])->where("payment_state","Pending")->count(); 

            $this->players["data"][$key] = $player;
        }

    
        return view('livewire.reports.player-matches-index-'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

        $this->cities = City::all()->toArray();
    }



    public function updatedPage(){


        $this->emit('TableUpdated');  


    }

    public function GetPlayerMatches($id){


        $matches = FootBallMatchPlayer::where("user_id",$id)->get();

        $arr = [];


        foreach($matches as $m){

            $m["stadium_name"] = $m->Match->Stadium->name;
            $m["date"] = $m->Match->date;
            $m["time"] = $m->Match->time;
            $m["match_regulator_name"] = $m->Match->MatchRegulator->name;
            if($m["coupon_id"]!=null){

                $m["coupon"] = Coupon::find($m["coupon_id"])->code;
            }
            else{

                $m["coupon"] = "";
            }

            $arr[] = $m;

        }


        $this->emit("PlayerMatchesEmitted",$arr);
    }


    
    public function Filter()
    {
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }
}
