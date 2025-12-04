<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FootBallMatchPlayer extends Model
{
    use HasFactory;


    public static $payment_methods  = ["Cash"=>"نقدي","NetWork"=>"شبكة","Bank Transfer"=>"تحويل بنكي"];
    public static $payment_states  = ["Pending"=>"في انتظار السداد","Paid"=>"تم السداد"];

    protected $appends = ["player_rank","coupon_code"];




    
    protected function couponDiscount(): Attribute
    {

        return Attribute::make(
            get: function($value){


            }
        );
    }
    protected function couponCode(): Attribute
    {

        return Attribute::make(
            get: function(){

                if($this->Coupon){

                    return $this->Coupon->code;
                }
                else{

                    return "";
                }

            }
        );
    }
    
    protected function paymentState(): Attribute
    {

        return Attribute::make(
            get: function($value){

                $arr = self::$payment_states;
                if($value !=null){

                        
                    if(Config("lang")=="en"){

                        return $value;
                    }
                    else{

                        return $arr[$value];
                    }
                }
                else{

                    return "";
                }
            }
        );
    }

    
    
    protected function paymentMethod(): Attribute
    {

        return Attribute::make(
            get: function($value){

                $arr = self::$payment_methods;
                if($value !=null){

                        
                    if(Config("lang")=="en"){

                        return $value;
                    }
                    else{

                        return $arr[$value];
                    }
                }
                else{

                    return "";
                }
            }
        );
    }
    protected function playerRank(): Attribute
    {

        return Attribute::make(
            get: function(){

            $q = DB::table("foot_ball_match_players")
            ->where("user_id",$this->user_id)
            ->where("best_player",1)
            ->selectRaw("* ,SUM(`best_player`) as score")
            ->groupBy("user_id")->orderBy("score","DESC")->first();

            if($q!=null){

                return $q->score;

            }
            else{

                return 0;
            }
                

            }
        );
    }


    public function Player(){

        return $this->belongsTo(User::class,"user_id");
    }

    
    public function Coupon(){

        return $this->belongsTo(Coupon::class,"coupon_id");
    }

    
    public function Match(){

        return $this->belongsTo(FootBallMatch::class,"foot_ball_match_id");
    }

    public function scopeFilterBySearchKeyWord($query,$key){


        if($key!=null){

            return $query->where("reservation_number","like","%".$key."%")
            ->orWhereHas("Player",function($q) use($key){

                $q->where("name","like","%".$key."%")
                ->orWhere("phone","like","%".$key."%");
            })->orWhereHas("Match",function($q) use($key){

                $q->where("date","like","%".$key."%")
                ->orWhereHas("Stadium",function($q) use($key){

                    $q->where("name_en","like","%".$key."%")
                    ->orWhere("name_ar","like","%".$key."%");


                });
            });
        }


    }

    public function scopeFilterByRegulatorId($query,$regulator_id){
      
        if($regulator_id!=null){

            $query->whereHas("Match",function($q) use($regulator_id){
                
                return $q->FilterByRegulatorId($regulator_id);
            });

        }


    }


    

    
    public function scopeFilterByAuthUser($query){
      

            $query->whereHas("Match",function($q){
                
                return $q->FilterByAuthUser();
            });

    


    }

    
    
    public function scopeFilterByState($query,$state){
      

        $query->where("state",$state);


    }
}
