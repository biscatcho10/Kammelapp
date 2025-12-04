<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Banner extends Model
{
    use HasFactory;



    protected $appends = ["active_text"];

    
    protected function photo(): Attribute
    {
        

        return Attribute::make(
            get: function($v){

            
              return  asset($v);

                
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
    
    public function UpdateBanner($arr){

        try {

            $banner = $this;
            
            $banner->description = $arr["description"];
            if(array_key_exists("photo",$arr) && $arr["photo"]!=null){
    
                $file = $arr["photo"];
                $file_name = Str::random() . "." . $file->getClientOriginalExtension();
                $file->storeAs('banner_photos', $file_name, 'public');
                $banner->photo = "banner_photos/".$file_name;
            }
            $banner->active = $arr["active"];
            $banner->link = $arr["link"];

            $banner->save();
            return $banner;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
        }
        
    }


    
    public static function CreateBanner($arr){

        try {

            $banner = new Banner();
            $banner->description = $arr["description"];
            if(array_key_exists("photo",$arr) && $arr["photo"]!=null){
    
                $file = $arr["photo"];
                $file_name = Str::random() . "." . $file->getClientOriginalExtension();
                $file->storeAs('banner_photos', $file_name, 'public');
                $banner->photo = "banner_photos/".$file_name;
            }
            $banner->active = $arr["active"];
            $banner->link = $arr["link"];

            $banner->save();
            return $banner;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
        }
        
    }


    
    public function scopeFilterBySearchKeyWord($query,$key){


        if($key!=null){

            return $query->where("description","like","%".$key."%");
    
        }


    }



}
