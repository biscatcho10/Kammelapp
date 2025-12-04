<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

use Illuminate\Support\Str;


class FootBallMatch extends Model
{
    use HasFactory;


    protected $appends = ["can_be_reserved","readable_date","attended_players_number","currency","reserved","rated","duration","details","stadium_name","stadium_photo","stadium_location","reservation_number","reservation_qr_code","price_after_coupon"];

    public function Stadium(){

        return $this->belongsTo(Stadium::class);
    }


    public function Currencyy(){

        return $this->belongsTo(Currency::class,"currency_id");
    }


    public function MatchRates(){

        return $this->hasMany(FootBallMatchRate::class,"foot_ball_match_id");
    }
    

    
    public function MatchUserRates(){

        return $this->hasMany(FootBallMatchUserRate::class,"foot_ball_match_id");
    }

    public function MatchRegulator(){

        return $this->belongsTo(User::class,"match_regulator_id");
    }

    public function Players(){

        return $this->belongsToMany(User::class,"foot_ball_match_players","foot_ball_match_id","user_id");
    }


    public function MatchPlayers(){

        return $this->hasMany(FootBallMatchPlayer::class,"foot_ball_match_id");
    }


    protected function CanBeReserved(): Attribute
    {

        return Attribute::make(
            get: function(){

                if($this->date < Carbon::now()->toDateString()){

                    return false;

                }
                else if($this->date > Carbon::now()->toDateString()){
                   
                    return true;
                }
                else{

                    if(strtotime($this->time) < strtotime(Carbon::now()->toTimeString()) ){

                        return false;
                    }
                    else{
                        return true;
                    }
                }
            }
        );
    }


    protected function duration(): Attribute
    {

        return Attribute::make(
            get: function(){

                $key = "duration_".Config("lang");
                return $this->$key;
            }
        );
    }


    protected function details(): Attribute
    {

        return Attribute::make(
            get: function(){

                $key = "details_".Config("lang");
                return $this->$key;
            }
        );
    }

    
    protected function priceAfterCoupon(): Attribute
    {

        return Attribute::make(
            get: function(){

               $reservation = FootBallMatchPlayer::where("foot_ball_match_id",$this->id)->where("user_id",Auth::id())->first();

               $price = $this->price ;
 
               
               if($reservation && $reservation->coupon_id){

                $coupon = Coupon::find($reservation->coupon_id);
                 
                if($coupon->discount_type=="value"){

                    $price = $this->price - $coupon->discount_value;
                }
                else{

                    $discount_value =  ceil($this->price  * $coupon->discount_value/100);

                    $price  = $this->price - $discount_value;

                    

                }

                
               }
               

                return $price;

            }
        );
    }
    


    protected function reserved(): Attribute
    {

        return Attribute::make(
            get: function(){

                $user = Auth::guard('api')->user();

                if($user && $this->MatchPlayers()->where("state","Confirmed")->where("user_id",$user->id)->exists()){


                    return true;
                }
                else{

                    return false;
                }
            }
        );
    }
    
    
    
    protected function reservationNumber(): Attribute
    {

        return Attribute::make(
            get: function(){
                

                $user = Auth::guard('api')->user();

                if($user && $this->MatchPlayers()->where("user_id",$user->id)->exists()){

                    return  $this->MatchPlayers()->where("user_id",$user->id)->first()->reservation_number;
                }
                else{

                    return 0;
                }
            }
        );
    }
    
    
    
    protected function reservationQrCode(): Attribute
    {
        

        return Attribute::make(
            get: function(){

                $user = Auth::guard('api')->user();

                if($user && $this->MatchPlayers()->where("user_id",$user->id)->exists()){

                    return  asset($this->MatchPlayers()->where("user_id",$user->id)->first()->barcode_image);
                }
                else{

                    return "";
                }
            }
        );
    }

