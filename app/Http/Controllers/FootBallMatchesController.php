<?php

namespace App\Http\Controllers;

use App\Models\FootBallMatch;
use App\Models\FootBallMatchPlayer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class FootBallMatchesController extends Controller
{
    

    public function index(Request $request){


        $filter_date = $request->input("date",null);

        $filter_area_id = $request->input("area_id",null);

        $filter_stadium_id = $request->input("stadium_id",null);

        $lang = $request->input("lang","en");

        Config::set('lang',$lang);


        $footballmatches = FootBallMatch::with("MatchRegulator")->FilterByDate($filter_date)->FilterByStadiumId($filter_stadium_id)->FilterByAreaId($filter_area_id)->paginate();


        return ["code"=>200,"football_matches"=>$footballmatches];


    }



    
    public function show($id,Request $request){


        $lang = $request->input("lang","en");

        Config::set('lang',$lang);


        $footballmatches = FootBallMatch::with(["MatchRegulator","Players"=>function($query){

            return $query->select(["name","photo"])->where("state","Confirmed");
        }])->find($id);
        

        return ["code"=>200,"football_matches"=>$footballmatches];


    }

    public function MyFootBallMatches(){


        return ["code"=>200,"success"=>true, "data"=>["football_matches"=>Auth::user()->FootBallMatches]];

    }

    public function Reserve($id,Request $request){


        $reserved = FootBallMatchPlayer::where("user_id",Auth::id())->where("foot_ball_match_id",$id)->where("state","Confirmed")->first();
        if($reserved==null){

            
            $foot_ball_match_player = FootBallMatch::find($id)->Reserve();


            if($foot_ball_match_player){

                return ["code"=>200,"success"=>true];
            }
            else{

                    
                $message = ["ar"=>"حدث خطأ","en"=>"Error"];

                return ["code"=>200,"success"=>false,"message"=>$message[$request->lang]]; 

            }

        }

        else{

            return ["code"=>200,"success"=>true];

        }


        
        

    }
}
