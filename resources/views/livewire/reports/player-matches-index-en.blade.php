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












<div class="content d-flex flex-column flex-column-fluid" id="kt_content">


    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-1">
                <!--begin::Page Heading-->
                <div class="d-flex align-items-baseline flex-wrap mr-5">
                    <!--begin::Page Title-->
                    <h5 class="text-dark font-weight-bold my-1 mr-5"> Reports</h5>
                    <!--end::Page Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
                        <li class="breadcrumb-item text-muted">
                            <a href="" class="text-muted"> Player Matches Report</a>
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
            <div class="alert alert-custom alert-white alert-shadow gutter-b " role="alert">

                <div class="card card-custom" style="width: 100%">

                    
                    <div class="form-group row">



                        <div class="col-md-6 mb-3">
                                <label for="validationDefaultUsername"></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">From Date
                                            <span class="astric">*</span>
                                        </span>
                                    </div>
                                    <input type="date" class="form-control" placeholder="Select Date" wire:model.defer="from_date">
                                </div>

                         </div>


                         
                        <div class="col-md-6 mb-3">

                            <label for="validationDefaultUsername"></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">To Date
                                            <span class="astric">*</span>

                                        </span>
                                    </div>
                                    <input type="date" class="form-control" placeholder="Select Date" wire:model.defer="to_date">
                                </div>

                         </div>


                                                                           
                        <div class="col-md-6 mb-3">

                            <label for="validationDefaultUsername"></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">City
                                            <span class="astric">*</span>
                                        </span>
                                    </div>
                                    <select  class="form-control selectpicker" multiple data-live-search="true" data-size="5"  wire:model.defer="city_id">

                                    <option value=""></option>
                                    @foreach($cities as $city)
                                    <option value="{{$city['id']}}">{{$city['name']}}</option>
                                    @endforeach
                                    </select>
                                </div>

                            </div>


                                                  
                        <div class="col-md-6 mb-3">

                            <label for="validationDefaultUsername"></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Area
                                            <span class="astric">*</span>

                                        </span>
                                    </div>
                                    <select  class="form-control selectpicker" multiple data-live-search="true" data-size="5"  wire:model.defer="area_id">

                                      <option value=""></option>
                                      @foreach($areas as $area)
                                      <option value="{{$area['id']}}">{{$area['name']}}</option>
                                      @endforeach
                                    </select>
                                </div>

                        </div>


                            

                                                                          
                        <div class="col-md-6 mb-3">

                            <label for="validationDefaultUsername"></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Stadium
                                            <span class="astric">*</span>

                                        </span>
                                    </div>
                                    <select  class="form-control selectpicker" multiple data-live-search="true" data-size="5"  wire:model.defer="stadium_id">

                                      <option value=""></option>
                                      @foreach($stadiums as $stadium)
                                      <option value="{{$stadium['id']}}">{{$stadium['name']}}</option>
                                      @endforeach
                                    </select>
                                </div>

                        </div>


                            


              

    
                    </div>
                    
                    
                    <div class="form-group row">


                            

                        <div class="col-md-6 mb-3">
                                <label for="validationDefaultUsername"></label>
                                <div class="input-group">

                                <button class="btn btn-primary advanced_search_button" wire:click="Filter">
                                <i class="icon-xl fas fa-search">
                                  
                                </i>
                                <span class="advanced_search_button_span">
                                        Search
                                    </span>
                            </button>
                                </div>


                            </div>


    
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
                        <h3 class="card-label">Player Matches </h3>
                        <span class="label label-primary label-inline mr-2">{{$players["total"]}}</span>
                    </div>
                  
                </div>
                <div class="card-body">
                <div class="mb-7">
	<div class="row align-items-center">
		<div class="col-lg-9 col-xl-8">
			<div class="row align-items-center">
				<div class="col-md-4 my-2 my-md-0">
					<div class="input-icon">
						<input type="text" class="form-control" placeholder="Search...." id="kt_datatable_search_query">
						<span><i class="flaticon2-search-1 text-muted"></i></span>
					</div>
				</div>

                			</div>
		</div>
	
	</div>
</div>
                    <!--begin: Datatable-->
                    <div wire:ignore>
                        <div class="table player_matches_index_datatable table-separate table-hover table-head-custom collapsed centered">


                        </div>

                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex flex-wrap mr-3">
                            @foreach($players["links"] as $url)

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
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>


    
    @push("datatable_scripts") 
    
      <script src="{{asset('board/assets/js/player_matches_datatable_en.js')}}?{{\Storage::disk('public')->lastModified('board/assets/js/player_matches_datatable_en.js')}}"></script>

    @endpush


    <script>

document.addEventListener('livewire:load', function() {

    players = @this.players;


$('.dataTables_filter input').val(@this.search);

Livewire.on("TableUpdated", arr => {

    players = @this.players;


    PlayerMatchesDatatable.clear_and_load_data(players, @this.search);



});
});

    </script>


</div>