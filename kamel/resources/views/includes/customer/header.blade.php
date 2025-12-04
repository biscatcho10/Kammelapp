<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="home_route" content="{{route('customer.home')}}">

    <title>WESAL</title>
    <link href="{{asset(session()->get('lang','en').'_assets'.'/fontawesome/css/fontawesome.css')}}" rel="stylesheet">
    <link href="{{asset(session()->get('lang','en').'_assets'.'/fontawesome/css/brands.css')}}" rel="stylesheet">
    <link href="{{asset(session()->get('lang','en').'_assets'.'/fontawesome/css/solid.css')}}" rel="stylesheet">
    <link href="{{asset(session()->get('lang','ar').'_assets'.'/fontawesome/css/regular.css')}}" rel="stylesheet">


    <link rel="stylesheet" href="{{asset(session()->get('lang','en').'_assets'.'/css/bootstrap.css')}}">
    <link rel="stylesheet" href="{{asset(session()->get('lang','en').'_assets'.'/css/style.css')}}?{{\Storage::disk('public')->lastModified(session()->get('lang','en').'_assets'.'/css/style.css')}}">
    <link rel="stylesheet" href="{{asset(session()->get('lang','en').'_assets'.'/js/powerful-calendar/style.css')}}">
    <link rel="stylesheet" href="{{asset(session()->get('lang','en').'_assets'.'/js/powerful-calendar/theme.css')}}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.18/dist/css/bootstrap-select.min.css">

    @livewireStyles

    <style>


        .navbar-toggler:focus{
            outline: none;
        }

        .navbar-dark .navbar-toggler-icon {
          background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(243, 193, 66)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E") !important;
        }

        .media-body{
            padding-left: 15px;
        }
        .media-body.ar{
            padding-right: 15px;
        }
        .active_bottom{
            border-bottom: 2px solid #fff;
        }
        .error{
            color:red;
            font-size: 13px;
        }
        
        .btn.dropdown-toggle.btn-light{

            background-color: white;
            border-color: #ced4da;

        }
        .bootstrap-select{
            width: 100% !important;
            margin-bottom: 22px !important;

        }
        .filter-option-inner-inner{
            color: #71757d;
        }
        .dropdown-item:hover, .dropdown-item:focus {
            background-color: #bbb6b6;
        }

        
        .ribbon-wrapper {
            width: 105px;
            height: 100px;
            overflow: hidden;
            position: absolute;
            top: -1px;
            left: -1px;
            .ribbon {
                font: bold 15px sans-serif;
                color: #333;
                text-align: center;
                -webkit-transform: rotate(-45deg);
                -moz-transform: rotate(-45deg);
                -ms-transform: rotate(-45deg);
                -o-transform: rotate(-45deg);
                position: relative;
                padding: 7px 0;
                top: 22px;
                left: -52px;
                width: 180px;
                background-color: #ebb134;
                color: #fff;
            }
        }

    </style>

</head>