<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FootBallMatchRate extends Model
{
    use HasFactory;


    
    protected $appends = ["name","description"];



    protected function name(): Attribute
    {

        return Attribute::make(
            get: function(){

                $key = "name_".Config("lang");
                return $this->$key;
            }
        );
    }

    
    protected function description(): Attribute
    {

        return Attribute::make(
            get: function(){

                $key = "description_".Config("lang");
                return $this->$key;
            }
        );
    }



    
    protected function photo(): Attribute
    {
        

        return Attribute::make(
            get: function($v){

            
              return  asset($v);

                
            }
        );
    }
}
