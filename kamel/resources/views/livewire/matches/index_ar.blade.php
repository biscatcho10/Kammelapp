<div>

    <div wire:loading>
        <div class="modal-backdrop fade show">
            <div class="my_loader"></div>
        </div>
    </div>

    @if($modal_backdrop==1)
    <div class="modal-backdrop fade show"></div>
    @endif
    <input class="search_input d-none" value="{{$search}}">


    <style>
        .dropdown-item span {
            padding-right: 10px;
        }

        .advanced_search_button_span {
            margin-right: 10px;
        }

        .tab-pane {
            padding-top: 25px;
        }

        .dataTables_paginate {
            display: none;

        }

        .dt-buttons {
            display: none;
        }
    </style>



    <!-- Delete Modal-->
    <div class="modal fade DeleteFootBallMatchModal" tabindex="-1" role="dialog" wire:ignore>
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-body">


                    <div class="alert alert-custom alert-outline-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text" style="font-size: 25px"> هل تريد حذف المباراة ؟</div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">لا</button>
                    <button type="button" data-livewire-event-name="DeleteFootBallMatch" onclick="ConfirmDelete(event)" data-id="" class="btn btn-primary font-weight-bold confirm_delete">نعم</button>
                </div>

            </div>
        </div>
    </div>



@if($add_foot_ball_match!=null)

<div class="modal show d-block modal-open fade" id="AddFootBallMatchModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">اضف مباراة</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="CloseAddFootBallMatchModal">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <input class="d-none" value="customer_nav_link">
                        <ul class="nav nav-tabs" id="addorderTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link @if($add_foot_ball_match_tab=='main') active @endif" data-toggle="tab" role="tab" wire:click="$set('add_foot_ball_match_tab','main')" aria-controls="customer" aria-selected="true">تفاصيل المباراة</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="addorderTabContent">


                            <div class="tab-pane @if($add_foot_ball_match_tab=='main') fade show active @endif" role="tabpanel">

                                <div class="form-row customer_row">



                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">من يوم
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="date" class="form-control" placeholder="Enter FootBallMatch Date" wire:model.defer="date">

                                        </div>
                                        @error('date') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">الي يوم 
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="date" class="form-control" placeholder="Enter FootBallMatch Date" wire:model.defer="to_date">

                                        </div>
                                        @error('to_date') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    

                                @for($i=0;$i<sizeof($times);$i++)


                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">الساعة
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="time" class="form-control" placeholder="ادخل توقيت المباراة" wire:model.defer="times.{{$i}}">

                                        </div>
                                        @error('time') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                         
      
                                           @if($i==sizeof($times)-1)

                                            <button type="button" class="btn btn-primary ml-3" wire:click="IncreaseNoOfTimes">
                                                    <i style="padding-left: 0;" class="icon-xl fas fa-plus"></i>
                                            </button>

                                            @endif
                                                                    
                                            @if($i>0)
                                            <button type="button" class="btn btn-danger ml-3" wire:click="DeleteTime({{$i}})">
                                                <i style="padding-left: 0;" class="icon-xl fas fa-minus"></i>
                                            </button>
                                            @endif
                                        </div>


                                    </div>
                              
                                    @endfor

                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">المدة En
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="ادخل مدة المبارة" wire:model.defer="duration_en">

                                        </div>
                                        @error('duration_en') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">المدة Ar
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="ادخل مدة المبارة" wire:model.defer="duration_ar">

                                        </div>
                                        @error('duration_ar') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">السعر
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="ادخل سعر المبارة" wire:model.defer="price">

                                        </div>
                                        @error('price') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    

                                    <div class="col-md-6 mb-3">
                                                <label for="validationDefaultUsername"></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">العملة
                                                            <span class="astric">*</span>

                                                        </span>
                                                    </div>
                                                    <select class="form-control" wire:model.defer="currency_id">
                                                        <option value="">اختر العملة</option>
                                                        @foreach($currencies as $currency)
                                                        <option value="{{$currency["id"]}}">{{$currency["name"]}}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('currency_id') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">النقاط
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="ادخل عدد النقاط" wire:model.defer="points">

                                        </div>
                                        @error('points') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">عدد اللاعبين
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="ادخل عدد اللاعبين" wire:model.defer="max_number_of_players">

                                        </div>
                                        @error('max_number_of_players') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    


                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">تفاصيل En
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <textarea class="form-control" placeholder="ادخل تفاصيل المباراة" wire:model.defer="details_en"></textarea>

                                        </div>
                                        @error('details_en') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">تفاصيل Ar
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <textarea class="form-control" placeholder="ادخل تفاصيل المباراة" wire:model.defer="details_ar"></textarea>

                                        </div>
                                        @error('details_ar') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                                <label for="validationDefaultUsername"></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">الملعب
                                                            <span class="astric">*</span>

                                                        </span>
                                                    </div>
                                                    <select class="form-control selectpicker" multiple data-live-search="true" data-size="5" wire:model.defer="stadium_id">
                                                        <option value="all">الكل</option>
                                                        @foreach($stadiums as $stadium)
                                                        <option value="{{$stadium["id"]}}">{{$stadium["name"]}}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('stadium_id') <span class="error">{{ $message }}</span> @enderror


                                  </div>


                                    <div class="col-md-6 mb-3">
                                                <label for="validationDefaultUsername"></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">الحكم 
                                                            <span class="astric">*</span>

                                                        </span>
                                                    </div>
                                                    <select class="form-control" wire:model.defer="match_regulator_id">
                                                        <option value="">اختر الحكم</option>
                                                        @foreach($match_regulators as $match_regulator)
                                                        <option value="{{$match_regulator["id"]}}">{{$match_regulator["name"]}}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('match_regulator_id') <span class="error">{{ $message }}</span> @enderror


                                    </div>








                                        








                                        








                                    
                                    </div>

