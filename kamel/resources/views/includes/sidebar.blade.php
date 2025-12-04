<div class="aside aside-left aside-fixed d-flex flex-column flex-row-auto noprint" id="kt_aside">
    <!--begin::Brand-->
    <div class="brand flex-column-auto" id="kt_brand">
        <!--begin::Logo-->
        <a href="" class="brand-logo">
            <img alt="Logo" src="{{asset("board/assets/media/logos/logo-150.png")}}" />
        </a>
        <!--end::Logo-->
        <!--begin::Toggle-->
        <button class="brand-toggle btn btn-sm px-0" id="kt_aside_toggle">
            <span class="svg-icon svg-icon svg-icon-xl">
                <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-left.svg-->
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <polygon points="0 0 24 0 24 24 0 24" />
                        <path d="M5.29288961,6.70710318 C4.90236532,6.31657888 4.90236532,5.68341391 5.29288961,5.29288961 C5.68341391,4.90236532 6.31657888,4.90236532 6.70710318,5.29288961 L12.7071032,11.2928896 C13.0856821,11.6714686 13.0989277,12.281055 12.7371505,12.675721 L7.23715054,18.675721 C6.86395813,19.08284 6.23139076,19.1103429 5.82427177,18.7371505 C5.41715278,18.3639581 5.38964985,17.7313908 5.76284226,17.3242718 L10.6158586,12.0300721 L5.29288961,6.70710318 Z" fill="#000000" fill-rule="nonzero" transform="translate(8.999997, 11.999999) scale(-1, 1) translate(-8.999997, -11.999999)" />
                        <path d="M10.7071009,15.7071068 C10.3165766,16.0976311 9.68341162,16.0976311 9.29288733,15.7071068 C8.90236304,15.3165825 8.90236304,14.6834175 9.29288733,14.2928932 L15.2928873,8.29289322 C15.6714663,7.91431428 16.2810527,7.90106866 16.6757187,8.26284586 L22.6757187,13.7628459 C23.0828377,14.1360383 23.1103407,14.7686056 22.7371482,15.1757246 C22.3639558,15.5828436 21.7313885,15.6103465 21.3242695,15.2371541 L16.0300699,10.3841378 L10.7071009,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(15.999997, 11.999999) scale(-1, 1) rotate(-270.000000) translate(-15.999997, -11.999999)" />
                    </g>
                </svg>
                <!--end::Svg Icon-->
            </span>
        </button>
        <!--end::Toolbar-->
    </div>
    <!--end::Brand-->
    <!--begin::Aside Menu-->
    <div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">
        <!--begin::Menu Container-->
        <div id="kt_aside_menu" class="aside-menu my-4" data-menu-vertical="1" data-menu-scroll="1" data-menu-dropdown-timeout="500">
            <!--begin::Menu Nav-->

            <ul class="menu-nav">



                @if(Auth::user()->type=="Regulator")

                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('regulator_matches.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="fas fa-futbol sidebar_icon icon-xl"></i></span>
                        </span>
                        <span class="menu-text">
                            
                            @if(Config('lang')=='en')
                            Matches
                            @else
                            المباريات
                            @endif 
                        </span>
                    </a>
                </li>

                

                <li class="menu-item" aria-haspopup="true">
                        <a href="{{route('regulator_reservations.index')}}" class="menu-link">
                            <span class="svg-icon menu-icon">
                            <span><i class="far fa-calendar-alt sidebar_icon icon-xl"></i></span>
                            </span>
                            <span class="menu-text">

                            
                            @if(Config('lang')=='en')
                            Reservations
                            @else
                            الحجوزات
                            @endif 
                            </span>
                        </a>
                </li>
                
                @else


                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('cities.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="la la-map-o icon-xl"></i></span>
                        </span>
                        <span class="menu-text">
                            
                            @if(Config('lang')=='en')
                            Cities
                            @else
                            المدن
                            @endif 
                        </span>
                    </a>
                </li>

                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('areas.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="fas fa-map-marker-alt icon-xl"></i></span>
                        </span>
                        <span class="menu-text">

                        
                            @if(Config('lang')=='en')
                            Areas
                            @else
                            الاحياء
                            @endif 
                        </span>
                    </a>
                </li>

                
                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('stadiums.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="fas fa-solar-panel sidebar_icon icon-xl"></i></span>
                        </span>
                        <span class="menu-text">

                            @if(Config('lang')=='en')
                            Stadiums
                            @else
                            الملاعب
                            @endif 
                        </span>
                    </a>
                </li>


                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('regulators.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="fas fa-user-shield sidebar_icon icon-xl"></i></span>
                        </span>
                        <span class="menu-text">
                            @if(Config('lang')=='en')
                            Regulators
                            @else
                            الحكام
                            @endif 
                        </span>
                    </a>
                </li>


                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('matches.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="fas fa-futbol sidebar_icon icon-xl"></i></span>
                        </span>
                        <span class="menu-text">

                        
                        
                        @if(Config('lang')=='en')
                        Matches
                        @else
                        مباريات
                        @endif 
                        </span>
                    </a>
                </li>

                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('users.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="fas fa-user icon-xl"></i></span>
                        </span>
                        <span class="menu-text">

                        
                        @if(Config('lang')=='en')
                        Admins
                        @else
                        ادمن
                        @endif 
                        </span>
                    </a>
                </li>

                

               <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('managers.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="fas fa-user icon-xl"></i></span>
                        </span>
                        <span class="menu-text">
                        @if(Config('lang')=='en')
                        Managers
                        @else
                        مديرين
                        @endif 
                        </span>
                    </a>
                </li>



                <li class="menu-item" aria-haspopup="true">
                        <a href="{{route('reservations.index')}}" class="menu-link">
                            <span class="svg-icon menu-icon">
                            <span><i class="far fa-calendar-alt sidebar_icon icon-xl"></i></span>
                            </span>
                            <span class="menu-text">

                            @if(Config('lang')=='en')
                            Reservations
                            @else
                            الحجوزات
                            @endif 
                            </span>
                        </a>
                </li>
              

            
                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('players.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                            <span><i class="fas fa-users icon-xl"></i></span>
                        </span>
                        <span class="menu-text">

                        @if(Config('lang')=='en')
                         Players
                        @else
                        اللاعبين
                        @endif 
                        </span>
                    </a>
                </li>

                
                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('best_players.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                            <span><i class="la la-star icon-xl"></i></span>
                        </span>
                        <span class="menu-text">

                        @if(Config('lang')=='en')
                        Best Players
                        @else
                        افضل اللاعبين
                        @endif 
                        </span>
                    </a>
                </li>



                

                





                <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('coupons.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="flaticon2-percentage sidebar_icon icon-xl"></i></span>
                        </span>
                        <span class="menu-text">

                        @if(Config('lang')=='en')
                        Coupons
                        @else
                        كوبونات
                        @endif 
                        </span>
                    </a>
                </li>



                
               <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('banners.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="fa fa-photo-video icon-xl"></i></span>
                        </span>
                        <span class="menu-text">

                        @if(Config('lang')=='en')
                        Banners
                        @else
                        البانرات
                        @endif 
                        </span>
                    </a>
                </li>

                
               <li class="menu-item" aria-haspopup="true">
                    <a href="{{route('mobile_info.index')}}" class="menu-link">
                        <span class="svg-icon menu-icon">
                        <span><i class="la la-mobile-phone icon-xl"></i></span>
                        </span>
                        <span class="menu-text">

                            
                        @if(Config('lang')=='en')
                        Mobile App
                        @else
                        تطبيق الموبايل
                        @endif 
                        
                        </span>
                    </a>
                </li>


                @endif

                
                <li class="menu-item" aria-haspopup="true">
                                <a href="{{route('notifications.index')}}" class="menu-link">
                                    <span class="svg-icon menu-icon">
                                        <span><i class="fas fa-bell icon-lg"></i></span>
                                    </span>
                                    <span class="menu-text" style="font-size: 18px;">
                                        @if(Config('lang')=='en')
                                        Notifications
                                        @else
                                        التنبيهات
                                        @endif 
                                    </span>
                                </a>
                            </li>


                <li class="menu-item menu-item-submenu" aria-haspopup="true" data-menu-toggle="hover">
                    <a href="javascript:;" class="menu-link menu-toggle">
                        <span class="svg-icon menu-icon">
                            <span><i class="flaticon2-line-chart icon-lg"></i></span>
                            
                        </span>
                        <span class="menu-text" style="font-size: 20px;">
                            
                        @if(Config('lang')=='en')
                        Reports
                        @else
                        التقارير
                        @endif 

                        </span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="menu-submenu" kt-hidden-height="120" style="display: none; overflow: hidden;">
                        <i class="menu-arrow"></i>
                        <ul class="menu-subnav">


                            <li class="menu-item" aria-haspopup="true">

                                <a href="{{route('reports.player_matches')}}" class="menu-link">
                                    <span class="svg-icon menu-icon">
                                        <span><i class="fas fa-user-friends icon-lg"></i></span>
                                    </span>
                                    <span class="menu-text" style="font-size: 18px;">

                                        @if(Config('lang')=='en')
                                        Players
                                        @else
                                        اللاعبين
                                        @endif 
                                
                                    </span>
                                </a>

                            </li>

                            <li class="menu-item" aria-haspopup="true">
                                <a href="{{route('reports.cities')}}" class="menu-link">
                                    <span class="svg-icon menu-icon">
                                        <span><i class="la la-map-o icon-lg"></i></span>
                                    </span>
                                    <span class="menu-text" style="font-size: 18px;">
                                        
                                
                                        @if(Config('lang')=='en')
                                        Cities
                                        @else
                                        المدن
                                        @endif 
                                
                                   </span>
                                </a>
                            </li>


                            <li class="menu-item" aria-haspopup="true">
                                <a href="{{route('reports.regulators')}}" class="menu-link">
                                    <span class="svg-icon menu-icon">
                                        <span><i class="fas fa-user-shield icon-lg"></i></span>
                                    </span>
                                    <span class="menu-text" style="font-size: 18px;">
                                    
                                        @if(Config('lang')=='en')
                                        Regulators
                                        @else
                                        الحكام
                                        @endif 
                                    </span>
                                </a>
                            </li>


                            
                            <li class="menu-item" aria-haspopup="true">
                                <a href="{{route('reports.stadiums')}}" class="menu-link">
                                    <span class="svg-icon menu-icon">
                                        <span><i class="fas fa-solar-panel icon-lg"></i></span>
                                    </span>
                                    <span class="menu-text" style="font-size: 18px;">
                                        @if(Config('lang')=='en')
                                        Stadiums
                                        @else
                                        الملاعب
                                        @endif 
                                    </span>
                                </a>
                            </li>




                        </ul>
                    </div>
                </li>



                







            </ul>
            <!--end::Menu Nav-->
        </div>
        <!--end::Menu Container-->
    </div>
    <!--end::Aside Menu-->
</div>