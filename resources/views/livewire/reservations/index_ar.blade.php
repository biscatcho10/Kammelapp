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
    <div class="modal fade DeleteReservationModal" tabindex="-1" role="dialog" wire:ignore>
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-body">


                    <div class="alert alert-custom alert-outline-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text" style="font-size: 25px">هل تريد حذف الحجز ؟</div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">لا</button>
                    <button type="button" data-livewire-event-name="DeleteReservation" onclick="ConfirmDelete(event)" data-id="" class="btn btn-primary font-weight-bold confirm_delete">نعم</button>
                </div>

            </div>
        </div>
    </div>









<div class="content d-flex flex-column flex-column-fluid" id="kt_content">


    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-1">
                <!--begin::Page Heading-->
                <div class="d-flex align-items-baseline flex-wrap mr-5">
                    <!--begin::Page Title-->
                    <h5 class="text-dark font-weight-bold my-1 mr-5"> ادارة الحجوزات</h5>
                    <!--end::Page Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
                        <li class="breadcrumb-item text-muted">
                            <a href="" class="text-muted"> الحجوزات</a>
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
                        <h3 class="card-label">حجز </h3>
                        <span class="label label-primary label-inline mr-2">{{$reservations["total"]}}</span>
                    </div>
                    <div class="card-toolbar">



                    </div>
                </div>
                <div class="card-body">
                    <!--begin: Datatable-->
                    <div wire:ignore>
                        <table class="table reservations_index_datatable table-separate table-head-custom collapsed centered">
                            <thead>
                                <tr class="navi-item">
                                    <th style="font-size: 15px; font-weight:700"> </th>

                                    <th><input type="checkbox" class="select_all_packages_checkbox" onclick="SelectAllCheckboxes()"> </th>
                                    <th style="font-size: 15px; font-weight:700">اسم اللاعب</th>
                                    <th style="font-size: 15px; font-weight:700">رقم الهاتف</th>
                                    <th style="font-size: 15px; font-weight:700">تاريخ المبارة</th>
                                    <th style="font-size: 15px; font-weight:700">توقيت المباراة</th>
                                    <th style="font-size: 15px; font-weight:700">الملعب</th>
                                    <th style="font-size: 15px; font-weight:700">الحكم</th>
                                    <th style="font-size: 15px; font-weight:700">رقم الحجز</th>                                    
                                    <th style="font-size: 15px; font-weight:700">حالة الحجز</th>
                                    <th style="font-size: 15px; font-weight:700">الكوبون</th>

                                </tr>
                            </thead>
                            <tbody>

                            </tbody>

                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex flex-wrap mr-3">
                            @foreach($reservations["links"] as $url)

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




                            @push("datatable_scripts") <script src="{{asset('board/assets/js/reservations_datatable.js')}}?{{\Storage::disk('public')->lastModified('board/assets/js/reservations_datatable.js')}}"></script>

                                @endpush


                                <script>

                                    document.addEventListener('livewire:load', function() {

                                        reservations = @this.reservations;


                                        $('.dataTables_filter input').val(@this.search);

                                        Livewire.on("TableUpdated", arr => {

                                            reservations = @this.reservations;

                                            ReservationsDatatable.clear_and_load_data(reservations, @this.search);


                                        });


                                    });
                                </script>
                        </div>