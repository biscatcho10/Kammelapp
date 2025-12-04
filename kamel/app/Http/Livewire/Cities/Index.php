<?php

namespace App\Http\Livewire\Cities;

use App\Models\City;
use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;


class Index extends Component
{

    use WithPagination,WithFileUploads;

    public $search;

    protected $queryString = ['search'];


    public $cities = [];

    public $name_en,$name_ar,$location,$city_id ,$active=1;
    
    
    public $add_city_tab = "main", $add_city;

    public $edit_city, $edited_city_id, $modal_backdrop;

    public $edit_city_tab = "main";

    public $categories , $category_id;
    
    public $listeners = ["OpenEditCityModal" => "OpenEditCityModal","DeleteCity"=>"DeleteCity", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {


        $this->cities = City::FilterBySearchKeyWord($this->search)->paginate()->toArray();

        return view('livewire.cities.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){



    }
    


    
        
    public function OpenAddCityModal()
    {
        $this->add_city = 1;
        $this->modal_backdrop = 1;
        $this->emit("SelectPickerReFresh");
    }

    public function CloseAddCityModal()
    {
        $this->add_city = 0;
        $this->modal_backdrop = 0;
        $this->add_city_tab = "main";
    }


    public function ClearAddCityModal()
    {

        $this->name_en = null;
        $this->name_ar = null;
        $this->location = null;
        $this->active = 1;
        $this->city_id = null;

    }


    public function OpenEditCityModal($id)
    {
        $this->edit_city = 1;
        $this->modal_backdrop = 1;
        $this->edited_city_id = $id;
        $this->edit_city_tab= "main";


        $city = City::find($id);



        $this->name_en = $city->name_en;
        $this->name_ar = $city->name_ar;
        $this->location = $city->location;
        $this->city_id = $city->city_id;
        $this->active = $city->active;





        $this->emit("SelectPickerReFresh");
    }



    
    public function CloseEditCityModal()
    {
        $this->edit_city = 0;
        $this->modal_backdrop = 0;
        $this->ClearEditCityModal();

    }

    public function ClearEditCityModal()
    {

        $this->name_en = null;
        $this->name_ar = null;
        $this->location = null;
        $this->active = 1;
        $this->city_id = null;



    }



    

    public function AddCityValidationRules()
    {


        
        $rules = [
            'name_en' => 'required',
            'name_ar' => 'required',
        ];

        
        $messages = ["name_en"=>"يرجي ادخال اسم","name_ar"=>"يرجي ادخال اسم"];


        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }
    }

    



    public function ValidationEditCityRules()
    {


        
        
        $rules = [
        
            'name_en' => 'required',
            'name_ar' => 'required',

        ];


        
        $messages = ["name_en"=>"يرجي ادخال اسم","name_ar"=>"يرجي ادخال اسم"];


        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }


    }



    


    
    public function AddCity()
    {


        $this->emit("SelectPickerReFresh");

        $this->AddCityValidationRules();


        $arr = [];        
        $arr["name_en"] = $this->name_en;
        $arr["name_ar"] = $this->name_ar;

        $city  = City::CreateCity($arr);

        if($city){
                       
            $this->emit('SuccessToast', 'City Created');
            $this->emit('TableUpdated');  

        }


        $this->CloseAddCityModal();
        $this->ClearAddCityModal();
 
    }


    public function SaveEditedCity()
    {


        $this->emit("SelectPickerReFresh");

        $this->ValidationEditCityRules();


        $city = City::find($this->edited_city_id);

        $arr = [];
        $arr["name_en"] = $this->name_en;
        $arr["name_ar"] = $this->name_ar;

        $city = $city->UpdateCity($arr);

        if($city){
                       
            $this->emit('SuccessToast', 'City Updated');
            $this->emit('TableUpdated');  

        }


        $this->CloseEditCityModal();
        $this->ClearEditCityModal();
 
    }


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeleteCity($id){

        
        $city=City::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }

    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }
    
}