    protected function attendedPlayersNumber(): Attribute
    {

        return Attribute::make(
            get: function(){

                return $this->Players()->where("state","Confirmed")->count();
            }
        );
    }


    
    protected function rated(): Attribute
    {

        return Attribute::make(
            get: function(){

                $user_id = null;
                
                if(Auth::guard('api')->user()){
                    $user_id = Auth::guard('api')->user()->id;
                }
                return  FootBallMatchUserRate::where("user_id",$user_id)->where("foot_ball_match_id",$this->id)->exists();
            }
        );
    }


    
    protected function currency(): Attribute
    {

        return Attribute::make(
            get: function(){

                $v = "name_".Config::get("lang");
                return $this->Currencyy()->first()->$v;
            }
        );
    }
    
    
    protected function readableDate(): Attribute
    {

        return Attribute::make(
            get: function(){

                Carbon::setLocale(Config::get("lang"));

                return Carbon::parse($this->date)->translatedFormat('l j F Y');
            }
        );
    }

    protected function time(): Attribute
    {

        return Attribute::make(
            get: function($v){

                
                Carbon::setLocale(Config::get("lang"));


                return Carbon::parse($v)->translatedFormat('g:i A');
            }
        );
    }

    protected function stadiumName(): Attribute
    {

        return Attribute::make(
            get: function(){

                return $this->Stadium()->first()->name;
            }
        );
    }

    
    protected function stadiumPhoto(): Attribute
    {

        return Attribute::make(
            get: function(){

                return $this->Stadium()->first()->photo;
            }
        );
    }

    protected function stadiumLocation(): Attribute
    {

        return Attribute::make(
            get: function(){

                return $this->Stadium()->first()->location;
            }
        );
    }
    

    public function scopeFilterByDate($query,$date){

        if(sizeof($date)>0){

            $query->whereIn("date",$date);
        }

    }

    

    public function scopeFilterBySingleDate($query,$date){


        if($date!="all"){

          $query->where("date",$date);
        
        }

    }
    

    public function scopeFilterBySingleTime($query,$time){


        if($time!="all"){

            $query->where("time",$time);

        }
        

    }
    

    
    public function scopeFilterByFromDate($query,$date){

        if($date!=null){

          $query->whereDate("date",">=",$date);

        }
        
    }

    
    public function scopeFilterByToDate($query,$date){

        if($date!=null){

           $query->whereDate("date","<=",$date);

        }
    }
    
    public function scopeFilterByAreaId($query,$area_id){

        if(sizeof($area_id)>0){

            $query->whereHas("Stadium",function($q) use($area_id){

                $q->whereIn("area_id",$area_id);
            });
        }

    }


    
    public function scopeFilterByCityId($query,$city_id){

        
        if(sizeof($city_id)>0){

            
            $query->whereHas("Stadium",function($q) use($city_id){

                $areas_ids = Areas::whereIn("city_id",$city_id)->pluck("id")->toArray();
                $q->whereIn("area_id",$areas_ids);
                
            });
        }

    }

    public function scopeFilterByStadiumId($query,$stadium_id){

        if(sizeof($stadium_id)){

            $query->whereIn("stadium_id",$stadium_id);
        }

    }


    
    public function scopeFilterByRegulatorId($query,$regulator_id){
      
        if($regulator_id!=null){

            $query->where("match_regulator_id",$regulator_id);

        }


    }


    
    public function scopeFilterByAuthUser($query){
      
        if(Auth::user()->type=="Manager"){

            
            $query->WhereHas("Stadium",function($q){

                $areas_ids = Auth::user()->Areas->pluck("id")->toArray();

                return $q->whereIn("area_id",$areas_ids);
            });

        }
        else{

            return $query;
        }


    }
    public function Reserve($coupon_id=null){


        try {
            
            $foot_ball_match_player = new FootBallMatchPlayer();
            $foot_ball_match_player->foot_ball_match_id  = $this->id;
            $foot_ball_match_player->points = $this->points;
            $foot_ball_match_player->remain_points_to_convert_to_coupon = $this->points;
            $foot_ball_match_player->reservation_number = strtotime("now");
            $foot_ball_match_player->user_id = Auth::id();
            $file_name = "barcodes/".strtotime("now").".svg";
            QrCode::generate($foot_ball_match_player->reservation_number, $file_name);
            $foot_ball_match_player->barcode_image = $file_name;
            $coupon = Coupon::find($coupon_id);
            if($coupon!=null){
                $foot_ball_match_player->coupon_id = $coupon_id;
                $coupon->available_usage_number = $coupon->available_usage_number-1;
                $coupon->usage_number = $coupon->usage_number+1;
                $coupon->save();

                if($this->CalculatePriceAfterCoupon($coupon_id)==0){
                
                    $foot_ball_match_player->payment_state  = "Paid";
                }
            }
            if($this->attended_players_number == $this->max_number_of_players){

                $foot_ball_match_player->state = "Pending";
            }
            $foot_ball_match_player->save();
            return $foot_ball_match_player;
     
        } catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

       
    }



