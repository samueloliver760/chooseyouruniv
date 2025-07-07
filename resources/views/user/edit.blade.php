@extends('layouts.backend')
@section('title', 'User - Edit')
@section('content')
<div class="row row-cards-pf">
    <div class="row-cards-pf card-pf">
        <ol class="breadcrumb">
            <li>
                <a href="{{ url('home') }}" style="color: black;">Dashboard</a>
            </li>
            <li>
                <a href="{{ url('user') }}" style="color: black">{{ __('masterdata.user') }}</a>
            </li>
            <li class="active">
                <strong>{{ __('masterdata.edit') }}</strong>
            </li>
        </ol>
    </div>
</div>

<div class="row row-cards-pf">
    <div class="col-xs-12">
        <div class="card-pf-heading">
            <h1>
                <span class="pficon pficon-catalog"></span>
                {{ __('masterdata.edit_user') }}
            </h1>
        </div>

        <div class="card-pf-body">
            <form id="main_form">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user->user_id }}">
            
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="user_name">{{ __('masterdata.user_name') }}<span style="color: red;">*</span></label>
                        <input type="text" class="form-control" id="user_name" name="user_name" value="{{ $user->user_name }}" placeholder="{{ __('masterdata.user_name') }}" autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="user_email">{{ __('masterdata.email') }}<span style="color:red;">*</span></label>
                        <input type="email" class="form-control" id="user_email" name="user_email"  placeholder="{{ __('masterdata.email') }}" value="{{ $user->user_email }}" autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="role">{{ __('masterdata.role') }}<span style="color: red;">*</span></label> <br>
                        <select name="role_id" id="role_id" class="form-control">
                            <option></option>
                            @foreach ($roles as $role)
                            <option value="{{ $role->role_id }}" {{ $role->role_id == $user->user_role_id ? 'selected' : '' }}>{{ $role->role_name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="user_is_suspended">{{__('masterdata.is_suspended') }}<span style="color: red;">*</span></label>
                        <div>
                            <label class="radio-inline">
                                <input type="radio" {{ $user->user_is_suspended == 1 ? 'checked' : '' }} name="user_is_suspended" value="1">{{ __('masterdata.active_yes') }}
                            </label>
                            <label class="radio-inline">
                                <input type="radio" {{ $user->user_is_suspended == 0 ? 'checked' : '' }} name="user_is_suspended" value="0">{{ __('masterdata.active_no') }}
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="user_is_activated">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                        <div>
                            <label class="radio-inline">
                                <input type="radio" {{ $user->user_is_activated == 1 ? 'checked' : '' }} name="user_is_activated" value="1">{{ __('masterdata.active_yes') }}
                            </label>
                            <label class="radio-inline">
                                <input type="radio" {{ $user->user_is_activated == 0 ? 'checked' : '' }} name="user_is_activated" value="0">{{ __('masterdata.active_no') }}
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="user_change_password" >{{__('masterdata.change_password') }}<span style="color: red;">*</span></label>
                        <div>
                            <label class="radio-inline">
                                <input type="radio" name="user_change_password" value="1">{{ __('masterdata.active_yes') }}
                            </label>
                            <label class="radio-inline">
                                <input type="radio" name="user_change_password" value="0">{{ __('masterdata.active_no') }}
                            </label>
                        </div>
                    </div>

                    <div class="form-group" id="user_pass"  hidden>
                        <div class="form-group">
                            <label for="user_password">{{ __('masterdata.password') }}<span style="color:red;">*</span></label>
                            <input type="password" class="form-control" id="user_password" name="user_password" placeholder="{{ __('masterdata.password') }}" autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="user_password_confirm">{{ __('masterdata.password_confirm') }}<span style="color:red;">*</span></label>
                            <input type="password" class="form-control" id="user_password_confirm" name="user_password_confirm" placeholder="{{ __('masterdata.password_confirm') }}" autocomplete="off">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <a href="{{ url('user') }}" class="btn btn-default">
                        <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                    </a>
                    <button  type="button" class="btn btn-success pull-right" id="btnSave" onclick="editUser()">
                        <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.save') }}
                    </button>
                </div>
            </div>
            </form>    
        </div>
    </div>
</div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('select[name=role_id]').select2({
                placeholder: 'Choose User',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            });

            // $('#role_name').select2();
        });
        
        var editUser = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=user_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type' : 'multipart/form-data'
                }
            } ;

            axios.post("/user/" + recordID, formData, settings)
                .then(function (response) {
                    if (response.data.status == 1) {
                        swal.fire({
                            icon: "success",
                            title: "Good!",
                            text: response.data.message,
                            confirmButtonText: 'Ok'
                        }). then(function() {
                            window.location.replace(response.data.intended_url);
                        });
                    } else {
                        swal.fire({
                            icon: 'error',
                            title: "Oops!",
                            text: response.data.message,
                        });
                    }

                    $("#btnSave").removeAttr('disabled');
                })
                .catch(function (error) {
                    if (error.response) {
                        switch(error.response.status) {
                            case 422:
                                swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    text: "Failed form validation. Please check your input",
                                });

                                break;
                            case 500:
                                swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    text: "Something went wrong",
                                });
                                break; 
                            default:
                                swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    text: "Failed form validation. Please check your input",
                                });
                                break;
                    }
                    }
                    else {
                        swal.fire({
                            icon: 'error',
                            title: "Network Error",
                            text: 'Could not connect to server',
                        });
                    }
                    $("#btnSave").removeAttr('disabled');
                });
        };


        /* Untuk menampilkan kolom password confirmation, jika ada user yang mengubah password (tidak wajib) */
        document.addEventListener('DOMContentLoaded', function() {
            const passFiled = document.getElementById('user_pass');
            const changeRadio = document.getElementsByName('user_change_password')

            changeRadio.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    if (this.value === '1') {
                        passFiled.style.display = 'block';
                    }

                    else {
                        passFiled.style.display = 'none';
                    }
                })
            })
        })
    </script>
@endsection