<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Areas extends Model
{
    use HasFactory;


    protected $appends = ["name","city_name"];



    
    public function City(){

        return $this->belongsTo(City::class);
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


    protected function cityName(): Attribute
    {

        return Attribute::make(
            get: function(){

                return $this->City()->first()->name;
            }
        );
    }


        
    public function scopeFilterByCityId($query,$city_id){


        if(sizeof($city_id)>0){

            return $query->whereIn("city_id",$city_id);
        }


    }


    
    public function scopeFilterBySearchKeyWord($query,$key){


        if($key!=null){

            return $query->where("name_en","like","%".$key."%")
            ->orWhere("name_ar","like","%".$key."%");
        }


    }


    public static function CreateArea($arr){

        try{

            $area = new Areas();
            $area->name_en = $arr["name_en"];
            $area->name_ar = $arr["name_ar"];
            $area->city_id = $arr["city_id"];
            $area->save();
            return $area;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }


    
    public  function UpdateArea($arr){

        try{

            $area = $this;
            $area->name_en = $arr["name_en"];
            $area->name_ar = $arr["name_ar"];
            $area->city_id = $arr["city_id"];
            $area->save();
            return $area;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }

}
