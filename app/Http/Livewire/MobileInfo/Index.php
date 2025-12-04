<?php

namespace App\Http\Livewire\MobileInfo;

use App\Models\Areas;
use App\Models\ContactUsTopic;
use App\Models\MobileInfo;
use App\Models\Stadium;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Index extends Component
{

    use WithPagination,WithFileUploads;

    public $search;

    protected $queryString = ['search'];



    public $contact_us_details_ar,$contact_us_details_en,
    $about_us_details_ar,$about_us_details_en ,$about_us_points_ar=[],$about_us_points_en=[]
    ,$contact_us_photo,$old_contact_us_photo,$max_no_of_best_players,$points_to_redeem;
    
    public $contact_us_topics = [];
    

    public $edit_info, $edited_info_id, $modal_backdrop;

    public $edit_info_tab = "main";

    public $infos=[];
    
    public $listeners = ["OpenEditInfoModal" => "OpenEditInfoModal","SaveEditedInfo"=>"SaveEditedInfo"];

    public function render()
    {

        $this->infos = MobileInfo::paginate()->toArray();

        $this->emit('TableUpdated');  

        return view('livewire.mobile-info.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){


        
        $info = MobileInfo::first();


        $this->contact_us_details_en = $info->contact_us_details_en;

        $this->contact_us_details_ar = $info->contact_us_details_ar;
        
        $this->about_us_details_ar = $info->about_us_details_ar;
        
        $this->about_us_details_en = $info->about_us_details_en;
    
        $this->about_us_points_ar = $info->about_us_points_ar;
        $this->about_us_points_en = $info->about_us_points_en;
        $this->old_contact_us_photo = $info->contact_us_photo;

        $this->max_no_of_best_players = $info->max_no_of_best_players;

        $this->points_to_redeem = $info->points_to_redeem;

        $this->edited_info_id = $info->id;

        $this->contact_us_topics = ContactUsTopic::all()->toArray();
    
    }
    


    
        






    
    public function CloseEditInfoModal()
    {
        $this->edit_info= 0;
        $this->modal_backdrop = 0;

    }




    

    public function AddStadiumValidationRules()
    {


        
        
        $rules = [
            'name_en' => 'required',
            'name_ar' => 'required',
            'location' => 'required',
            'active' => 'required',
            'area_id'=>'required',
            'photo' => 'required',

        ];


        $this->validate($rules);
    }

    



    public function ValidationEditStadiumRules()
    {


        
        
        $rules = [
        
            'name_en' => 'required',
            'name_ar' => 'required',
            'location' => 'required',
            'active' => 'required',
            'area_id'=>'required',
            'photo' => 'required',

        ];


        $this->validate($rules);
    }



    



    public function SaveEditedInfo($arr)
    {


        $this->emit("SelectPickerReFresh");

      //  $this->ValidationEditStadiumRules();


        $info = MobileInfo::find($this->edited_info_id);

        $info->contact_us_details_en = $arr["contact_us_details_en"];

        $info->contact_us_details_ar = $arr["contact_us_details_ar"];
        
        $info->about_us_details_ar = $arr["about_us_details_ar"];
        
        $info->about_us_details_en = $arr["about_us_details_en"];
    
        $info->max_no_of_best_players = $this->max_no_of_best_players;

        $info->points_to_redeem = $this->points_to_redeem;
        

        if($this->contact_us_photo !=null){
    
            $file = $this->contact_us_photo;
            $file_name = Str::random() . "." . $file->getClientOriginalExtension();
            $file->storeAs('contact_us_photos', $file_name, 'public');
            $info->contact_us_photo = "contact_us_photos/".$file_name;
        }
        
        $info->save();

        

        ContactUsTopic::whereNotNull("id")->delete();

        foreach($this->contact_us_topics as $c){

            $contact_us_topic = new ContactUsTopic();
            $contact_us_topic->title_ar = $c["title_ar"];
            $contact_us_topic->title_en = $c["title_en"];
            $contact_us_topic->save();
        }
        
        $info = MobileInfo::first();


        $this->contact_us_details_en = $info->contact_us_details_en;

        $this->contact_us_details_ar = $info->contact_us_details_ar;
        
        $this->about_us_details_ar = $info->about_us_details_ar;
        
        $this->about_us_details_en = $info->about_us_details_en;
    
        $this->old_contact_us_photo = $info->contact_us_photo;

        $this->max_no_of_best_players = $info->max_no_of_best_players;

        $this->points_to_redeem = $info->points_to_redeem;

        $this->edited_info_id = $info->id;

        $this->emit('SuccessToast', 'Info Updated');


    }




    public function IncreaseNoOfTopics(){

        
        $this->contact_us_topics[] = ["title_ar"=>"","title_en"=>""];

    }


    public function DeleteTopic($i){


        unset($this->contact_us_topics[$i]);

        $this->contact_us_topics = array_values($this->contact_us_topics);
    }
    

    
}
