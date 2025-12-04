<?php

namespace App\Http\Livewire\Banners;

use App\Models\Banner;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination,WithFileUploads;

    public $search;

    protected $queryString = ['search'];


    public $banners = [];


    public $description,$active=1,$link,$photo,$old_photo;
    
    
    public $add_banner_tab = "main", $add_banner;

    public $edit_banner, $edited_banner_id, $modal_backdrop;

    public $edit_banner_tab = "main";
    
    public $listeners = ["OpenEditBannerModal" => "OpenEditBannerModal","DeleteBanner"=>"DeleteBanner", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {


        $this->banners = Banner::FilterBySearchKeyWord($this->search)->paginate()->toArray();

        return view('livewire.banners.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){

    }
    


    
        
    public function OpenAddBannerModal()
    {
        $this->add_banner = 1;
        $this->modal_backdrop = 1;
        $this->emit("SelectPickerReFresh");
    }

    public function CloseAddBannerModal()
    {
        $this->add_banner = 0;
        $this->modal_backdrop = 0;
        $this->add_banner_tab = "main";
    }


    public function ClearAddBannerModal()
    {

        $this->description = null;
        $this->link = null;
        $this->active = 1;
        $this->photo = null;



    }


    public function OpenEditBannerModal($id)
    {
        $this->edit_banner = 1;
        $this->modal_backdrop = 1;
        $this->edited_banner_id = $id;
        $this->edit_banner_tab= "main";


        $banner = Banner::find($id);


        $this->description = $banner->description;
        $this->link = $banner->link;
        $this->active = $banner->active;
        $this->old_photo = $banner->photo;


        $this->emit("SelectPickerReFresh");
    }



    
    public function CloseEditBannerModal()
    {
        $this->edit_banner = 0;
        $this->modal_backdrop = 0;
        $this->ClearEditBannerModal();

    }

    public function ClearEditBannerModal()
    {

        $this->description = null;
        $this->link = null;
        $this->active = 1;
        $this->photo = null;



    }



    

    public function AddBannerValidationRules()
    {


        
        
        $rules = [
            'photo' => 'required',
            'active' => 'required',
            'description' => 'required'
        ];

        $messages = ["photo"=>"يرجي تحديد صورة","active"=>"يرجي تحديد حالة","description"=>"يرجي ادخال وصف"];


        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }
    }

    



    public function ValidationEditBannerRules()
    {


        
        $rules = [
            'active' => 'required',
            'description' => 'required'

        ];


        $messages = ["active"=>"يرجي تحديد حالة","description"=>"يرجي ادخال وصف"];


        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }
    
    }



    


    
    public function AddBanner()
    {


        $this->emit("SelectPickerReFresh");

        $this->AddBannerValidationRules();



        $arr = [];

        
        $arr["description"] = $this->description;
        $arr["photo"] = $this->photo;
        $arr["active"] = $this->active;
        $arr["link"] = $this->link;

        $banner  = Banner::CreateBanner($arr);

        if($banner){
                       
            $this->emit('SuccessToast', 'Banner Created');
            $this->emit('TableUpdated');  

        }


        $this->CloseAddBannerModal();
        $this->ClearAddBannerModal();
 
    }


    public function SaveEditedBanner()
    {


        $this->emit("SelectPickerReFresh");

        $this->ValidationEditBannerRules();


        $banner = Banner::find($this->edited_banner_id);

        $arr = [];

        
        $arr["description"] = $this->description;
        $arr["photo"] = $this->photo;
        $arr["active"] = $this->active;
        $arr["link"] = $this->link;

        $banner = $banner->UpdateBanner($arr);

        if($banner){
                       
            $this->emit('SuccessToast', 'Banner Updated');
            $this->emit('TableUpdated');  

        }


        $this->CloseEditBannerModal();
        $this->ClearEditBannerModal();
 
    }


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeleteBanner($id){

        
        $banner=Banner::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }

    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }

    
}
