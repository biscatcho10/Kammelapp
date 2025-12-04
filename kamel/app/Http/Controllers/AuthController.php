<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    //


    public function SetOtp(Request $request){



        $arr["phone"] = $request->phone;
        $arr["otp"] = Str::random(4);
        $arr["type"] = "Player";
        $user = User::where("phone",$arr["phone"])->first();

        if($user==null){

          $user = User::CreateUser($arr);
        }
        else{

            $user->otp = $arr["otp"];
            $user->save();
        }

        if($user){
          

            return ["code"=>200,"success"=>false,"data"=>["otp"=>$arr["otp"]]];

        }

        $message = ["ar"=>"حدث خطأ","en"=>"Error"];

        return ["code"=>200,"success"=>false,"message"=>$message[$request->lang]];



    }


    public function Login(Request $request){



        $arr = $request->all();

        $user = User::where("phone",$arr["phone"])->where("otp",$arr["otp"])->first();

        if($user){
         
            $token = $user->createToken('personal access client')->accessToken;

            return["code"=>200,"success"=>true,"data"=>["access_token"=>$token,"user"=>$user]];
        }
        else{


            $message = ["ar"=>"حدث خطأ","en"=>"Error"];

            return ["code"=>200,"success"=>false,"message"=>$message[$request->lang]];
        }
    }


    public function UpdateProfile(Request $request){



        $arr["name"] = $request->name;
        $arr["photo"] = $request->file("photo");

        $user = Auth::user();

        
        if($user->UpdateProfile($arr)){

            return ["code"=>200,"success"=>true,"data"=>["user"=>$user]];

        }
        else{

            $message = ["ar"=>"حدث خطأ","en"=>"Error"];

            return ["code"=>200,"success"=>false,"message"=>$message[$request->lang]]; 
        }




    }


}
