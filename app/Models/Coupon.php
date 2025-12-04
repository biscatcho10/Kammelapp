<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Coupon extends Model
{
    use HasFactory;



    
    public function Match(){

        return $this->belongsTo(FootBallMatch::class,"foot_ball_match_id");
    }



    
    public static function CreateCoupon($arr){

        try{

            $coupon = new Coupon();
            $coupon->code = $arr["code"];
            $coupon->type = $arr["type"];
            $coupon->valid_till = $arr["valid_till"];
            $coupon->usage_number = $arr["usage_number"];
            $coupon->available_usage_number = $arr["available_usage_number"];
            $coupon->discount_type = $arr["discount_type"];
            $coupon->discount_value = $arr["discount_value"];
            $coupon->foot_ball_match_id = $arr["foot_ball_match_id"];
            $coupon->save();
            return $coupon;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }

    
    public  function UpdateCoupon($arr){

        try{

            $coupon = $this;   
            $coupon->code = $arr["code"];
            $coupon->valid_till = $arr["valid_till"];
            $coupon->usage_number = $arr["usage_number"];
            $coupon->discount_type = $arr["discount_type"];
            $coupon->discount_value = $arr["discount_value"];
            $coupon->save();
            return $coupon;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }


    
    public function scopeFilterBySearchKeyWord($query,$key){


        if($key!=null){

            return $query->where("code","like","%".$key."%")
            ->orWhere("type","like","%".$key."%")
            ->orWhere("valid_till","like","%".$key."%");
        }



    }

        
    public static function CreateUserCoupon(){

        try{

            $coupon = new Coupon();
            $coupon->code = "U".Str::random(4);
            $coupon->type = "count";
            $coupon->valid_till = null;
            $coupon->usage_number = 0;
            $coupon->available_usage_number = 1;
            $coupon->discount_type = "percentage";
            $coupon->discount_value = 100;
            $coupon->foot_ball_match_id = null;
            $coupon->user_id = Auth::id();
            $coupon->save();
            return $coupon;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    
    }
}
