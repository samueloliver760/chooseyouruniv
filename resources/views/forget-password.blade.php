@extends('layouts.authenticate')
@section('title', 'Forget password')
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

    #btn_confirm_pass {
        height: 50px;
        background: red;
        border-radius: 7px;
        color: white;
        font-weight: bold;
    }

</style>
<div class="row">
    <div class="col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2 col-lg-8 col-lg-offset-2">
            <div class="card-pf login-box-body">
                <header class="login-pf-header text-center">
                    @if(session('language_switched')) 
                        <p hidden><span class="language">{{ session('language_switched' == 'en' ? 'English' :'Indonesia') }}</span></p>
                    @endif
                    {{-- <form action="{{ route('language.switch') }}" method="POST" class="inline-block" style="text-align: right;" id="form_bahasa">
                        @csrf
                        <select name="language" onchange="this.form.submit()" class="p-2 rounded bg-gray-100 text-gray-800">
                            <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                            <option value="id" {{ app()->getLocale() === 'id' ? 'selected' : '' }}>Indonesia</option>
                        </select>
                    </form>
                     --}}
                    <h2 style="font-size: 30px;"><strong>{{ __('message.reset_password') }}</strong></h2>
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
                    {{-- @if($errors -> any()) 
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $item)
                                <li>
                                    {{ $item }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif --}}
                </header>

                <form method="POST" action="{{ route('password.update') }}">    
                    @csrf
                    <input type="hidden" name="token" value="{{ request()->token }}">
                    <div class="form-group">
                        <label for="email" class="sr-only">Email</label>
                        <h3>{{ __('message.email') }}</h3>
                        <div class="text">
                            <input type="text" name="user_email" id="user_email" class="form-control input-lg" value="{{ request()->email }}" readonly >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="sr-only">NewPass</label>
                        <h3>{{ __('message.new_password') }}</h3>
                        <div class="text">
                            <input type="password" name="password" id="user_newpass" class="form-control input-lg" placeholder="{{ __('message.new_password') }}" style="border: none;" autofocus>
                            <i class="fa fa-eye" id= "eyeicon_new" style="font-size: 25px;margin: 5px;"></i>
                        </div>
                    </div>

                    
                    <div class="form-group">
                        <label for="password" class="sr-only">NewPass</label>
                        <h3>{{ __('message.confirm_new_password') }}</h3>
                        <div class="text" style="margin-bottom: 30px;">
                            <input type="password" name="password_confirmation" id="user_confirmpass" class="form-control input-lg" placeholder="{{ __('message.confirm_new_password') }}" style="border: none;">
                            <i class="fa fa-eye" id= "eyeicon_confirm" style="font-size: 25px;margin: 5px;"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-block btn-lg"id="btn_confirm_pass"><strong>{{__('message.confirm_new_password') }}</strong></button>
                    </div>

                </form>
            </div>
    </div>
</div>
@endsection
@section('script')
    <script>
        let eyeicon_new = document.getElementById("eyeicon_new");
        let eyeicon_confirm = document.getElementById("eyeicon_confirm");
        let new_pass = document.getElementById("user_newpass");
        let confirmpass = document.getElementById("user_confirmpass");

        eyeicon_new.onclick = function() {
            if(new_pass.type == "password") {
                new_pass.type = "text";
                eyeicon_new.className = "fa fa-eye-slash"
            }

            else {
                new_pass.type = "password";
                eyeicon_new.className = "fa fa-eye"
            }
        }

        eyeicon_confirm.onclick = function() {
            if(confirmpass.type == "password") {
                confirmpass.type = "text";
                eyeicon_confirm.className = "fa fa-eye-slash"
            }

            else {
                confirmpass.type = "password";
                eyeicon_confirm.className = "fa fa-eye"
            }
        }
    </script>
@endsection