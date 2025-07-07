<!DOCTYPE html>
<html lang="en" class="layout-pf layout-pf-fixed"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    
    <link rel="icon" href="{{ asset('images/logo_tm.png') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/all.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.id.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.17/index.global.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=star" /></head>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/@patternfly/patternfly/patternfly.css" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>   
<style>
        .backgroundBody {
            background-color: #f5f5f5;
        }

        html {
            height: 100%
        }

        body {
            position: relative;
            padding-bottom: 6rem;
        }

        .footer {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            padding: 1rem;
            background-color: #ffffff;
            text-align: left;
        }

        .swal12-popup {
            font-size: 1.6rem !important;
        }

        .btn-ml {
            margin-left: 10px;
        }

        a {
            color: white;
        }

        .fc-col-header-cell {
            background-color: #f0f0f0;  
            color: #333333;             
            font-weight: bold;
        }

        .fc-col-header-cell-cushion {
            padding: 10px;
            font-size: 14px;
            color: black;
        }

        .fc .fc-timegrid-slot {
            height: 35px !important;
        }

        .fc-v-event .fc-event-title {
            font-size: 15px;
        }

        .fc-timegrid-event .fc-event-time {
            font-size: 10px;
        }

        .fc .fc-col-header-cell-cushion {
            text-decoration: none;
        }

        hr {
            border: 1px solid black;
            margin: 0;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff; 
            background-clip: border-box;
            border: 1px solid rgba(0, 0, 0, .125);
            border-radius: .25rem;
            margin: 15px 0;
        }
        .card-header {
            padding: .75rem 1.25rem;
            margin-bottom: 0;
            background-color: rgba(0, 0, 0, .03);
            border-bottom: 1px solid rgba(0, 0, 0, .125);
            display: flex;
        }

        .card-header:first-child {
            border-radius: calc(.25rem - 1px) calc(.25rem - 1px) 0 0;
        }

        .card-body {
            flex: 1 1 auto;
            padding: 1.25rem;
        }

        .card-title {
            margin-bottom: .75rem;
        }

        h5 {
            font-size: 1.25rem;
        }

        p {
            margin-top: 0;
            margin-bottom: 1rem;
        }

        .action {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 20px;

            a {
                border-radius: 3px;
                padding: 5px;
            }
        }

        .detail {
            span {
                margin-left: 10px;
                padding: 6px;
            }
        }

        .datepicker-dropdown {
            z-index: 9999 !important;
        }

        .parent-container-class {
            position: relative;
            overflow: visible !important;
            border: 2px solid red;
        }

        .material-symbols-outlined {
            font-variation-settings:
            'FILL' 1,
            'wght' 400,
            'GRAD' 0,
            'opsz' 48
        }
        .pf-v6-c-progress-stepper__step-icon {
            width: 30px !important;
            height: 30px !important;
            font-size: 20px !important;
        }

        .pf-v6-c-progress-stepper {
            text-align: center;
        }
     </style>
    @yield('style')
</head>

<body class="backgroundBody">
    <nav class="navbar navbar-pf-vertical">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle">
                <span class="sr-only"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a href="/" class="navbar-brand">
                <h2 style="margin-top: 4px; margin-bottom: 0px"><b>ChooseYourUniv</b></h2>
            </a>
        </div>
        <nav class="collapse navbar-collapse">
            <ul class="nav navbar-nav navbar-right navbar-iconic" min-width: 450px;">
            <li class="dropdown">
                <a class="dropdown-toggle nav-item-iconic" id="dropdownMenu2" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="true">
                    <i class="fa fa-language" aria-hidden="true" style="font-size: 15px;"></i>
                    <span class="dropdown-title">
                        {{ __('navsidebar.lang') }}
                        <b class="caret"></b>
                    </span>
                </a> 
                <ul class="dropdown-menu">
                    @if(session('language_switched')) 
                        <li hidden>
                            <span class="language">{{ session('language_switched' == 'en' ? 'English' :'Indonesia') }}</span>          
                        </li>                      
                    @endif
                    <li>
                        <a href="{{ route('language.switch', ['language' => 'en']) }}" onclick="event.preventDefault(); document.getElementById('lang-en-form').submit()">
                            English
                        </a>
                        <form id="lang-en-form"  action="{{ route('language.switch') }}" method="POST" style="display: none;">
                            @csrf
                            <input type="hidden" name="language" value="en">
                        </form>
                    </li>

                    <li>
                        <a href="{{ route('language.switch', ['language' => 'id']) }}" onclick="event.preventDefault(); document.getElementById('lang-id-form').submit()">
                            Indonesia
                        </a>
                        <form id="lang-id-form"  action="{{ route('language.switch') }}" method="POST" style="display: none;">
                            @csrf
                            <input type="hidden" name="language" value="id">
                        </form>
                    </li>
                </ul>
            </li>
            <li class="dropdown">
                <a class="dropdown-toggle nav-item-iconic" id="dropdownMenu2" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="true">
                    <span title="Username" class="pficon pficon-user"></span>
                    <span class="dropdown-title">
                        {{ Auth::user()->user_name }} - {{ Auth::user()->role->role_display }}
                    </span>
                </a>
            </li>

            <li>
                <a href="#" class="nav-item-iconic d-flex align-items-center text-white"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa fa-sign-out" aria-hidden="true" style="font-size: 15px;"></i>
                    <span class="ml-2" style="font-size: 15px;">{{ __('navsidebar.logout') }}</span>
                </a>
            
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
            </ul>
        </nav>
    </nav>

    <div class="nav-pf-vertical nav-pf-vertical-with-sub-menus">
        @include('layouts.sidebar.menu')
    </div>

    <div class="container-fluid container-pf-nav-pf-vertical hide-nav-pf">
        @yield('content')
    </div>

    {{-- <div class="footer container-fluid container-pf-nav-pf-vertical hide-nav-pf">
        <div class="row row-cards-pf">
            <div class="col-md-6">
                <strong>Copyright &copy; 2025. <a href="#">SMAK Trimulia</a>.</strong>
            </div>
            <div class="col-md-6 text-right hidden-xs hidden-sm">
                Version <strong>{{ config('example.app_version') }}</strong>
            </div>
        </div>
    </div> --}}

    <script src="{{ asset('js/patternfly.js') }}"></script>
    <script>
        $(document).ready(function () {
            $().setupVerticalNavigation(true);
        });
    @if(session('success'))
        <div>Flash is working: {{ session('success') }}</div>
        toastr.success('{{ session('success') }}')
    @endif

    </script>
    
    @yield('script')
</body>
</html>