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
    <div class="modal fade DeleteStadiumModal" tabindex="-1" role="dialog" wire:ignore>
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-body">


                    <div class="alert alert-custom alert-outline-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text" style="font-size: 25px">Are You Sure To Delete Stadium ?</div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">No</button>
                    <button type="button" data-livewire-event-name="DeleteStadium" onclick="ConfirmDelete(event)" data-id="" class="btn btn-primary font-weight-bold confirm_delete">Yes</button>
                </div>

            </div>
        </div>
    </div>



    
@if($add_stadium!=null)

<div class="modal show d-block modal-open fade" id="AddStadiumModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Stadium</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="CloseAddStadiumModal">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <input class="d-none" value="customer_nav_link">
                        <ul class="nav nav-tabs" id="addorderTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link @if($add_stadium_tab=='main') active @endif" data-toggle="tab" role="tab" wire:click="$set('add_stadium_tab','main')" aria-controls="customer" aria-selected="true">Stadium Details</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="addorderTabContent">


                            <div class="tab-pane @if($add_stadium_tab=='main') fade show active @endif" role="tabpanel">

                                <div class="form-row customer_row">



                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Name En
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Stadium Name En" wire:model.defer="name_en">

                                        </div>
                                        @error('name_en') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    

                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Name Ar
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Stadium Name Ar" wire:model.defer="name_ar">

                                        </div>
                                        @error('name_ar') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                    <div class="col-md-12 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Location
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Location" wire:model.defer="location">

                                        </div>
                                        @error('location') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                            <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Area
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <select class="form-control" wire:model.defer="area_id">
                                                <option value="">Select Area</option>
                                                @foreach($areas as $area)
                                                <option value="{{$area["id"]}}">{{$area["name"]}}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                        @error('active') <span class="error">{{ $message }}</span> @enderror


                            </div>
                            <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Active
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <select class="form-control" wire:model.defer="active">
                                                <option value="1">Active</option>
                                                <option value="0">Disable</option>
                                            </select>

                                        </div>
                                        @error('active') <span class="error">{{ $message }}</span> @enderror


                            </div>


                            <div class="col-md-6 mb-3 trigger_file_upload" data-id="img_div">
                                    <label></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> Photo 
                                            <span class="astric">*</span>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" readonly placeholder="Click Here To Upload Photo">

                                    </div>


                                
                                    @if($photo!=null)
                                    <a target="_blank" onclick="event.stopPropagation();" href="{{asset($photo->temporaryUrl())}}"> اضغط هنا لتحميل الصورة </a>
                                    
                                    @endif
                                    @error('photo') <span class="error">{{ $message }}</span> @enderror

                                </div>
                                <input type="file" class="form-control d-none" id="img_div" wire:model.defer="photo">



                                 



                                  



                            </div>

                            </div>




                            </div>

                    
                            
                   </form>
                </div>
            <div class="modal-footer">

                @if($add_stadium_tab=="main")
                <button type="button" class="btn btn-light-primary font-weight-bold" wire:click="CloseAddStadiumModal" style="margin-left: auto;">Close</button>

                <button type="button" class="btn btn-primary font-weight-bold" wire:click="AddStadium()">Save</button>
                @endif


            </div>
        </div>
    </div>
</div>

@endif


@if($edit_stadium!=null)

