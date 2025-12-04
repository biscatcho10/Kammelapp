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
    <div class="modal fade DeleteCouponModal" tabindex="-1" role="dialog" wire:ignore>
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-body">


                    <div class="alert alert-custom alert-outline-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text" style="font-size: 25px">Are You Sure To Delete Coupon ?</div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">No</button>
                    <button type="button" data-livewire-event-name="DeleteCoupon" onclick="ConfirmDelete(event)" data-id="" class="btn btn-primary font-weight-bold confirm_delete">Yes</button>
                </div>

            </div>
        </div>
    </div>



    
@if($add_coupon!=null)

<div class="modal show d-block modal-open fade" id="AddCouponModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Coupon</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="CloseAddCouponModal">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <input class="d-none" value="customer_nav_link">
                        <ul class="nav nav-tabs" id="addorderTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link @if($add_coupon_tab=='main') active @endif" data-toggle="tab" role="tab" wire:click="$set('add_coupon_tab','main')" aria-controls="customer" aria-selected="true">Coupon Details</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="addorderTabContent">


                            <div class="tab-pane @if($add_coupon_tab=='main') fade show active @endif" role="tabpanel">

                                <div class="form-row customer_row">



                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Code
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Coupon Code" wire:model.defer="code">

                                        </div>
                                        @error('code') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    

                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Type
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <select type="text" class="form-control"  wire:model="type">
                                               <option value="count">Count</option>
                                               <option value="date">Date</option>
                                            </select>

                                        </div>
                                        @error('type') <span class="error">{{ $message }}</span> @enderror

                                    </div>



                                @if($type=="count")
                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Max Usage
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="Enter Coupon Max Usage" wire:model.defer="usage_number">
                                        </div>
                                        @error('usage_number') <span class="error">{{ $message }}</span> @enderror
                                </div>
                                @endif


                                @if($type=="date")

                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Valid Till
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <input type="date" class="form-control" placeholder="Enter Coupon Valid To" wire:model.defer="valid_till">
                                        </div>
                                        @error('valid_till') <span class="error">{{ $message }}</span> @enderror
                                </div>

                                @endif
                                  


                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Discount Type
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            
                                            <select type="text" class="form-control"  wire:model="discount_type">
                                               <option value="0" >Select Discount Type</option>
                                               <option value="value">Value</option>
                                               <option value="percentage">Percentage</option>
                                            </select>
                                        </div>
                                        @error('discount_type') <span class="error">{{ $message }}</span> @enderror
                                </div>
                                  

                                
                                <div class="col-md-4 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Discount Value
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Coupon Discount Value" wire:model.defer="discount_value">
                                        </div>
                                        @error('discount_value') <span class="error">{{ $message }}</span> @enderror
                                </div>
                                  

                                
                                <div class="col-md-8 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Match
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <select class="form-control selectpicker" multiple data-size="10" data-live-search="true" wire:model.defer="foot_ball_match_ids">

                                            <option value="all_matches"> {{["ar"=>"الكل","en"=>"All"][Config("lang")]}} </option>
                                            @foreach($foot_ball_matches as $match)
                                                 <option value="{{$match["id"]}}">{{$match["stadium_name"]}} - {{$match["date"]}}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                        @error('match') <span class="error">{{ $message }}</span> @enderror

                                    </div>




                            </div>

                            </div>




                            </div>

                    
                            
                   </form>
                </div>
            <div class="modal-footer">

                @if($add_coupon_tab=="main")
                <button type="button" class="btn btn-light-primary font-weight-bold" wire:click="CloseAddCouponModal" style="margin-left: auto;">Close</button>

                <button type="button" class="btn btn-primary font-weight-bold" wire:click="AddCoupon()">Save</button>
                @endif


            </div>
        </div>
    </div>
</div>

@endif


@if($edit_coupon!=null)

