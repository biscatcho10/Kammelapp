<?php

namespace App\Http\Livewire\Matches;

use App\Models\Currency;
use App\Models\FootBallMatch;
use App\Models\Stadium;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;



class Index extends Component
{

    use WithPagination,WithFileUploads;

    public $search;

    protected $queryString = ['search'];


    public $foot_ball_matches = [];


    public $to_date,$times=["00:00"];
    public $date,$time , $duration_en , $duration_ar, $price, $points,$currency_id,$details_en,$details_ar,$max_number_of_players,$stadium_id=[],$match_regulator_id;
  
    public $add_foot_ball_match_tab = "main", $add_foot_ball_match ,$edit_foot_ball_match, $edited_foot_ball_match_id, $modal_backdrop;

    public $edit_foot_ball_match_tab = "main", $duplicate_foot_ball_match_tab = "main" , $duplicate_foot_ball_match, $duplicated_foot_ball_match_id;

    public $stadiums=[] , $match_regulators=[] , $currencies =[];
    
    public $match_players=[];

    public $listeners = ["OpenDuplicateFootBallMatchModal" => "OpenDuplicateFootBallMatchModal","OpenEditFootBallMatchModal" => "OpenEditFootBallMatchModal","DeleteFootBallMatch"=>"DeleteFootBallMatch", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {
        $this->emit("SelectPickerReFresh");


        $this->foot_ball_matches = FootBallMatch::orderBy("id","DESC")->with("MatchRegulator")->FilterByAuthUser()->FilterBySearchKeyWord($this->search)->paginate()->toArray();

        return view('livewire.matches.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){



        $this->match_regulators = User::FilterByType("Regulator")->get()->toArray();
        $this->stadiums = Stadium::all()->toArray();
        $this->currencies = Currency::all()->toArray();

    }
    
    public function OpenAddFootBallMatchModal()
    {
        $this->add_foot_ball_match = 1;
        $this->modal_backdrop = 1;
        $this->emit("SelectPickerReFresh");
    }

    public function CloseAddFootBallMatchModal()
    {
        $this->add_foot_ball_match = 0;
        $this->modal_backdrop = 0;
        $this->add_foot_ball_match_tab = "main";
    }


    public function OpenEditFootBallMatchModal($id)
    {
        $this->edit_foot_ball_match = 1;
        $this->modal_backdrop = 1;
        $this->edited_foot_ball_match_id = $id;
        $this->edit_foot_ball_match_tab= "main";


        $foot_ball_match = FootBallMatch::find($id);

        $this->date = $foot_ball_match->date;
        $this->time = date("H:i",strtotime($foot_ball_match->time));
        $this->duration_en = $foot_ball_match->duration_en;
        $this->duration_ar = $foot_ball_match->duration_ar;
        $this->price = $foot_ball_match->price;
        $this->points = $foot_ball_match->points;
        $this->currency_id  = $foot_ball_match->currency_id ;
        $this->details_en = $foot_ball_match->details_en;
        $this->details_ar = $foot_ball_match->details_ar;
        $this->max_number_of_players = $foot_ball_match->max_number_of_players;
        $this->stadium_id  = $foot_ball_match->stadium_id ;
        $this->match_regulator_id  = $foot_ball_match->match_regulator_id ;



        $this->match_players = $foot_ball_match->MatchPlayers()->where("state","Confirmed")->pluck("user_id");

        $this->emit("SelectPickerReFresh");
    }


    
    public function OpenDuplicateFootBallMatchModal($id)
    {
        $this->duplicate_foot_ball_match = 1;
        $this->modal_backdrop = 1;
        $this->duplicated_foot_ball_match_id = $id;
        $this->duplicate_foot_ball_match_tab= "main";


        $foot_ball_match = FootBallMatch::find($id);

        $this->date = $foot_ball_match->date;
        $this->time = date("H:i",strtotime($foot_ball_match->time));
        $this->duration_en = $foot_ball_match->duration_en;
        $this->duration_ar = $foot_ball_match->duration_ar;
        $this->price = $foot_ball_match->price;
        $this->points = $foot_ball_match->points;
        $this->currency_id  = $foot_ball_match->currency_id ;
        $this->details_en = $foot_ball_match->details_en;
        $this->details_ar = $foot_ball_match->details_ar;
        $this->max_number_of_players = $foot_ball_match->max_number_of_players;
        $this->stadium_id  = $foot_ball_match->stadium_id ;
        $this->match_regulator_id  = $foot_ball_match->match_regulator_id ;

        $this->emit("SelectPickerReFresh");
    }

    public function CloseDuplicateFootBallMatchModal()
    {
        $this->duplicate_foot_ball_match = 0;
        $this->modal_backdrop = 0;
        $this->ClearDuplicateFootBallMatchModal();

    }


    public function CloseEditFootBallMatchModal()
    {
        $this->edit_foot_ball_match = 0;
        $this->modal_backdrop = 0;
        $this->ClearEditFootBallMatchModal();

    }


    public function ClearEditFootBallMatchModal()
    {

        $this->date = null;
        $this->time = null;
        $this->duration_en = null;
        $this->duration_ar = null;
        $this->price = null;
        $this->points = null;
        $this->currency_id  = null;
        $this->details_en = null;
        $this->details_ar = null;
        $this->max_number_of_players = null;
        $this->stadium_id  = null;
        $this->match_regulator_id  = null;




    }


    public function ClearAddFootBallMatchModal()
    {

        $this->date = null;
        $this->time = null;
        $this->times = ["00:00"];
        $this->to_date = null;
        $this->duration_en = null;
        $this->duration_ar = null;
        $this->price = null;
        $this->points = null;
        $this->currency_id  = null;
        $this->details_en = null;
        $this->details_ar = null;
        $this->max_number_of_players = null;
        $this->stadium_id  = [];
        $this->match_regulator_id  = null;


    }

    public function ClearDuplicateFootBallMatchModal()
    {

        $this->date = null;
        $this->time = null;
        $this->duration_en = null;
        $this->duration_ar = null;
        $this->price = null;
        $this->points = null;
        $this->currency_id  = null;
        $this->details_en = null;
        $this->details_ar = null;
        $this->max_number_of_players = null;
        $this->stadium_id  = null;
        $this->match_regulator_id  = null;




    }


    

    public function AddFootBallMatchValidationRules()
    {

        
        $rules = [
            'date' => 'required|date',
            'to_date'=>'required|date',
            'times' => 'required',
            'duration_en' => 'required',
            'duration_ar' => 'required',
            'price' => 'required',
            'points' => 'required',
            'currency_id'=>'required',
            'details_en'=>'required',
            'details_ar'=>'required',
            'max_number_of_players'=>'required',
            'stadium_id'=>'required',
            'match_regulator_id'=>'required',
        ];

        $this->validate($rules);
    }


    public function ValidationEditFootBallMatchRules()
    {


        
        

        $rules = [
            'date' => 'required|date',
            'time' => 'required',
            'duration_en' => 'required',
            'duration_ar' => 'required',
            'price' => 'required',
            'points' => 'required',
            'currency_id'=>'required',
            'details_en'=>'required',
            'details_ar'=>'required',
            'max_number_of_players'=>'required',
            'stadium_id'=>'required',
            'match_regulator_id'=>'required',
        ];
        $this->validate($rules);
    }



    public function AddFootBallMatch()
    {

   

        $this->emit("SelectPickerReFresh");

        $this->AddFootBallMatchValidationRules();


        
        if (in_array("all", $this->stadium_id)) {
            $this->stadium_id = array_slice($this->stadium_id, 1);
        }


        $arr = [];
        $arr["duration_en"] = $this->duration_en;
        $arr["duration_ar"] = $this->duration_ar;
        $arr["price"] = $this->price;
        $arr["points"] = $this->points;
        $arr["currency_id"] = $this->currency_id;
        $arr["details_en"] = $this->details_en;
        $arr["details_ar"] = $this->details_ar;
        $arr["max_number_of_players"] = $this->max_number_of_players;
        $arr["match_regulator_id"] = $this->match_regulator_id;

        $startDate = Carbon::createFromFormat('Y-m-d', $this->date);

        $endDate = Carbon::createFromFormat('Y-m-d', $this->to_date);

  
        $dateRange = CarbonPeriod::create($startDate, $endDate)->toArray();

   
        foreach($this->stadium_id as $stad_id){


            $arr["stadium_id"] = $stad_id;

            foreach($dateRange as $date){

                $arr["date"] = $date;

                foreach($this->times as $time){
                    
                    $arr["time"] = $time;

                    $foot_ball_match = FootBallMatch::CreateFootBallMatch($arr);

        


                }
            }

        }

       
        
        $this->emit('SuccessToast', 'FootBallMatch Created');
        $this->emit('TableUpdated');
        


        $this->CloseAddFootBallMatchModal();
        $this->ClearAddFootBallMatchModal();
        

        $this->CloseDuplicateFootBallMatchModal();
        $this->ClearAddFootBallMatchModal();
        
        
    }
    



    public function SaveEditedFootBallMatch()
    {


        $this->emit("SelectPickerReFresh");

        $this->ValidationEditFootBallMatchRules();

        $service = FootBallMatch::find($this->edited_foot_ball_match_id);

        $arr = [];

        
        $arr = [];
        $arr["date"] = $this->date;
        $arr["time"] = $this->time;
        $arr["duration_en"] = $this->duration_en;
        $arr["duration_ar"] = $this->duration_ar;
        $arr["price"] = $this->price;
        $arr["points"] = $this->points;
        $arr["currency_id"] = $this->currency_id;
        $arr["details_en"] = $this->details_en;
        $arr["details_ar"] = $this->details_ar;
        $arr["max_number_of_players"] = $this->max_number_of_players;
        $arr["stadium_id"] = $this->stadium_id;
        $arr["match_regulator_id"] = $this->match_regulator_id;


        $service =  $service->UpdateFootBallMatch($arr);

        if($service){
                       
            $this->emit('SuccessToast', 'FootBallMatch Updated');
            $this->emit('TableUpdated');  

        }


        $this->CloseEditFootBallMatchModal();
        $this->ClearEditFootBallMatchModal();
 
    }


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeleteFootBallMatch($id){

        
        $foot_ball_match=FootBallMatch::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }

    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }

    
    
    public function IncreaseNoOfTimes(){

        
        $this->times[] = "00:00";

    }


    public function DeleteTime($i){


        unset($this->times[$i]);

        $this->times = array_values($this->times);
    }
    
}