<div class="modal show d-block modal-open fade" id="EditStadiumModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Stadium</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="CloseEditStadiumModal">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                
                <div class="modal-body">
                    <form>
                        <input class="d-none" value="customer_nav_link">
                        <ul class="nav nav-tabs" id="addorderTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link @if($add_stadium_tab=='main') active @endif" data-toggle="tab" role="tab" wire:click="$set('add_stadium_tab','main')" aria-controls="customer" aria-selected="true">Stadium Details</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="addorderTabContent">


                            <div class="tab-pane @if($add_stadium_tab=='main') fade show active @endif" role="tabpanel">

                                <div class="form-row customer_row">



                                <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Name En
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Stadium Name En" wire:model.defer="name_en">

                                        </div>
                                        @error('name_en') <span class="error">{{ $message }}</span> @enderror


                                    </div>
                                    

                                    <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Name Ar
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Stadium Name Ar" wire:model.defer="name_ar">

                                        </div>
                                        @error('name_ar') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                                    <div class="col-md-12 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Location
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Enter Location" wire:model.defer="location">

                                        </div>
                                        @error('location') <span class="error">{{ $message }}</span> @enderror


                                    </div>


                                    
                            <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Area
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <select class="form-control" wire:model.defer="area_id">
                                                <option value="">Select Area</option>
                                                @foreach($areas as $area)
                                                <option value="{{$area["id"]}}">{{$area["name"]}}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                        @error('active') <span class="error">{{ $message }}</span> @enderror


                            </div>
                            <div class="col-md-6 mb-3">
                                        <label for="validationDefaultUsername"></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Active
                                                    <span class="astric">*</span>

                                                </span>
                                            </div>
                                            <select class="form-control" wire:model.defer="active">
                                                <option value="1">Active</option>
                                                <option value="0">Disable</option>
                                            </select>

                                        </div>
                                        @error('active') <span class="error">{{ $message }}</span> @enderror


                            </div>



                                                
                    <div class="col-md-6 mb-3 trigger_file_upload" data-id="img_div">
                    <label></label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"> Photo 
                            <span class="astric">*</span>
                            </span>
                        </div>
                        <input type="text" class="form-control" readonly placeholder="Click Here To Upload Photo">

                    </div>



                    @if($old_photo!=null)
                    <a target="_blank" onclick="event.stopPropagation();" href="{{$old_photo}}"> اضغط هنا لتحميل الصورة</a>

                    @endif
                    @error('photo') <span class="error">{{ $message }}</span> @enderror

                    </div>
                    <input type="file" class="form-control d-none" id="img_div" wire:model.defer="photo">


                            

                            
                                  



                            </div>

                            </div>




                            </div>

                    
                            
                   </form>
                </div>
            <div class="modal-footer">

                @if($edit_stadium_tab=="main")
                <button type="button" class="btn btn-light-primary font-weight-bold" wire:click="CloseEditStadiumModal" style="margin-left: auto;">Close</button>

                <button type="button" class="btn btn-primary font-weight-bold" wire:click="SaveEditedStadium()">Save</button>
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
                    <h5 class="text-dark font-weight-bold my-1 mr-5"> Stadiums</h5>
                    <!--end::Page Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
                        <li class="breadcrumb-item text-muted">
                            <a href="" class="text-muted"> Stadiums</a>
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
                        <h3 class="card-label">Stadiums </h3>
                        <span class="label label-primary label-inline mr-2">{{$stadiums["total"]}}</span>
                    </div>
                    <div class="card-toolbar">


                        <a href="#" class="btn btn-primary font-weight-bolder" wire:click="OpenAddStadiumModal">
                            <i class="la la-plus"></i> New Stadium</a>

                    </div>
                </div>
                <div class="card-body">
                    <!--begin: Datatable-->
                    <div wire:ignore>
                        <table class="table stadiums_index_datatable table-separate table-head-custom collapsed centered">
                            <thead>
                                <tr class="navi-item">
                                    <th style="font-size: 15px; font-weight:700"> </th>

                                    <th><input type="checkbox" class="select_all_packages_checkbox" onclick="SelectAllCheckboxes()"> </th>
                                    <th style="font-size: 15px; font-weight:700">Name En</th>
                                    <th style="font-size: 15px; font-weight:700">Name Ar</th>
                                    <th style="font-size: 15px; font-weight:700">Area</th>
                                    <th style="font-size: 15px; font-weight:700">Location</th>
                                    <th style="font-size: 15px; font-weight:700">Photo</th>
                                    <th style="font-size: 15px; font-weight:700">Active</th>
                                    <th style="font-size: 15px; font-weight:700"> Actions </th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>

                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex flex-wrap mr-3">
                            @foreach($stadiums["links"] as $url)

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




                            @push("datatable_scripts") <script src="{{asset('board/assets/js/stadiums_datatable.js')}}?{{\Storage::disk('public')->lastModified('board/assets/js/stadiums_datatable.js')}}"></script>

                                @endpush


                                <script>

                                    document.addEventListener('livewire:load', function() {

                                        stadiums = @this.stadiums;


                                        $('.dataTables_filter input').val(@this.search);

                                        Livewire.on("TableUpdated", arr => {

                                            stadiums = @this.stadiums;

                                            StadiumsDatatable.clear_and_load_data(stadiums, @this.search);


                                        });


                                    });
                                </script>
                        </div>