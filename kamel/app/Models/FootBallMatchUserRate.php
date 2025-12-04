<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class FootBallMatchUserRate extends Model
{
    use HasFactory;


    public static function CreateFootBallMatchUserRate($foot_ball_match_id,$rate){


        try {

          /*  if( ! FootBallMatchRate::where("foot_ball_match_id",$foot_ball_match_id)->where("id",$rate["foot_ball_match_rate_id"])->exists()){

                throw new Exception('Render error.');

            }*/
            $foot_ball_match_user_rate = FootBallMatchUserRate::where("user_id",Auth::id())->where("foot_ball_match_id",$foot_ball_match_id)->where("foot_ball_match_rate_id",$rate["foot_ball_match_rate_id"])->first();

            if($foot_ball_match_user_rate==null){
                
                $foot_ball_match_user_rate = new FootBallMatchUserRate();

            }
            $foot_ball_match_user_rate->user_id  = Auth::id();
            $foot_ball_match_user_rate->foot_ball_match_id  = $foot_ball_match_id;
            $foot_ball_match_user_rate->foot_ball_match_rate_id = $rate["foot_ball_match_rate_id"];
            $foot_ball_match_user_rate->rate = (int) $rate["rate"];
            $foot_ball_match_user_rate->save();
            return $foot_ball_match_user_rate;
     
        } catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }
    }
}
