<?php

namespace App\Http\Livewire\Areas;

use App\Models\Areas;
use App\Models\City;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;


class Index extends Component
{

    use WithPagination,WithFileUploads;

    public $search;

    protected $queryString = ['search'];


    public $areas = [],$cities=[];

    public $name_en,$name_ar,$location,$area_id ,$active=1,$city_id;
    
    
    public $add_area_tab = "main", $add_area;

    public $edit_area, $edited_area_id, $modal_backdrop;

    public $edit_area_tab = "main";

    public $categories , $category_id;
    
    public $listeners = ["OpenEditAreaModal" => "OpenEditAreaModal","DeleteArea"=>"DeleteArea", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {	

//        $response = Http::post('http://www.jawalbsms.ws/api.php/sendsms',["user"=>"Kammel App" ,"pass"=>"Kamel@2024Password","to"=>"966580343248","message"=>"Hi","sender"=>"Kammel App","unicode"=>"u"]);

      //  $response = Http::get('http://www.jawalbsms.ws/api.php/sendsms?user=Kammel%20App&pass=Kamel@2024Password&to=966580343248&message=sad&sender=Kammel%20App');



        $this->areas = Areas::FilterBySearchKeyWord($this->search)->paginate()->toArray();

        return view('livewire.areas.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

        $this->cities = City::all()->toArray();


    }
    


    
        
    public function OpenAddAreaModal()
    {
        $this->add_area = 1;
        $this->modal_backdrop = 1;
        $this->emit("SelectPickerReFresh");
    }

    public function CloseAddAreaModal()
    {
        $this->add_area = 0;
        $this->modal_backdrop = 0;
        $this->add_area_tab = "main";
    }


    public function ClearAddAreaModal()
    {

        $this->name_en = null;
        $this->name_ar = null;
        $this->location = null;
        $this->active = 1;
        $this->area_id = null;

    }


    public function OpenEditAreaModal($id)
    {
        $this->edit_area = 1;
        $this->modal_backdrop = 1;
        $this->edited_area_id = $id;
        $this->edit_area_tab= "main";


        $area = Areas::find($id);



        $this->name_en = $area->name_en;
        $this->name_ar = $area->name_ar;
        $this->location = $area->location;
        $this->area_id = $area->area_id;
        $this->active = $area->active;





        $this->emit("SelectPickerReFresh");
    }



    
    public function CloseEditAreaModal()
    {
        $this->edit_area = 0;
        $this->modal_backdrop = 0;
        $this->ClearEditAreaModal();

    }

    public function ClearEditAreaModal()
    {

        $this->name_en = null;
        $this->name_ar = null;
        $this->location = null;
        $this->active = 1;
        $this->area_id = null;



    }



    

    public function AddAreaValidationRules()
    {


        $rules = [
            'name_en' => 'required',
            'name_ar' => 'required',
            'city_id' => 'required'
        ];

        $messages = ["name_en"=>"يرجي كتابة الاسم","name_ar"=>"يرجي كتابة الاسم","city_id"=>"يرجي تحديد المدينة"];


        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }
    }

    



    public function ValidationEditAreaRules()
    {


        
        
        $rules = [
        
            'name_en' => 'required',
            'name_ar' => 'required',
            'city_id' => 'required'


        ];

        
        $messages = ["name_en"=>"يرجي كتابة الاسم","name_ar"=>"يرجي كتابة الاسم","city_id"=>"يرجي تحديد المدينة"];


        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }


    }



    


    
    public function AddArea()
    {


        $this->emit("SelectPickerReFresh");

        $this->AddAreaValidationRules();


        $arr = [];        
        $arr["name_en"] = $this->name_en;
        $arr["name_ar"] = $this->name_ar;
        $arr["city_id"] = $this->city_id;

        $area  = Areas::CreateArea($arr);

        if($area){
                       
            $this->emit('SuccessToast', 'Area Created');
            $this->emit('TableUpdated');  

        }


        $this->CloseAddAreaModal();
        $this->ClearAddAreaModal();
 
    }


    public function SaveEditedArea()
    {


        $this->emit("SelectPickerReFresh");

        $this->ValidationEditAreaRules();


        $area = Areas::find($this->edited_area_id);

        $arr = [];
        $arr["name_en"] = $this->name_en;
        $arr["name_ar"] = $this->name_ar;
        $arr["city_id"] = $this->city_id;

        $area = $area->UpdateArea($arr);

        if($area){
                       
            $this->emit('SuccessToast', 'Area Updated');
            $this->emit('TableUpdated');  

        }


        $this->CloseEditAreaModal();
        $this->ClearEditAreaModal();
 
    }


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeleteArea($id){

        
        $area=Areas::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }

    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }
    
}
