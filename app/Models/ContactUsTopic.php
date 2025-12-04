<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUsTopic extends Model
{
    use HasFactory;


    
    protected $appends = ["title"];


    protected function title(): Attribute
    {

        return Attribute::make(
            get: function(){

                $key = "title_".Config("lang");
                return $this->$key;
            }
        );
    }
}
