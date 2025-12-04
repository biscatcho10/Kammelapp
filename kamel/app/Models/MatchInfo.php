<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MatchInfo extends Model
{
    use HasFactory;


    
    public static  function UpdateFootBallMatchInfo($arr){

        try{

            foreach($arr as $k=>$v){

                if($v===""){
                    $arr[$k] = null;
                }
            }

            $info = MatchInfo::where("foot_ball_match_id",$arr["foot_ball_match_id"])->first();

            if($info){

        
                $info->winner_team = $arr["winner_team"];
                $info->winner_score = $arr["winner_score"];
                $info->loser_team = $arr["loser_team"];
                $info->loser_score = $arr["loser_score"];
                $info->save();
                $best_player_id = $arr["best_player_id"];

                FootBallMatchPlayer::where("foot_ball_match_id",$arr["foot_ball_match_id"])->update(["best_player"=>null]);

                FootBallMatchPlayer::where("foot_ball_match_id",$arr["foot_ball_match_id"])->where("user_id",$best_player_id)->update(["best_player"=>1]);


            }
            else{
            

                $info = new MatchInfo();
                $info->winner_team = $arr["winner_team"];
                $info->winner_score = $arr["winner_score"];
                $info->loser_team = $arr["loser_team"];
                $info->loser_score = $arr["loser_score"];
                $info->foot_ball_match_id = $arr["foot_ball_match_id"];
                $info->user_id = Auth::id();
                $info->save();
                $best_player_id = $arr["best_player_id"];

                FootBallMatchPlayer::where("foot_ball_match_id",$arr["foot_ball_match_id"])->update(["best_player"=>null]);

                FootBallMatchPlayer::where("foot_ball_match_id",$arr["foot_ball_match_id"])->where("user_id",$best_player_id)->update(["best_player"=>1]);
                

            }

            return $info;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }
}
