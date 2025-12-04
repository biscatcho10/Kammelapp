<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;


    

    protected $appends = ["name"];



    protected function name(): Attribute
    {

        return Attribute::make(
            get: function(){

                $key = "name_".Config("lang");
                return $this->$key;
            }
        );
    }


    
    public function scopeFilterBySearchKeyWord($query,$key){


        if($key!=null){

            return $query->where("name_en","like","%".$key."%")
            ->orWhere("name_ar","like","%".$key."%");
        }


    }


    public static function CreateCity($arr){

        try{

            $city = new City();
            $city->name_en = $arr["name_en"];
            $city->name_ar = $arr["name_ar"];
            $city->save();
            return $city;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }


    
    public  function UpdateCity($arr){

        try{

            $city = $this;
            $city->name_en = $arr["name_en"];
            $city->name_ar = $arr["name_ar"];
            $city->save();
            return $city;

        }
        catch (\Throwable $th) {
            
            dd($th->getMessage());
            return null;

        }

    }

}