</div>
                        </div>
                    
                            
                   </form>
                </div>
            <div class="modal-footer">

                @if($add_foot_ball_match_tab=="main")
                <button type="button" class="btn btn-light-primary font-weight-bold" wire:click="CloseAddFootBallMatchModal" style="margin-left: auto;">اغلاق</button>

                <button type="button" class="btn btn-primary font-weight-bold" wire:click="AddFootBallMatch()">حفظ</button>
                @endif


            </div>
        </div>
    </div>
</div>

@endif



@if($edit_foot_ball_match!=null)

<div class="modal show d-block modal-open fade" id="EditFootBallMatchModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">تعديل المباراة</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="CloseEditFootBallMatchModal">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <input class="d-none" value="customer_nav_link">
                        <ul class="nav nav-tabs" id="addorderTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link @if($add_foot_ball_match_tab=='main') active @endif" data-toggle="tab" role="tab" wire:click="$set('add_foot_ball_match_tab','main')" aria-controls="customer" aria-selected="true">تفاصيل المباراة</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="addorderTabContent">


                            <div class="tab-pane @if($add_foot_ball_match_tab=='main') fade show active @endif" role="tabpanel">

                                <div class="form-row customer_row">



                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">اليوم
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="date" class="form-control" placeholder="اختر يوم المباراة" wire:model.defer="date">

                                        </div>
                                        @error('date') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    


                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">الساعة
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="time" class="form-control" placeholder="ادخل توقيت المباراة" wire:model.defer="time">

                                        </div>
                                        @error('time') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">المدة En
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="ادخل مدة المباراة" wire:model.defer="duration_en">

                                        </div>
                                        @error('duration_en') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">المدة Ar
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="ادخل مدة المباراة" wire:model.defer="duration_ar">

                                        </div>
                                        @error('duration_ar') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">السعر
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="ادخل سعر المباراة" wire:model.defer="price">

                                        </div>
                                        @error('price') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    

                                    <div class="col-md-6 mb-3">
                                                <label for="validationDefaultUsername"></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">العملة
                                                            <span class="astric">*</span>

                                                        </span>
                                                    </div>
                                                    <select class="form-control" wire:model.defer="currency_id">
                                                        <option value="">اختر العملة</option>
                                                        @foreach($currencies as $currency)
                                                        <option value="{{$currency["id"]}}">{{$currency["name"]}}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('currency_id') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">النقاط
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="ادخل نقاط المباراة" wire:model.defer="points">

                                        </div>
                                        @error('points') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">عدد اللاعبين
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="ادخل عدد اللاعبين" wire:model.defer="max_number_of_players">

                                        </div>
                                        @error('max_number_of_players') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    


                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">تفاصيل En
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <textarea class="form-control" placeholder="ادخل تفاصيل المباراة" wire:model.defer="details_en"></textarea>

                                        </div>
                                        @error('details_en') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">تفاصيل Ar
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <textarea class="form-control" placeholder="ادخل تفاصيل المباراة" wire:model.defer="details_ar"></textarea>

                                        </div>
                                        @error('details_ar') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                                <label for="validationDefaultUsername"></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">الملعب
                                                            <span class="astric">*</span>

                                                        </span>
                                                    </div>
                                                    <select class="form-control" wire:model.defer="stadium_id">
                                                        <option value="">اختر الملعب</option>
                                                        @foreach($stadiums as $stadium)
                                                        <option value="{{$stadium["id"]}}">{{$stadium["name"]}}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('stadium_id') <span class="error">{{ $message }}</span> @enderror


                                  </div>


                                    <div class="col-md-6 mb-3">
                                                <label for="validationDefaultUsername"></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">الحكم
                                                            <span class="astric">*</span>

                                                        </span>
                                                    </div>
                                                    <select class="form-control" wire:model.defer="match_regulator_id">
                                                        <option value="">اختر الحكم</option>
                                                        @foreach($match_regulators as $match_regulator)
                                                        <option value="{{$match_regulator["id"]}}">{{$match_regulator["name"]}}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('match_regulator_id') <span class="error">{{ $message }}</span> @enderror


                                    </div>








                                        








                                        








                                    
                                    </div>

                            </div>
                        </div>
                    
                            
                   </form>
                </div>
            <div class="modal-footer">

                @if($edit_foot_ball_match_tab=="main")
                <button type="button" class="btn btn-light-primary font-weight-bold" wire:click="CloseEditFootBallMatchModal" style="margin-left: auto;">اغلاق</button>

                <button type="button" class="btn btn-primary font-weight-bold" wire:click="SaveEditedFootBallMatch()">حفظ</button>
                @endif


            </div>
        </div>
    </div>