<div class="modal show d-block modal-open fade" id="EditCouponModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Coupon</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="CloseEditCouponModal">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <input class="d-none" value="customer_nav_link">
                        <ul class="nav nav-tabs" id="addorderTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link @if($add_coupon_tab=='main') active @endif" data-toggle="tab" role="tab" wire:click="$set('add_coupon_tab','main')" aria-controls="customer" aria-selected="true">Coupon Details</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="addorderTabContent">


                            <div class="tab-pane @if($add_coupon_tab=='main') fade show active @endif" role="tabpanel">

                                <div class="form-row customer_row">



                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Code
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Coupon Code" wire:model.defer="code">

                                        </div>
                                        @error('code') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    

                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Type
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <select type="text" class="form-control"  wire:model="type">
                                               <option value="count">Count</option>
                                               <option value="date">Date</option>
                                            </select>

                                        </div>
                                        @error('type') <span class="error">{{ $message }}</span> @enderror

                                    </div>



                                @if($type=="count")
                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Max Usage
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <input type="number" class="form-control" placeholder="Enter Coupon Max Usage" wire:model.defer="usage_number">
                                        </div>
                                        @error('usage_number') <span class="error">{{ $message }}</span> @enderror
                                </div>
                                @endif


                                @if($type=="date")

                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Valid Till
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <input type="date" class="form-control" placeholder="Enter Coupon Valid To" wire:model.defer="valid_till">
                                        </div>
                                        @error('valid_till') <span class="error">{{ $message }}</span> @enderror
                                </div>

                                @endif
                                  


                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Discount Type
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            
                                            <select type="text" class="form-control"  disabled>
                                               <option value="0" >Select Discount Type</option>
                                               <option @if($discount_type == "value") selected @endif value="value">Value</option>
                                               <option @if($discount_type == "percentage") selected @endif value="percentage">Percentage</option>
                                            </select>
                                        </div>
                                        @error('discount_type') <span class="error">{{ $message }}</span> @enderror
                                </div>
                                  

                                
                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Discount Value
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Coupon Discount Value" wire:model.defer="discount_value">
                                        </div>
                                        @error('discount_value') <span class="error">{{ $message }}</span> @enderror
                                </div>
                                  

                                
                                <div class="col-md-12 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Match
                                                    <span class="astric">*</span>
                                                </span>
                                            </div>
                                            <select  type="text" class="form-control" disabled>
                                                @if($foot_ball_match_id == "all_matches")

                                                
                                                <option value="0" >All</option>
                                               
                                                @else
                                                @foreach($foot_ball_matches as $match)
                                                 <option @if($match['id'] == $foot_ball_match_id) selected @endif value="{{$match["id"]}}">{{$match["stadium_name"]}} - {{$match["date"]}}</option>
                                                @endforeach

                                                @endif
                                            </select>

                                        </div>
                                        @error('match') <span class="error">{{ $message }}</span> @enderror

                                    </div>




                            </div>

                            </div>




                            </div>

                    
                            
                   </form>
                </div>
            <div class="modal-footer">

                @if($edit_coupon_tab=="main")
                <button type="button" class="btn btn-light-primary font-weight-bold" wire:click="CloseEditCouponModal" style="margin-left: auto;">Close</button>

                <button type="button" class="btn btn-primary font-weight-bold" wire:click="SaveEditedCoupon()">Save</button>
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
                    <h5 class="text-dark font-weight-bold my-1 mr-5"> Coupons</h5>
                    <!--end::Page Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
                        <li class="breadcrumb-item text-muted">
                            <a href="" class="text-muted"> Coupons</a>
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
                        <h3 class="card-label">Coupons </h3>
                        <span class="label label-primary label-inline mr-2">{{$coupons["total"]}}</span>
                    </div>
                    <div class="card-toolbar">


                        <a href="#" class="btn btn-primary font-weight-bolder" wire:click="OpenAddCouponModal">
                            <i class="la la-plus"></i> New Coupon</a>

                    </div>
                </div>
                <div class="card-body">
                    <!--begin: Datatable-->
                    <div wire:ignore>
                        <table class="table coupons_index_datatable table-separate table-head-custom collapsed centered">
                            <thead>
                                <tr class="navi-item">
                                    <th style="font-size: 15px; font-weight:700"> </th>

                                    <th><input type="checkbox" class="select_all_packages_checkbox" onclick="SelectAllCheckboxes()"> </th>
                                    <th style="font-size: 15px; font-weight:700">Code</th>
                                    <th style="font-size: 15px; font-weight:700">Type</th>
                                    <th style="font-size: 15px; font-weight:700">Valid Till</th>
                                    <th style="font-size: 15px; font-weight:700">Usage Number</th>
                                    <th style="font-size: 15px; font-weight:700">Available Usage Number</th>
                                    <th style="font-size: 15px; font-weight:700">Discount Type</th>
                                    <th style="font-size: 15px; font-weight:700">Discount Value</th>
                                    <th style="font-size: 15px; font-weight:700">Match</th>

                                    <th style="font-size: 15px; font-weight:700"> Actions </th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>

                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex flex-wrap mr-3">
                            @foreach($coupons["links"] as $url)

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




                            @push("datatable_scripts") <script src="{{asset('board/assets/js/coupons_datatable.js')}}?{{\Storage::disk('public')->lastModified('board/assets/js/coupons_datatable.js')}}"></script>

                                @endpush


                                <script>

                                    document.addEventListener('livewire:load', function() {

                                        coupons = @this.coupons;


                                        $('.dataTables_filter input').val(@this.search);

                                        Livewire.on("TableUpdated", arr => {

                                            coupons = @this.coupons;

                                            CouponsDatatable.clear_and_load_data(coupons, @this.search);


                                        });


                                    });
                                </script>
                        </div>