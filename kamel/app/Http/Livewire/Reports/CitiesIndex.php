<?php

namespace App\Http\Livewire\Reports;

use App\Models\Areas;
use App\Models\City;
use App\Models\FootBallMatch;
use App\Models\FootBallMatchPlayer;
use App\Models\Stadium;
use Livewire\Component;
use Livewire\WithPagination;

class CitiesIndex extends Component
{


    use WithPagination;


    public  $modal_backdrop;

    
    public $search;

    protected $queryString = ['search'];


    public $cities_list ,$from_date ,$to_date;


    public $city_id=[],$cities=[];


    public function render()
    {

        $this->emit('TableUpdated');  


        $this->emit("SelectPickerReFresh");

        if(sizeof($this->city_id)==0){

            $this->cities = City::paginate()->toArray();

        }
        else{

            $this->cities = City::whereIn("id",$this->city_id)->paginate()->toArray();

        }


        foreach($this->cities["data"] as $key=>$city){



            $areas_ids = Areas::FilterByCityId([$city["id"]])->pluck("id")->toArray();

            $matches_ids = FootBallMatch::FilterByFromDate($this->from_date)->FilterByToDate($this->to_date)->FilterByAreaId($areas_ids)->pluck("id")->toArray();

            $stadiums_ids = Stadium::FilterByAreaId($areas_ids)->pluck("id")->toArray();


            $city["no_of_stadiums"] = sizeof($stadiums_ids); 

            $city["no_of_matches"] = sizeof($matches_ids); 

            $city["no_of_areas"] = sizeof($areas_ids); 

            $city["confirmed_matches"] = FootBallMatchPlayer::whereIn("foot_ball_match_id",$matches_ids)->where("state","Confirmed")->count(); 

            $city["canceled_matches"] = FootBallMatchPlayer::whereIn("foot_ball_match_id",$matches_ids)->where("state","Canceled")->count(); 

            $city["paid_matches"] = FootBallMatchPlayer::whereIn("foot_ball_match_id",$matches_ids)->where("payment_state","Paid")->count(); 

            $city["pending_matches"] = FootBallMatchPlayer::whereIn("foot_ball_match_id",$matches_ids)->where("payment_state","Pending")->count(); 

            $this->cities["data"][$key] = $city;
        }

    
        return view('livewire.reports.cities-index-'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

        $this->cities_list = City::all()->toArray();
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