    public static function CreateFootBallMatch($arr){

        try{

            $foot_ball_match = new FootBallMatch();
            $foot_ball_match->date = $arr["date"];
            $foot_ball_match->time = date("g:i a", strtotime($arr["time"]));
            $foot_ball_match->duration_en = $arr["duration_en"];
            $foot_ball_match->duration_ar = $arr["duration_ar"];
            $foot_ball_match->price = $arr["price"];
            $foot_ball_match->points = $arr["points"];
            $foot_ball_match->currency_id = $arr["currency_id"];
            $foot_ball_match->details_en = $arr["details_en"];
            $foot_ball_match->details_ar = $arr["details_ar"];
            $foot_ball_match->max_number_of_players = $arr["max_number_of_players"];
            $foot_ball_match->stadium_id = $arr["stadium_id"];
            $foot_ball_match->match_regulator_id = $arr["match_regulator_id"];
            $foot_ball_match->save();
            return $foot_ball_match;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }


    
    public function UpdateFootBallMatch($arr){

        try{

            $foot_ball_match = $this;
            $foot_ball_match->date = $arr["date"];
            $foot_ball_match->time = date("g:i a", strtotime($arr["time"]));
            $foot_ball_match->duration_en = $arr["duration_en"];
            $foot_ball_match->duration_ar = $arr["duration_ar"];
            $foot_ball_match->price = $arr["price"];
            $foot_ball_match->points = $arr["points"];
            $foot_ball_match->currency_id = $arr["currency_id"];
            $foot_ball_match->details_en = $arr["details_en"];
            $foot_ball_match->details_ar = $arr["details_ar"];
            $foot_ball_match->max_number_of_players = $arr["max_number_of_players"];
            $foot_ball_match->stadium_id = $arr["stadium_id"];
            $foot_ball_match->match_regulator_id = $arr["match_regulator_id"];
            $foot_ball_match->save();
            return $foot_ball_match;


        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }




    
    public function scopeFilterBySearchKeyWord($query,$key){


        if($key!=null){

            return $query->where("date","like","%".$key."%")
            ->orWhere("time","like","%".$key."%")
            ->orWhere("duration_en","like","%".$key."%")
            ->orWhere("duration_ar","like","%".$key."%")
            ->orWhere("price","like","%".$key."%")
            ->orWhere("points","like","%".$key."%")
            ->orWhere("details_ar","like","%".$key."%")
            ->orWhere("details_en","like","%".$key."%")
            ->orWhereHas("Stadium",function($q)use($key){

                $q->where("name_en","like","%".$key."%")
                ->orWhere("name_ar","like","%".$key."%");

            })->orWhereHas("MatchRegulator",function($q)use($key){

                $q->where("name","like","%".$key."%");
            });
        }


    }

    public function CalculatePriceAfterCoupon($coupon_id){

        $coupon = Coupon::find($coupon_id);

        $price = $this->price;
         
        if($coupon && $coupon->discount_type=="value"){

            $price = $this->price - $coupon->discount_value;
        }
        else if($coupon && $coupon->discount_type=="percentage"){


            $discount_value =  ceil($this->price  * $coupon->discount_value/100);

            $price  = $this->price - $discount_value;


        }

        return $price;

    }
}
