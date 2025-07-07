@extends('layouts.backend')
@section('title', 'City - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('city') }}" style="color: black">{{ __('masterdata.city') }}</a>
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
                        {{ __('masterdata.create_city') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="city_name">{{ __('masterdata.city_name') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="city_name" name="city_name" placeholder="{{ __('masterdata.city_name') }}" autocomplete="off">
                                </div>
                                    <div class="form-group">
                                        <label for="province_id">{{ __('masterdata.province_name') }}</label><span style="color:red;">*</span><br>
                                        <select name="province_id" id="province_id" class="form-control">
                                            <option></option>
                                            @foreach ($province as $pvc)
                                            <option value={{ $pvc->province_id }}>{{ $pvc->province_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>                                   
                                <div class="form-group ">
                                    <label for="is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="1" checked>{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('city') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="create_city()">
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
        window.lang = {
            header_info: "{{ __('fitur1.get_coordinate') }}",
            successDesc: "{{ __('masterdata.success_message') }}",
            distance_ph: "{{ __('fitur1.choose_distance') }}",
            choose_province: "{{ __('fitur1.choose_province') }}",
            choose_city: "{{ __('fitur1.choose_city') }}",
        };
    
        $(document).ready(function() {
            $('select[name=province_id').select2({
                placeholder: 'Choose Region',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            });

        });

        window.lang = {
            validationError: "{{ __('message.validation_error') }}",
            successAdd: "{{ __('masterdata.success') }}",
            successDesc: "{{ __('masterdata.success_message') }}"
        };

   
        var create_city = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData ($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/city", formData, settings)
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
                                Swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    text: 'Failed form validation. Please check your input',
                                });
                            break;
                            
                            case 500:
                                Swal.fire({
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