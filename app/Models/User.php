<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone',
        'active',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
       // 'otp'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    protected $appends = ["active_text"];


    
    protected function photo(): Attribute
    {
        

        return Attribute::make(
            get: function($v){


                if($v==null){

                    return  asset("user_photos/captain.jpeg");

                }
                else{
                    return  asset($v);
                }
                
            }
        );
    }


    
    protected function name(): Attribute
    {

        return Attribute::make(
            get: function($v){

            try{
                

                $arr = ["en"=>"Player","ar"=>"لاعب"];

                if($v!=null){
                    return $v;
                }
                else{


                    return $arr[Config("lang")];
                }
                

                
            } catch (\Throwable $th) {

                 return 0;
            }

            }
        );
    }

    protected function activeText(): Attribute
    {

        return Attribute::make(
            get: function(){

            try{
                $active = $this->active;

                $arr = ["en"=>[0=>"Disabled",1=>"Active"],"ar"=>[0=>"معطل","1"=>"نشط"]];

                $v = $arr[Config("lang")][$active];
                
                return $v;

                
            } catch (\Throwable $th) {

                 return 0;
            }

            }
        );
    }
    

    public function Points(){

        try {
            
            $points = FootBallMatchPlayer::where("user_id",Auth::id())->where("payment_state","Paid")->where("state","Confirmed")->sum("remain_points_to_convert_to_coupon");
            if($points!=null){
                return (int) $points;
            }
            else{
                return 0;
            }
        } catch (\Throwable $th) {

            return 0;
        }
    }

    
    public static function CreateUser($arr){

        try {

            $user = new User();
            $user->phone = $arr["phone"];
            $user->otp = $arr["otp"];
            $user->type = $arr["type"];
            $user->code = $arr["code"];
            $user->active = 1;
            $user->save();
            return $user;
        } catch (\Throwable $th) {
            //throw $th;
            file_put_contents("user_error.txt",$th->getMessage());

            return null;
        }
        
    }
    public function UpdateProfile($arr){

        try {

            $user = $this;
            if(array_key_exists("name",$arr) && $arr["name"]!=null){

                $user->name = $arr["name"];

            }
            if(array_key_exists("photo",$arr) && $arr["photo"]!=null){
    
                $file = $arr["photo"];
                $file_name = Str::random() . "." . $file->getClientOriginalExtension();
                $file->storeAs('user_photos', $file_name, 'public');
                $user->photo = "user_photos/".$file_name;
            }
            $user->save();
            return $user;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
        }
        
    }


    
    public static function CreateRegulator($arr){

        try {

            $user = new User();
            $user->name = $arr["name"];
            $user->phone = $arr["phone"];
            if(array_key_exists("photo",$arr) && $arr["photo"]!=null){
    
                $file = $arr["photo"];
                $file_name = Str::random() . "." . $file->getClientOriginalExtension();
                $file->storeAs('user_photos', $file_name, 'public');
                $user->photo = "user_photos/".$file_name;
            }

            if(array_key_exists("password",$arr) && $arr["password"]!=null){

                $user->password = $arr["password"];

            }
            $user->type = $arr["type"];
            $user->active = $arr["active"];
            $user->save();
            return $user;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
        }
        
    }

    
    public  function UpdateRegulator($arr){

        try {

            $user = $this;
            $user->name = $arr["name"];
            $user->phone = $arr["phone"];
            if(array_key_exists("photo",$arr) && $arr["photo"]!=null){
    
                $file = $arr["photo"];
                $file_name = Str::random() . "." . $file->getClientOriginalExtension();
                $file->storeAs('user_photos', $file_name, 'public');
                $user->photo = "user_photos/".$file_name;
            }

            
            if(array_key_exists("password",$arr) && $arr["password"]!=null){

                $user->password = $arr["password"];

            }
            $user->active = $arr["active"];
            $user->save();

            return $user;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
        }
        
    }



    
    public static function CreateAdmin($arr){

        try {

            $user = new User();
            $user->name = $arr["name"];
            $user->phone = $arr["phone"];
            $user->type = $arr["type"];
            $user->active = $arr["active"];

            if(array_key_exists("password",$arr) && $arr["password"]!=null){

                $user->password = $arr["password"];

            }
            $user->save();
            return $user;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
        }
        
    }

    
    public  function UpdateAdmin($arr){

        try {

            $user = $this;
            $user->name = $arr["name"];
            $user->phone = $arr["phone"];
            $user->active = $arr["active"];
            if(array_key_exists("password",$arr) && $arr["password"]!=null){
                $user->password = $arr["password"];
            }
            $user->save();
            return $user;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
        }
        
    }


    
    public static function CreateManager($arr){

        try {

            $user = new User();
            $user->name = $arr["name"];
            $user->phone = $arr["phone"];
            $user->type = $arr["type"];
            $user->active = $arr["active"];
            
            if(array_key_exists("password",$arr) && $arr["password"]!=null){

                $user->password = $arr["password"];

            }
            $user->save();
            return $user;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
        }
        
    }

    
    public  function UpdateManager($arr){

        try {

            $user = $this;
            $user->name = $arr["name"];
            $user->phone = $arr["phone"];
            $user->active = $arr["active"];
            
            if(array_key_exists("password",$arr) && $arr["password"]!=null){

                $user->password = $arr["password"];

            }
            $user->save();
            return $user;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
        }
        
    }


    public function Areas(){

        return $this->belongsToMany(Areas::class,"manager_areas","manager_id","area_id",);
    }

    public function FootBallMatches(){

        return $this->belongsToMany(FootBallMatch::class,"foot_ball_match_players","user_id","foot_ball_match_id",);
    }


    
    public function scopeFilterByActive($query,$active){

        if($active!==null){

            return $query->where("active",$active);
        }
    }

    public function scopeFilterByType($query,$type){

        if($type!=null){

            return $query->where("type",$type);
        }
    }

    
    public function scopeFilterBySearchKeyWord($query,$key){


        if($key!=null){

            return $query->where("name","like","%".$key."%")
            ->orWhere("phone","like","%".$key."%");
        }


    }

}
