<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\FootBallMatch;
use App\Models\Notification;
use App\Models\FootBallMatchPlayer;
use App\Models\FootBallMatchRate;
use App\Models\FootBallMatchUserRate;
use App\Models\MobileInfo;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Events\NotificationCreate;

class FootBallMatchesController extends Controller
{
    

    public function index(Request $request){

        $lang = $request->header("lang","en");



        $filter_date = $request->input("date",[]);

        $filter_area_id = $request->input("area_id",[]);

        $filter_stadium_id = $request->input("stadium_id",[]);

        $filter_city_id = $request->input("city_id",[]);


        
        $today = Carbon::today()->toDateString();
        

        $footballmatches = FootBallMatch::whereDate("date",">=",$today)
        ->orderBy("date","ASC")->FilterByCityId($filter_city_id)
        ->FilterByAreaId($filter_area_id)
        ->FilterByDate($filter_date)
        ->FilterByStadiumId($filter_stadium_id)
        ->paginate()->toArray();
        
        foreach($footballmatches["data"] as $key=>$val){
            
                    $remaining = array_diff_key($val, array_flip(["duration_ar","details_ar","duration_en","details_en"]));
 
                       
        $a = ["en"=>["id"=>1,"name"=>"Kamel App","photo"=>asset('kamel-logo.png')],
        "ar"=>["id"=>1,"name"=>"تطبيق كمل","photo"=>asset('kamel-logo.png')]
        ];
    
            $remaining["match_regulator"] = $a[$lang];

            $footballmatches["data"][$key] = $remaining;

    
        }

        
        return ["code"=>200,"football_matches"=>$footballmatches];


    }



    
    public function show($id,Request $request){


        $lang = $request->header("lang","en");

        Config::set('lang',$lang);


        $footballmatches = FootBallMatch::with(["Players"=>function($query){

            return $query->select(["name","photo"])->where("state","Confirmed");
        }])->find($id)->makeHidden(["duration_ar","details_ar","duration_en","details_en"]);
        
        $a = ["en"=>["id"=>1,"name"=>"Kamel App","photo"=>asset('kamel-logo.png')],
    "ar"=>["id"=>1,"name"=>"تطبيق كمل","photo"=>asset('kamel-logo.png')]
    ];

        $footballmatches->match_regulator = $a[$lang];

        
        $best_player_matches = DB::table("foot_ball_match_players")
        ->where("foot_ball_match_id",$id)
        ->where("best_player",1)
        ->selectRaw("* ,SUM(`best_player`) as score")
        ->groupBy("user_id")->orderBy("score","DESC")->get();
    
        $best_players = [];
        foreach($best_player_matches as $best_player_match){

            $user = User::find($best_player_match->user_id);
            $user->score = (int) $best_player_match->score;
            $best_players[] = $user;
        }

        return ["code"=>200,"football_matches"=>$footballmatches,"best_players"=>$best_players];


    }


    public function MyPoints(){

        $points_to_redeem = MobileInfo::first()->points_to_redeem;
        return ["code"=>200,"success"=>true, "data"=>["points"=>Auth::user()->Points(),"points_to_redeem"=>$points_to_redeem]];
    }

    public function MyFootBallMatches(){

        $lang = Config::get("lang","en");

    
        $today = Carbon::today()->toDateString();
        

        
        $matches = Auth::user()->FootBallMatches()->whereDate("date",">=",$today)->wherePivot("state","Confirmed")->get()->makeHidden(["duration_ar","details_ar","duration_en","details_en"]);

        foreach($matches as $footballmatche ){

            $a = ["en"=>["id"=>1,"name"=>"Kamel App","photo"=>asset('kamel-logo.png')],
            "ar"=>["id"=>1,"name"=>"تطبيق كمل","photo"=>asset('kamel-logo.png')]
            ];
        
                $footballmatche->match_regulator = $a[$lang];
        
        }
        return ["code"=>200,"success"=>true, "data"=>["football_matches"=>$matches]];

    }