</div>

@endif




@if($duplicate_foot_ball_match!=null)

<div class="modal show d-block modal-open fade" id="DuplicateFootBallMatchModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">نسخ مباراة</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="CloseDuplicateFootBallMatchModal">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <input class="d-none" value="customer_nav_link">
                        <ul class="nav nav-tabs" id="addorderTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link @if($duplicate_foot_ball_match_tab=='main') active @endif" data-toggle="tab" role="tab" wire:click="$set('duplicate_foot_ball_match_tab','main')" aria-controls="customer" aria-selected="true">تفاصيل المباراة</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="addorderTabContent">


                            <div class="tab-pane @if($duplicate_foot_ball_match_tab=='main') fade show active @endif" role="tabpanel">

                                <div class="form-row customer_row">



                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">التاريخ
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="date" class="form-control" placeholder="ادخل تاريخ المباراة" wire:model.defer="date">

                                        </div>
                                        @error('date') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    


                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">الساعة
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="time" class="form-control" placeholder="ادخل توقيت المباراة" wire:model.defer="time">

                                        </div>
                                        @error('time') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">المدة En
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="ادخل مدة المباراة" wire:model.defer="duration_en">

                                        </div>
                                        @error('duration_en') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">المدة Ar
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="ادخل مدة المباراة" wire:model.defer="duration_ar">

                                        </div>
                                        @error('duration_ar') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">السعر
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="ادخل سعر المباراة" wire:model.defer="price">

                                        </div>
                                        @error('price') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    

                                    <div class="col-md-6 mb-3">
                                                <label for="validationDefaultUsername"></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">العملة
                                                            <span class="astric">*</span>

                                                        </span>
                                                    </div>
                                                    <select class="form-control" wire:model.defer="currency_id">
                                                        <option value="">اختر العملة</option>
                                                        @foreach($currencies as $currency)
                                                        <option value="{{$currency["id"]}}">{{$currency["name"]}}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('currency_id') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">النقاط
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="ادخل نقاط المباراة" wire:model.defer="points">

                                        </div>
                                        @error('points') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">عدد اللاعبين
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="ادخل عدد اللاعبين" wire:model.defer="max_number_of_players">

                                        </div>
                                        @error('max_number_of_players') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    


                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">تفاصيل En
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <textarea class="form-control" placeholder="ادخل تفاصيل المباراة" wire:model.defer="details_en"></textarea>

                                        </div>
                                        @error('details_en') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">تفاصيل Ar
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <textarea class="form-control" placeholder="ادخل تفاصيل المباراة" wire:model.defer="details_ar"></textarea>

                                        </div>
                                        @error('details_ar') <span class="error">{{ $message }}</span> @enderror


                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                                <label for="validationDefaultUsername"></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">الملعب
                                                            <span class="astric">*</span>

                                                        </span>
                                                    </div>
                                                    <select class="form-control" wire:model.defer="stadium_id">
                                                        <option value="">اختر الملعب</option>
                                                        @foreach($stadiums as $stadium)
                                                        <option value="{{$stadium["id"]}}">{{$stadium["name"]}}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('stadium_id') <span class="error">{{ $message }}</span> @enderror


                                  </div>


                                    <div class="col-md-6 mb-3">
                                                <label for="validationDefaultUsername"></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">الحكم
                                                            <span class="astric">*</span>

                                                        </span>
                                                    </div>
                                                    <select class="form-control" wire:model.defer="match_regulator_id">
                                                        <option value="">اختر الحكم</option>
                                                        @foreach($match_regulators as $match_regulator)
                                                        <option value="{{$match_regulator["id"]}}">{{$match_regulator["name"]}}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                @error('match_regulator_id') <span class="error">{{ $message }}</span> @enderror


                                    </div>








                                        








                                        








                                    
                                    </div>

                            </div>
                        </div>
                    
                            
                   </form>
                </div>
            <div class="modal-footer">

                @if($duplicate_foot_ball_match_tab=="main")
                <button type="button" class="btn btn-light-primary font-weight-bold" wire:click="CloseDuplicateFootBallMatchModal" style="margin-left: auto;">اغلاق</button>

                <button type="button" class="btn btn-primary font-weight-bold" wire:click="AddFootBallMatch()">حفظ</button>
                @endif


            </div>
        </div>
    </div>
