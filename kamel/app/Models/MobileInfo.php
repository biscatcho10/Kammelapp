<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileInfo extends Model
{
    use HasFactory;

    

    
    protected function contactUsPhoto(): Attribute
    {

        return Attribute::make(
            get: function($v){

                return asset($v);
            }
        );
    }
    

}