    public function Reserve($id,Request $request){

        $lang = Config::get("lang","en");


        $reserved = FootBallMatchPlayer::where("user_id",Auth::id())->whereIn('state',["Confirmed","Pending"])->where("foot_ball_match_id",$id)->first();
      

        if($reserved==null){

            $coupon = Coupon::find($request->coupon_id);

            if($request->coupon_id && ($coupon == null || ($coupon && $coupon->available_usage_number <= 0) || ($coupon && $coupon->user_id!=null && $coupon->user_id!=Auth::id() )) ){

                
                $message = ["ar"=>"هذا الكود غير صالح","en"=>"Invalid Coupon Code"];

                return ["code"=>200,"success"=>false,"message"=>$message[$lang]]; 

            }

            $foot_ball_match_player = FootBallMatch::find($id)->Reserve($request->coupon_id);


            if($foot_ball_match_player){

                return ["code"=>200,"success"=>true];
            }
            else{

                    
                $message = ["ar"=>"حدث خطأ","en"=>"Error"];

                return ["code"=>200,"success"=>false,"message"=>$message[$lang]]; 

            }

        }

        else{

            return ["code"=>200,"success"=>true];

        }


        
        

    }



    public function FootBallMatchRates($id,Request $request){


        $foot_ball_match = FootBallMatch::find($id);
        
        $match_rates = FootBallMatchRate::all()->makeHidden(["name_ar","name_en","description_ar","description_en","foot_ball_match_id"]);

        return ["code"=>200,"success"=>true,"data"=>["rates"=>$match_rates,"match"=>$foot_ball_match]];

    }


    public function Rate($id,Request $request){

        
        
        $rates = $request->input("rates",[]);


        $arr=[];
        foreach($rates as $key=>$value){

            $foot_ball_match = FootBallMatchUserRate::CreateFootBallMatchUserRate($id,["foot_ball_match_rate_id"=>$key,"rate"=>$value]);
            
            $arr[] = $foot_ball_match;

        }

        return ["code"=>200,"success"=>true,"data"=>["rates"=>$arr]];


        
    }


    public function MatchUserRates($id,Request $request){


        $match_rates  = FootBallMatchRate::where("foot_ball_match_id",null)->get()->makeHidden(["name_ar","name_en","description_ar","description_en","foot_ball_match_id"]);



        foreach($match_rates as $rate){

            $user_rate = FootBallMatchUserRate::where("user_id",Auth::id())->where("foot_ball_match_id",$id)->where("foot_ball_match_rate_id",$rate->id)->first();
            if($user_rate){
                $rate->user_rate =  $user_rate->rate;
            }
            else{
                $rate->user_rate =  0;

            }

        }


        return ["code"=>200,"success"=>true,"data"=>["rates"=>$match_rates]];


    }


    public function CancelReservation($id){

        try {
            
            
            $reservation =  FootBallMatchPlayer::where("foot_ball_match_id",$id)->where("user_id",Auth::id())->update(["state"=>"Canceled"]);
            



            
            $pending = FootBallMatchPlayer::where("foot_ball_match_id",$id)->where("state","Pending")->first();
            $pending->state = "Confirmed";
            $pending->save();
            
            $user = User::find($pending->user_id);

            $arr[] = ["title"=>"تم تأكيد المباراة","body"=>"لقد انتقلت من قائمة الانتظار الي لاعبين المباراة","type"=>"APP","device_token"=>$user->fcm_token];
            
            NotificationCreate::dispatch($arr);


            return ["code"=>200,"success"=>true,"data"=>["reservation"=>$reservation]];
            
        } catch (\Throwable $th) {

            return ["code"=>200,"success"=>false];

        }

    
    }

    public function GetBestPlayers(){


        $best_player_matches = DB::table("foot_ball_match_players")
        ->where("best_player",1)
        ->selectRaw("* ,SUM(`best_player`) as score")
        ->groupBy("user_id")->orderBy("score","DESC")->get()->take(MobileInfo::first()->max_no_of_best_play);
    
        $best_players = [];
        foreach($best_player_matches as $best_player_match){

            $user = User::find($best_player_match->user_id);
            $user->score = (int) $best_player_match->score;
            $best_players[] = $user;
        }
    
        return ["code"=>200,"success"=>true,"data"=>["best_players"=>$best_players]];
    }


