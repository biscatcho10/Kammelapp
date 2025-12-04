<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;


class AuthController extends Controller
{
    //


    public function SetOtp(Request $request){


        $new_user = 0;
        $lang = $request->header("lang","en");

        Config::set('lang',$lang);
        

        file_put_contents("request.txt",json_encode($request->all()));


        $arr["code"] = $request->code;

        $arr["phone"] = $request->phone;

        if($arr["phone"][0]=="0"){

            $arr["phone"] = substr($arr["phone"], 1);

        }

        $arr["otp"] = mt_rand(100000,999999);
        if($request->phone=="580343248"){
            $arr["otp"] = 123456;
        }

        $arr["type"] = "Player";
        $user = User::where("phone",$arr["phone"])->first();

        if($user==null){

          $user = User::CreateUser($arr);
          
          $new_user = 1;


        }
        else{

            $user->otp = $arr["otp"];
            $user->save();
            
            $new_user = 0;

        }
        

        if($user){
          
/*
        $response = Http::get('http://www.jawalbsms.ws/api.php/sendsms?user=Kammel%20App&pass=Kamel@2024Password&to='.$user->phone.'&message=sad&sender=Kammel%20App');

*/

        $response = Http::get('http://www.jawalbsms.ws/api.php/sendsms',["user"=>"Kammel App" ,"pass"=>"Kamel@2024Password","to"=>$arr["code"].$arr["phone"],"message"=>"OTP : ".$arr["otp"],"sender"=>"Kammel App","unicode"=>"u"]);
        
        if($new_user==1 && ! str_contains($response->body(),"Success")){
            $user->delete();
            $message = ["ar"=>"حدث خطأ","en"=>"Error"];

            return ["code"=>200,"success"=>false,"message"=>$message[$lang]];
        }
        
file_put_contents("vvv2.txt",json_encode($response->body()));

            return ["code"=>200,"success"=>true,"data"=>["otp"=>$arr["otp"]]];
            


        }
        


        $message = ["ar"=>"حدث خطأ","en"=>"Error"];

        return ["code"=>200,"success"=>false,"message"=>$message[$lang]];



    }


    public function Login(Request $request){

        $lang = $request->header("lang","en");

        Config::set('lang',$lang);


        $arr = $request->all();

        
        if($arr["phone"][0]=="0"){

            $arr["phone"] = substr($arr["phone"], 1);

        }

        $user = User::where("phone",$arr["phone"])->where("otp",$arr["otp"])->where("active",1)->first();

        
        if($user){
         
            $token = $user->createToken('personal access client')->accessToken;

            
            if($request->filled("fcm_token")){

                $user->fcm_token = $request->fcm_token;
                $user->save();
            }
            $user->refresh();
            
            return["code"=>200,"success"=>true,"data"=>["access_token"=>$token,"user"=>$user]];
        }
        else{


            $message = ["ar"=>"حدث خطأ","en"=>"Error"];

            return ["code"=>400,"success"=>false,"message"=>$message[$lang]];
        }
    }


    public function UpdateProfile(Request $request){


        $lang = $request->header("lang","en");

        Config::set('lang',$lang);


        $arr["name"] = $request->name;
        $arr["photo"] = $request->file("photo");

        $user = Auth::user();

        
        if($user->UpdateProfile($arr)){

            return ["code"=>200,"success"=>true,"data"=>["user"=>$user]];

        }
        else{

            $message = ["ar"=>"حدث خطأ","en"=>"Error"];

            return ["code"=>200,"success"=>false,"message"=>$message[$lang]]; 
        }




    }


    public function Logout(){


        Auth::user()->token()->revoke();

        return ["code"=>200,"success"=>true];
    }

}
