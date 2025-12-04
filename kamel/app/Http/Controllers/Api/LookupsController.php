<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Areas;
use App\Models\Banner;
use App\Models\City;
use App\Models\ContactUs;
use App\Models\ContactUsTopic;
use App\Models\MobileInfo;
use App\Models\Stadium;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;


class LookupsController extends Controller
{
    //


    public function AreasIndex(Request $request){


        $lang = $request->header("lang","en");

        Config::set('lang',$lang);

        $city_id = $request->input("city_id",[]);

        $areas = Areas::FilterByCityId($city_id)->paginate()->toArray();


        foreach($areas["data"] as $key=>$val){
        
                $remaining = array_diff_key($val, array_flip(["name_en","name_ar"]));
                 $areas["data"][$key] = $remaining;
 
        }

        return ["code"=>200,"success"=>true,"data"=>["areas"=>$areas]];



    }


    public function CitiesIndex(Request $request){


        $lang = $request->header("lang","en");

        Config::set('lang',$lang);



        $cities = City::paginate()->toArray();


        foreach($cities["data"] as $key=>$val){
        
                $remaining = array_diff_key($val, array_flip(["name_en","name_ar"]));
                 $cities["data"][$key] = $remaining;
 
        }

        return ["code"=>200,"success"=>true,"data"=>["cities"=>$cities]];



    }


    

    public function StadiumsIndex(Request $request){



        $stadiums = Stadium::paginate()->toArray();



        foreach($stadiums["data"] as $key=>$val){
        
                $remaining = array_diff_key($val, array_flip(["name_en","name_ar"]));
                 $stadiums["data"][$key] = $remaining;
 
        }


        return ["code"=>200,"success"=>true,"data"=>["stadiums"=>$stadiums]];



    }


    public function ContactUsTopics(){


        return ["code"=>200,"success"=>true,"data"=>["topics"=>ContactUsTopic::all()->makeHidden(["title_en","title_ar"])]];

    }



    public function StoreContactUs(Request $request){

        $contact_us = new ContactUs();
        $contact_us->contact_us_topic_id  = $request->contact_us_topic_id;
        $contact_us->user_id  = Auth::id();
        $contact_us->message  = $request->message;
        $contact_us->save();
        return ["code"=>200,"success"=>true];

    }


    
    public function BannersIndex(){


        return ["code"=>200,"success"=>true,"data"=>["banners"=>Banner::all()]];

    }


    
    public function ContactUsData(){


        $mobile_info = MobileInfo::first()->makeHidden(["about_us_points_en","about_us_points_ar"]);

        $contact_us = [];
        $contact_us["contact_us_details_ar"] = $mobile_info->contact_us_details_ar;
        $contact_us["contact_us_details_en"] = $mobile_info->contact_us_details_en;

        $about_us["about_us_details_ar"] = $mobile_info->about_us_details_ar;
        $about_us["about_us_details_en"] = $mobile_info->about_us_details_en;

        return ["code"=>200,"success"=>true,"data"=>["contact_us"=>$contact_us,"about_us"=>$about_us]];

    }


    public function AppLink(){


        return ["code"=>200,"success"=>true,"data"=>["web"=>asset(''),"ios"=>"https://apps.apple.com/sa/app/kammel/id6739165958","android"=>asset('')]];
    }


}