    public function CheckCoupon(Request $request){


        $lang = Config::get("lang","en");

        
        $match_id = $request->match_id;
        
        $coupon_code = $request->coupon_code;
    
        $coupon = Coupon::where("code",$coupon_code)

        
        ->where(function($q) use($match_id){

            return $q->where("foot_ball_match_id",$match_id)->orWhereNull("foot_ball_match_id");
        })->first();


        
        $foot_ball_match = FootBallMatch::find($match_id);


        $discount_type = 0;
        $discount_value = 0;
        $price_before_discount = 0;
        $price_after_discount = 0;


        if($coupon && 
        (($coupon->type!="count" && ($coupon->valid_till===null || $coupon->valid_till >= Carbon::now()->toDateString()))
        ||
        ($coupon->type=="count" && ($coupon->available_usage_number===null || $coupon->available_usage_number > 0))
        ) &&  $foot_ball_match &&   ( $coupon->user_id==null || $coupon->user_id==Auth::id() )        ){


            $discount_type = $coupon->discount_type;
            $discount_value = $coupon->discount_value;
            $price_before_discount = (int) $foot_ball_match->price;
            $price_after_discount = null;
   

            if($coupon->discount_type=="value"){

                $price_after_discount = $foot_ball_match->price - $coupon->discount_value;
            }
            else{

                 $discount_value = ceil($foot_ball_match->price  * $coupon->discount_value/100);

                 $price_after_discount  = $foot_ball_match->price - $discount_value;

            }

             
            return ["code"=>200,"success"=>true,"data"=>["discount_type"=>$discount_type,"discount_value"=>$coupon->discount_value,"price_before_discount"=>$price_before_discount,"price_after_discount"=>$price_after_discount,"coupon_id"=>$coupon->id]];


        }

        $message = ["ar"=>"هذا الكود غير صالح","en"=>"Invalid Coupon Code"];

        return ["code"=>200,"success"=>false,"message"=>$message[$lang]]; 



 
    }


    public function PendingRateMatches(){


        $matches_id  = FootBallMatchPlayer::where("user_id",Auth::id())->where("state","Confirmed")->where("payment_state","Paid")->pluck("foot_ball_match_id")->toArray();


        foreach($matches_id as $key=>$m){

    
            if(FootBallMatchUserRate::where("foot_ball_match_id",$m)->where("user_id",Auth::id())->first()!=null){

                unset($matches_id[$key]);

            }
        }


        return ["code"=>200,"success"=>true,"data"=>["matches_ids"=>array_values($matches_id)]];



    }
    

    public function ConvertPointsToCoupon(){
     
        $coupon = null;
        $required_to_coupon = MobileInfo::first()->points_to_redeem;
        $sum = 0;
        $matches =  FootBallMatchPlayer::where("user_id",Auth::id())
        ->where("state","Confirmed")
        ->where("payment_state","Paid")
        ->where("remain_points_to_convert_to_coupon",">",0)->get();

        $remain_points_to_convert_to_coupon = $matches->sum("remain_points_to_convert_to_coupon");

        if($remain_points_to_convert_to_coupon >= $required_to_coupon){

            foreach($matches as $match){

    
                if(($sum+$match->remain_points_to_convert_to_coupon) < $required_to_coupon){

                    $sum += $match->remain_points_to_convert_to_coupon;
                    FootBallMatchPlayer::where("id",$match->id)->update(["remain_points_to_convert_to_coupon"=>0]);

                }
                elseif(($sum+$match->remain_points_to_convert_to_coupon) == $required_to_coupon){

                    $sum += $match->remain_points_to_convert_to_coupon;

                    FootBallMatchPlayer::where("id",$match->id)->update(["remain_points_to_convert_to_coupon"=>0]);

                }

                elseif(($sum+$match->remain_points_to_convert_to_coupon) > $required_to_coupon){

                    $difference = $required_to_coupon - $sum;

                    $sum += $difference;

                    FootBallMatchPlayer::where("id",$match->id)->update(["remain_points_to_convert_to_coupon"=>($match->remain_points_to_convert_to_coupon - $difference)]);

                }

                    
    
            
            }


            $coupon = Coupon::CreateUserCoupon();


        }
        



       return  ["code"=>200,"success"=>true,"data"=>["coupon"=>$coupon]];
    }


    public function UserCoupons(){


        return ["code"=>200,"success"=>true,"data"=>["coupons"=>Coupon::where("user_id",Auth::id())->get()]];
    }
}
