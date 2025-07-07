@extends('layouts.authenticate')
@section('title', 'Reset request')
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
        color: blue;
        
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

    #btn_back {
        height: 40px;
        background: grey;
        border-radius: 7px;
        color: white;
        font-weight: bold;
    }

</style>
<div class="row">
    <div class="col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2 col-lg-8 col-lg-offset-2">
            <div class="card-pf login-box-body">
                <header class="login-pf-header text-center">
                    {{-- @if(session('language_switched')) 
                        <p hidden><span class="language">{{ session('language_switched' == 'en' ? 'English' :'Indonesia') }}</span></p>
                    @endif
                    <form action="{{ route('language.switch') }}" method="POST" class="inline-block" style="text-align: right;" id="form_bahasa">
                        @csrf
                        <select name="language" onchange="this.form.submit()" class="p-2 rounded bg-gray-100 text-gray-800">
                            <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                            <option value="id" {{ app()->getLocale() === 'id' ? 'selected' : '' }}>Indonesia</option>
                        </select>
                    </form> --}}
                    
                    <h2 style="font-size: 30px;"><strong>{{ __('message.forget_password') }}</strong></h2>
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

                    @if(session('status')) 
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'success',
                            title:  `{{ __('message.success') }}`,
                            text: `{{ __('passwords.sent') }}`,
                            footer: '<a href="{{ url('home') }}">{{ __('message.back_to_login') }}</a>'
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

                <div class="text-request" style="font-size: 18px; text-align: center; padding: 10px;">
                    <p>{{ __('message.reset_request') }}</p>
                </div>
                <form method="POST" action="{{ route('password.email') }}">    
                    @csrf
                    <div class="form-group" style="margin-bottom: 30px;">
                        <label for="email" class="sr-only">Email</label>
                        <h3>{{ __('message.email') }}</h3>
                        <div class="text">
                            <input type="text" name="user_email" id="user_email" class="form-control input-lg" placeholder="{{__('message.email')}}" autocomplete="off" autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-block btn-lg"id="btn_confirm_pass"><strong>{{__('message.send_request') }}</strong></button>
                    </div>

                </form>
            </div>
    </div>
</div>
@endsection
