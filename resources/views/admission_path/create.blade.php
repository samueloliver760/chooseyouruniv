@extends('layouts.backend')
@section('title', 'Admission Path - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                        <a href="{{ url('admission_path') }}" style="color: black">{{ __('masterdata.admission_path') }}</a>
                    </span>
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
                        {{ __('masterdata.create_admission_path') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="admission_path_type">{{ __('masterdata.admission_path_type') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="admission_path_type" name="admission_path_type" placeholder="{{ __('masterdata.admission_path_type') }}" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="university_type">{{ __('masterdata.university_type') }}<span style="color:red;">*</span></label>
                                    <select name="university_type" id="university_type" class="form-control">
                                        <option></option>
                                        <option value="PTS">Perguruan Tinggi Swasta (PTS)</option>
                                        <option value="PTN">Perguruan Tinggi Negeri (PTN)</option>
                                    </select>                                   
                                </div>

                                <div class="form-group">
                                    <label for="admission_path_desc">{{ __('masterdata.admission_path_desc') }}<span style="color:red;">*</span></label>                                    
                                    <textarea class="form-control" id="admission_path_desc" name="admission_path_desc" cols="30" rows="10" placeholder="{{ __('masterdata.admission_path_desc') }}"></textarea>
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
                                <a href="{{ url('admission_path') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="createAP()">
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
            $('select[name=university_type').select2({
                placeholder: 'Choose University Type ',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,               
            })

        });

        window.lang = {
            validationError: "{{ __('message.validation_error') }}",
            successAdd: "{{ __('masterdata.success') }}",
            successDesc: "{{ __('masterdata.success_message') }}"
        };

        var createAP = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData ($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/admission_path", formData, settings)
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