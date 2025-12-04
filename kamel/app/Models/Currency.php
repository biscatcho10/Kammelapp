<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = ["name_ar","name_en"];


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
}
