<?php

namespace App\Http\Livewire\Coupons;

use App\Models\Areas;
use App\Models\Coupon;
use App\Models\FootBallMatch;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination,WithFileUploads;

    public $search;

    protected $queryString = ['search'];


    public $coupons = [],$foot_ball_matches=[];

    public $code,$type="count",$valid_till,$usage_number ,$available_usage_number,$discount_type="0",$discount_value,$foot_ball_match_ids=[],$foot_ball_match_id;
        
    public $add_coupon_tab = "main", $add_coupon;

    public $edit_coupon, $edited_coupon_id, $modal_backdrop;

    public $edit_coupon_tab = "main";

    
    public $listeners = ["OpenEditCouponModal" => "OpenEditCouponModal","DeleteCoupon"=>"DeleteCoupon", 
    "SetSearchKeyWord" => "SetSearchKeyWord"];


    public function render()
    {

        $this->emit("SelectPickerReFresh");

        $this->coupons = Coupon::with("Match")->FilterBySearchKeyWord($this->search)->paginate()->toArray();

        return view('livewire.coupons.index_'.Config("lang"))->layout("layouts.categories");
    }


    public function mount(){


        $this->foot_ball_matches = FootBallMatch::all()->toArray();


    }
    


    
        
    public function OpenAddCouponModal()
    {
        $this->add_coupon = 1;
        $this->modal_backdrop = 1;
        $this->emit("SelectPickerReFresh");
    }

    public function CloseAddCouponModal()
    {
        $this->add_coupon = 0;
        $this->modal_backdrop = 0;
        $this->add_coupon_tab = "main";
    }


    public function ClearAddCouponModal()
    {

        $this->code = null;
        $this->type = "count";
        $this->valid_till = null;
        $this->usage_number = null;
        $this->available_usage_number = null;
        $this->discount_type = "0";
        $this->discount_value = null;
        $this->foot_ball_match_id = null;

    }


    public function OpenEditCouponModal($id)
    {
        $this->edit_coupon = 1;
        $this->modal_backdrop = 1;
        $this->edited_coupon_id = $id;
        $this->edit_coupon_tab= "main";


        $coupon = Coupon::find($id);


        $this->code = $coupon->code;
        $this->type = $coupon->count;
        $this->valid_till = $coupon->valid_till;
        $this->usage_number = $coupon->usage_number;
        $this->available_usage_number = $coupon->available_usage_number;
        $this->discount_type = $coupon->discount_type;
        $this->discount_value = $coupon->discount_value;
        $this->foot_ball_match_id = $coupon->foot_ball_match_id;

        if($this->foot_ball_match_id == null){

            $this->foot_ball_match_id = "all_matches";
        }



        $this->emit("SelectPickerReFresh");
    }



    
    public function CloseEditCouponModal()
    {
        $this->edit_coupon = 0;
        $this->modal_backdrop = 0;
        $this->ClearEditCouponModal();

    }

    public function ClearEditCouponModal()
    {


        $this->code = null;
        $this->type = "count";
        $this->valid_till = null;
        $this->usage_number = null;
        $this->available_usage_number = null;
        $this->discount_type = "0";
        $this->discount_value = null;
        $this->foot_ball_match_id = null;
    }



    

    public function AddCouponValidationRules()
    {


        $rules = [
            'code' => 'required|unique:coupons',
            'type' => ['required',Rule::notIn(["0"])],
            'valid_till' => [Rule::requiredIf($this->type=="date"),"nullable","after:yesterday"],
            'usage_number' => [Rule::requiredIf($this->type=="count")],
            'discount_type'=>['required',Rule::notIn(["0"])],
            'discount_value'=>'required',
            'foot_ball_match_ids'=>["required","array","min:1"]
        ];


        
        $messages = [
            "code.required"=>"يرجي ادخال كود",
            "code.unique"=>"عفوا هذا الكود موجود بالفعل",
            "type"=>"يرجي تحديد النوع",
            "valid_till"=>"يرجي تحديد تاريخ صحيح",
            "usage_number"=>"يرجي تحديد عدد",
            "discount_type"=>"يرجي تحديد النوع",
            "discount_value"=>"يرجي ادخال قيمة",
            "foot_ball_match_ids"=>"يرجي تحديد مباراة",
        ];


        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }

    }

    



    public function ValidationEditCouponRules()
    {


        
        $rules = [
            'code' => ['required',Rule::unique($this->edited_coupon_id)],
            'valid_till' => [Rule::requiredIf($this->type=="date"),"nullable","after:yesterday"],
            'usage_number' => [Rule::requiredIf($this->type=="count")],
            'discount_type'=>['required',Rule::notIn(["0"])],
            'discount_value'=>'required',
        ];

                
        $messages = [
            "code.required"=>"يرجي ادخال كود",
            "code.unique"=>"عفوا هذا الكود موجود بالفعل",
            "valid_till"=>"يرجي تحديد تاريخ صحيح",
            "usage_number"=>"يرجي تحديد عدد",
            "discount_type"=>"يرجي تحديد النوع",
            "discount_value"=>"يرجي ادخال قيمة",
        ];


        if(Config("lang")=="ar"){

            $this->validate($rules,$messages);

        }
        else{

            $this->validate($rules);

        }


    }



    


    
    public function AddCoupon()
    {


        $this->emit("SelectPickerReFresh");

        $this->AddCouponValidationRules();


        $arr = [];        
        $arr["code"] = $this->code;
        $arr["type"] = $this->type;
        $arr["valid_till"] = $this->valid_till;
        $arr["usage_number"] = $this->usage_number;
        $arr["available_usage_number"] = $this->usage_number;
        $arr["discount_type"] = $this->discount_type;
        $arr["discount_value"] = $this->discount_value;
        if(sizeof($this->foot_ball_match_ids)>0 && $this->foot_ball_match_ids[0]=="all_matches"){

            $this->foot_ball_match_id = null;
        }
        else{

            foreach($this->foot_ball_match_ids as $i){
                $arr["foot_ball_match_id"] = $i;
                $coupon  = Coupon::CreateCoupon($arr);

            }


        }




                       
        $this->emit('SuccessToast', 'Coupon Created');
        $this->emit('TableUpdated');  

        


        $this->CloseAddCouponModal();
        $this->ClearAddCouponModal();
 
    }


    public function SaveEditedCoupon()
    {


        $this->emit("SelectPickerReFresh");

        $this->ValidationEditCouponRules();


        $coupon = Coupon::find($this->edited_coupon_id);

        $arr = [];        
        $arr["code"] = $this->code;
        $arr["valid_till"] = $this->valid_till;
        $arr["usage_number"] = $this->usage_number;
        $arr["discount_type"] = $this->discount_type;
        $arr["discount_value"] = $this->discount_value;

        $coupon = $coupon->UpdateCoupon($arr);

        if($coupon){
                       
            $this->emit('SuccessToast', 'Coupon Updated');
            $this->emit('TableUpdated');  

        }


        $this->CloseEditCouponModal();
        $this->ClearEditCouponModal();
 
    }


    public function SetSearchKeyWord($search_word)
    {
        $this->search = $search_word;
        $this->paginators["page"] = 1;
        $this->emit('TableUpdated');

    }


    
    public function DeleteCoupon($id){

        
        $coupon=Coupon::destroy($id);

        $this->emit('CloseModal');

        $this->emit('TableUpdated');
        
    }

    

    
    public function updatedPage(){

        $this->emit('TableUpdated');

    }
}


