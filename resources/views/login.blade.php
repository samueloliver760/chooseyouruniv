@extends('layouts.authenticate')
@section('title', 'Login')
@section('content')
    <style>
        .login-box-body {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); !important;
            background: rgba(255, 255, 255, 0.8);
            
        }
        
        .form-control {
            font-size: 15px;
            padding: 15px;
        }

        h3 {
            font-weight: bold;
        }

        a {
            color: black;
            
        }

        a:hover {
            text-decoration: none;
            color: blue;
        }

        .input-lg {
            border-radius: 7px;
        }

        .text {
            border: 2px solid black;
            border-radius: 7px;
            display: flex;
            align-items: center;
            background: white;
        }

        .change_lang {
           text-align: right;
        }

        select {
            width: 170px;
            font-size: 15px;
            padding: 5px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .btn {
            height: 50px;
            background: red;
            border-radius: 7px;
            color: white;
            font-weight: bold;
        }

        h3 {
            text-align: left;
        }

        element.style {
            margin-bottom: 5px;
            margin-top: 5px;
        }

    </style>
    <div class="row">
        <div class="col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2 col-lg-8 col-lg-offset-2">
                <div class="card-pf login-box-body">
                    <header class="login-pf-header text-center">
                        @if(session('language_switched')) 
                            <p hidden><span class="language">{{ session('language_switched' == 'en' ? 'English' :'Indonesia') }}</span></p>
                        @endif
                        <form action="{{ route('language.switch') }}" method="POST" class="inline-block" style="text-align: right;" id="form_bahasa">
                            @csrf
                            <select name="language" onchange="this.form.submit()" class="p-2 rounded bg-gray-100 text-gray-800">
                                <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                                <option value="id" {{ app()->getLocale() === 'id' ? 'selected' : '' }}>Indonesia</option>
                            </select>
                        </form>
                        <div class="text-center" style="margin-top: 5px; margin-bottom: 5px">
                            <img width="120" src="{{ asset('images/logo_tm.png') }}" alt=" logo"/>
                        </div>
                        <h2 style="font-size: 30px;"><strong>{{ __('message.login')}} </strong></h2>
                        @if ($errors->any())
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    icon: 'error',
                                    title:  `{{ __('message.validation_error') }}`,
                                    html: `
                                        <div style="text-align: center;">
                                            {!! implode('', $errors->all(':message <br>')) !!}
                                        </div>
                                    `
                                });
                            });
                            </script>
                        @endif
                    </header>
    
                    <form method="POST" action="">    
                        @csrf
                        <div class="form-group">
                            <label for="email" class="sr-only">Email</label>
                            <h3>{{ __('message.email') }}</h3>
                            <div class="text">
                                <input type="text"  name="user_email" id="user_email" class="form-control input-lg" placeholder="{{__('message.email')}}" autocomplete="off" autofocus>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="user_password" class="sr-only">Password</label>
                            <h3>{{ __('message.password') }}</h3>
                            <div class="text">
                                <input type="password" name="user_password" id="user_password" class="form-control input-lg" placeholder="{{ __('message.password') }}" style="border: none;">
                                <i class="fa fa-eye" id= "eyeicon" style="font-size: 25px;margin: 5px;"></i>
                            </div>
                        </div>
    
                        <div class="form-group" style="text-align: right; margin-bottom:25px;">
                            <a href="/reset-request" style="font-size: 15px;">{{__('message.forget_password') }}</a>
                        </div>
    
                        <div class="form-group">
                            <button type="submit" class="btn btn-block btn-lg"id="btn_login"><strong>{{__('message.login') }}</strong></button>
                        </div>
                    </form>
                </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        let eyeicon = document.getElementById("eyeicon");
        let password = document.getElementById("user_password");
        eyeicon.onclick = function() {
            if(password.type == "password") {
                password.type = "text";
                eyeicon.className = "fa fa-eye-slash"
            }

            else {
                password.type = "password";
                eyeicon.className = "fa fa-eye"
            }
        }

    </script>
@endsection
