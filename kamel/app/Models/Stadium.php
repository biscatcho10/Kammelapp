<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Stadium extends Model
{
    use HasFactory;

    protected $table = "stadiums";


    protected $appends = ["name","active_text","area_name"];

    

    
    protected function photo(): Attribute
    {
        

        return Attribute::make(
            get: function($v){

            
              return  asset($v);

                
            }
        );
    }

    
    public function Area(){

        return $this->belongsTo(Areas::class,"area_id");
    }
    
    protected function name(): Attribute
    {

        return Attribute::make(
            get: function(){

                $key = "name_".Config("lang");
                return $this->$key;
            }
        );
    }

    
    protected function areaName(): Attribute
    {

        return Attribute::make(
            get: function(){

                return $this->Area()->first()->name;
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

    
    public static function CreateStadium($arr){

        try{

            $stadium = new Stadium();
            $stadium->name_en = $arr["name_en"];
            $stadium->name_ar = $arr["name_ar"];
            $stadium->active = $arr["active"];
            $stadium->location = $arr["location"];
            $stadium->area_id = $arr["area_id"];

            if(array_key_exists("photo",$arr) && $arr["photo"]!=null){
    
                $file = $arr["photo"];
                $file_name = Str::random() . "." . $file->getClientOriginalExtension();
                $file->storeAs('stadium_photos', $file_name, 'public');
                $stadium->photo = "stadium_photos/".$file_name;
            }

            $stadium->save();
            return $stadium;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }

    
    public  function UpdateStadium($arr){

        try{

            $stadium = $this;
            $stadium->name_en = $arr["name_en"];
            $stadium->name_ar = $arr["name_ar"];
            $stadium->active = $arr["active"];
            $stadium->location = $arr["location"];
            $stadium->area_id = $arr["area_id"];

            if(array_key_exists("photo",$arr) && $arr["photo"]!=null){
    
                $file = $arr["photo"];
                $file_name = Str::random() . "." . $file->getClientOriginalExtension();
                $file->storeAs('stadium_photos', $file_name, 'public');
                $stadium->photo = "stadium_photos/".$file_name;
            }
            
            $stadium->save();
            return $stadium;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }



    public function scopeFilterByCityId($query,$city_id){


        if(sizeof($city_id)>0){

            return $query->whereHas("Area",function($q) use($city_id) {

                return $q->where("city_id",$city_id);
            });
        }


    }

    
    public function scopeFilterByAreaId($query,$area_id){


        if(sizeof($area_id)>0){

            return $query->whereIn("area_id",$area_id);
        
        }

    }


    

    
    public function scopeFilterBySearchKeyWord($query,$key){


        if($key!=null){

            return $query->where("name_en","like","%".$key."%")
            ->orWhere("name_ar","like","%".$key."%");
        }


    }
}
