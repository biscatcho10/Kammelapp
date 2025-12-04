<div id="kt_header" class="header header-fixed noprint">
    <!-- Modal-->
    <span id="GetSpecificOrderByPolicyIdRoute" class="d-none" data-route=""> </span>

    <!--begin::Container-->
    <div class="container-fluid d-flex align-items-stretch justify-content-between">
        <!--begin::Header Menu Wrapper-->
        <div class="header-menu-wrapper header-menu-wrapper-left" id="kt_header_menu_wrapper">
            <!--begin::Header Menu-->

            <!--end::Header Menu-->
        </div>
        <!--end::Header Menu Wrapper-->
        <!--begin::Topbar-->
        <div class="topbar">

            <!--end::Search-->

            <!--begin::Notifications-->
            <!--end::Notifications-->

            <!--begin::Quick Actions-->
            <div class="dropdown d-none">
                <!--begin::Toggle-->
                <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
                    <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1">
                        <span class="svg-icon svg-icon-xl svg-icon-primary">
                            <!--begin::Svg Icon | path:assets/media/svg/icons/Media/Equalizer.svg-->
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <rect fill="#000000" opacity="0.3" x="13" y="4" width="3" height="16" rx="1.5" />
                                    <rect fill="#000000" x="8" y="9" width="3" height="11" rx="1.5" />
                                    <rect fill="#000000" x="18" y="11" width="3" height="9" rx="1.5" />
                                    <rect fill="#000000" x="3" y="13" width="3" height="7" rx="1.5" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                    </div>
                </div>
                <!--end::Toggle-->
                <!--begin::Dropdown-->
                <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg">
                    <!--begin:Header-->
                    <div class="d-flex flex-column flex-center py-10 bgi-size-cover bgi-no-repeat rounded-top" style="">
                        <h4 class="text-white font-weight-bold"></h4>
                        <span class="btn btn-success btn-sm font-weight-bold font-size-sm mt-2">
                            <iframe width="560" height="315" src="https://www.youtube.com/embed/Y--m70brO04" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </span>
                    </div>
                    <!--end:Header-->
                    <!--begin:Nav-->
                    <div class="row row-paddingless">
                        <!--begin:Item-->
                        <!--end:Item-->
                    </div>
                    <!--end:Nav-->
                </div>
                <!--end::Dropdown-->
            </div>
            <!--end::Quick Actions-->

            <!--end::Chat-->
            <!--begin::Languages-->
            <div class="dropdown d-none">
                <!--begin::Toggle-->
                <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
                    <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1">
                        <i class="flaticon-users-1" style="color:#3699FF"></i>
                    </div>
                </div>
                <!--end::Toggle-->
                <!--begin::Dropdown-->
                <div class="dropdown-menu p-0 m-0 dropdown-menu-anim-up dropdown-menu-sm dropdown-menu-right">
                    <!--begin::Nav-->
                    <ul class="navi navi-hover py-4">


                        <li class="navi-item active">
                            <a href="" class="navi-link">

                                <span class="navi-text"></span>
                            </a>
                        </li>


                    </ul>
                    <!--end::Nav-->
                </div>
                <!--end::Dropdown-->
            </div>
            <!--end::Languages-->
            <!--begin::User-->
            <div class="topbar-item">
                    
                @if(Config("lang")=="ar")

                <span class="text-muted font-weight-bold font-size-base d-none d-md-inline mr-1">
                    <a href="{{route('matches.index',['lang'=>'en'])}}">En</a>
                </span>


                @else


                <span class="text-muted font-weight-bold font-size-base d-none d-md-inline mr-1">
                    <a href="{{route('matches.index',['lang'=>'ar'])}}">Ar</a>
                </span>
                @endif
                <div class="btn btn-icon btn-icon-mobile w-auto btn-clean d-flex align-items-center btn-lg px-2" id="kt_quick_user_toggle">
              
                @if(Config("lang")=="ar")
                    <span class="text-muted font-weight-bold font-size-base d-none d-md-inline mr-1">مرحبا ,</span>
                @else 
                    <span class="text-muted font-weight-bold font-size-base d-none d-md-inline mr-1">Hello,</span>
                @endif
                    <span class="text-dark-50 font-weight-bolder font-size-base d-none d-md-inline mr-3"> {{App\Models\User::find(Auth::id())->name}}</span>
                </div>
            </div>
            <!--end::User-->
        </div>
        <!--end::Topbar-->
    </div>
    <!--end::Container-->
</div>