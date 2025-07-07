@extends('layouts.backend')
@section('title', 'User - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('user') }}" style="color: black">{{ __('masterdata.user') }}</a>
                </li>
                <li class="active">    
                    <strong>{{ __('masterdata.create') }}</strong>
                </li>
            </ol>
        </div>
    </div>
    
    <div class="row row-cards-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading">
                    <h1>
                        <span class="pficon pficon-catalog"></span>
                        {{ __('masterdata.create_user') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="user_name">{{ __('masterdata.name') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="user_name" name="user_name" placeholder="{{ __('masterdata.name') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="user_email">{{ __('masterdata.email') }}<span style="color:red;">*</span></label>
                                    <input type="email" class="form-control" id="user_email" name="user_email" placeholder="{{ __('masterdata.email') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="role">{{ __('masterdata.role') }}<span style="color: red;">*</span></label> <br>
                                    <select name="role_id" id="role_id" class="form-control">
                                        <option></option>
                                        @foreach ($roles as $role)
                                        <option value="{{ $role->role_id }}">{{ $role->role_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="user_password">{{ __('masterdata.password') }}<span style="color:red;">*</span></label>
                                    <input type="password" class="form-control" id="user_password" name="user_password" placeholder="{{ __('masterdata.password') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="user_password_confirm">{{ __('masterdata.password_confirm') }}<span style="color:red;">*</span></label>
                                    <input type="password" class="form-control" id="user_password_confirm" name="user_password_confirm" placeholder="{{ __('masterdata.password_confirm') }}" autocomplete="off">
                                </div>

                                <div class="form-group ">
                                    <label for="user_is_suspended">{{__('masterdata.is_suspended') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="user_is_suspended" value="1">{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="user_is_suspended" value="0" checked>{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <label for="category_is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="user_is_active" value="1" checked>{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="user_is_active" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('category') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="create_role()">
                                    <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.save') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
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

        window.lang = {
            validationError: "{{ __('message.validation_error') }}",
            successAdd: "{{ __('masterdata.success') }}",
            successDesc: "{{ __('masterdata.success_message') }}"
        };

        var create_role = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData ($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/user", formData, settings)
                .then(function (response) {
                    if (response.data.status == 1) {
                        swal.fire({
                            icon: "success",
                            title: window.lang.successAdd,
                            text: response.data.message,
                            confirmButtonText: 'Ok'
                        }). then(function() {
                            window.location.replace(response.data.intended_url);
                        });
                    }

                    else {
                        swal.fire({
                            icon: 'error',
                            title: window.lang.validationError,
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
                                    text: 'Failed form validation. Please check your input',
                                });
                            break;
                            
                            case 500:
                                swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    text: 'Something went wrong',
                                });
                            break;
                            
                            default:
                                swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    text: 'Something went wrong',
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
        }
    </script>
@endsection