</div>

@endif



<div class="content d-flex flex-column flex-column-fluid" id="kt_content">


    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-1">
                <!--begin::Page Heading-->
                <div class="d-flex align-items-baseline flex-wrap mr-5">
                    <!--begin::Page Title-->
                    <h5 class="text-dark font-weight-bold my-1 mr-5"> ادارة المباريات</h5>
                    <!--end::Page Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
                        <li class="breadcrumb-item text-muted">
                            <a href="" class="text-muted"> المبارايات</a>
                        </li>

                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page Heading-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Subheader-->
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Notice-->
            <div class="alert alert-custom alert-white alert-shadow gutter-b d-none" role="alert">

                <div class="card card-custom" style="width: 100%">
                    <div class="card-header" style="border-bottom: 0px">
                        <h3 class="card-title">
                            <button class="btn btn-primary advanced_search_button">
                                <i class="icon-xl fas fa-search">
                                    <span class="advanced_search_button_span">
                                        بحث متقدم
                                    </span>
                                </i>

                            </button>
                        </h3>
                    </div>
                </div>
            </div>
            <!--end::Notice-->
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title">
                        <span class="card-icon">

                            <i class="fas fa-receipt text-primary"></i>
                        </span>
                        <h3 class="card-label">مباراة </h3>
                        <span class="label label-primary label-inline mr-2">{{$foot_ball_matches["total"]}}</span>
                    </div>
                    <div class="card-toolbar">


                        <a href="#" class="btn btn-primary font-weight-bolder" wire:click="OpenAddFootBallMatchModal">
                            <i class="la la-plus"></i> اضف مباراة</a>

                    </div>
                </div>
                <div class="card-body">
                    <!--begin: Datatable-->
                    <div wire:ignore>
                        <table class="table foot_ball_matches_index_datatable table-separate table-head-custom collapsed centered">
                            <thead>
                                <tr class="navi-item">
                                    <th style="font-size: 15px; font-weight:700"> </th>

                                    <th><input type="checkbox" class="select_all_packages_checkbox" onclick="SelectAllCheckboxes()"> </th>
                                    <th style="font-size: 15px; font-weight:700">اليوم</th>
                                    <th style="font-size: 15px; font-weight:700">الساعة</th>
                                    <th style="font-size: 15px; font-weight:700">الملعب</th>
                                    <th style="font-size: 15px; font-weight:700">الحكم</th>
                                    <th style="font-size: 15px; font-weight:700"> اجراءات </th>

                                </tr>
                            </thead>
                            <tbody>

                            </tbody>

                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex flex-wrap mr-3">
                            @foreach($foot_ball_matches["links"] as $url)

                            @if($url["label"]=="&laquo; Previous")
                            <button wire:click="previousPage" class="btn btn-icon btn-sm btn-light-primary mr-2 my-1 paginate_button">
                                <i class="ki ki-bold-arrow-back icon-xs"></i>
                            </button>
                            @elseif($url["label"]=="Next &raquo;")
                            <button wire:click="nextPage" :key="{{$url["label"]}}" class="btn btn-icon btn-sm btn-light-primary mr-2 my-1 paginate_button">
                                <i class="ki ki-bold-arrow-next icon-xs"></i>
                            </button>
                            @else
                            <button wire:click="gotoPage({{$url['label']}})" :key="{{$url["label"]}}" class="btn btn-icon btn-sm border-0 btn-hover-primary mr-2 my-1 paginate_button @if($url["active"]==true) active @endif ">{{$url["label"]}}</button>
                              @endif
                              @endforeach
          
                          </div>
                      </div>
                        <!--end: Datatable-->
                        <!-- Order Items Modal-->

                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>




                            @push("datatable_scripts") <script src="{{asset('board/assets/js/foot_ball_matches_datatable.js')}}?{{\Storage::disk('public')->lastModified('board/assets/js/foot_ball_matches_datatable.js')}}"></script>

                                @endpush


                                <script>

                                    document.addEventListener('livewire:load', function() {

                                        foot_ball_matches = @this.foot_ball_matches;


                                        $('.dataTables_filter input').val(@this.search);

                                        Livewire.on("TableUpdated", arr => {

                                            foot_ball_matches = @this.foot_ball_matches;

                                            FootBallMatchesDatatable.clear_and_load_data(foot_ball_matches, @this.search);


                                        });


                                    });
                                </script>
                        </div>