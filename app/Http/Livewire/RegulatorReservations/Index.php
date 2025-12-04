<?php

namespace App\Http\Livewire\RegulatorReservations;



use App\Models\Areas;
use App\Models\FootBallMatch;
use App\Models\FootBallMatchPlayer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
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

    public $payment_method,$payment_state;
    
    public $areas = [];
    
    public $add_reservation_tab = "main", $add_reservation;

    public $edit_reservation, $edited_reservation_id, $modal_backdrop;

    public $edit_reservation_tab = "main";

    public $categories , $category_id;
    
    public $payment_methods,$payment_states;
    public $listeners = ["OpenEditReservationModal" => "OpenEditReservationModal","DeleteReservation"=>"DeleteReservation", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public $dates=[] , $times=[];

    public $filter_date="all",$filter_time="all";
    public function render()
    {


        $this->reservations = FootBallMatchPlayer::orderBy("foot_ball_match_id","DESC")
        ->whereHas("Match",function($q){

            $time = $this->filter_time;
            if(Config("lang")=="ar" && $time!="all"){
                
    
                $time = str_replace("ص","AM",$time);
                
                $time = str_replace("م","PM",$time);
            }
            $q->FilterBySingleDate($this->filter_date)->FilterBySingleTime($time);
         })
        ->FilterByRegulatorId(Auth::id())->FilterBySearchKeyWord($this->search)->FilterByState("Confirmed")->paginate()->toArray();

        foreach($this->reservations["data"] as $key=>$val){

            $arr = [];
            $player = User::find($val["user_id"]);
            $match = FootBallMatch::find($val["foot_ball_match_id"]);

            $val["player_name"] = $player->name;
            $val["player_phone"] = $player->phone;
            $val["match_date"] = $match->date;
            $val["match_time"] = $match->time;
            $val["match_stadium"] = $match->Stadium->name;
            $val["price"] = $match->CalculatePriceAfterCoupon($val["coupon_id"]);

           
            $this->reservations["data"][$key] = $val;
        }

        $this->emit('TableUpdated');


        return view('livewire.regulator-reservations.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

         $this->payment_methods = FootBallMatchPlayer::$payment_methods;
         $this->payment_states = FootBallMatchPlayer::$payment_states;


         $ids = FootBallMatchPlayer::FilterByRegulatorId(Auth::id())->pluck("foot_ball_match_id")->toArray();

         $matches = FootBallMatch::whereIn("id",$ids)->get();

      //   $matches->FilterBySingleDate($this->filter_date);
         
         $this->dates = $matches->unique("date")->pluck("date")->toArray();
         $this->times = $matches->unique("time")->pluck("time")->toArray();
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


    public function OpenEditReservationModal($id){

        $this->edit_reservation = 1;
        $this->modal_backdrop = 1;
        $this->edited_reservation_id = $id;
        $this->edit_reservation_tab= "main";

        $reservation = FootBallMatchPlayer::find($id);

        $this->payment_method = $reservation->getRawOriginal("payment_method");
        
        $this->payment_state = $reservation->getRawOriginal("payment_state");


    }

    public function SaveEditedReservation(){


        $reservation = FootBallMatchPlayer::find($this->edited_reservation_id);

        $reservation->payment_method = $this->payment_method;
        
        $reservation->payment_state = $this->payment_state;

        $reservation->save();


        $this->CloseEditReservationModal();

        $this->emit('TableUpdated');

    }
    
    
    public function CloseEditReservationModal()
    {

        $this->edit_reservation = null;
        $this->modal_backdrop = null;
        $this->edited_reservation_id = null;

    }


    public function ResetFilter(){

        $this->filter_date = "all";
        $this->filter_time= "all";
        $this->emit('TableUpdated');

    }

}
