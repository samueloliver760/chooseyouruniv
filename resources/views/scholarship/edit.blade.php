@extends('layouts.backend')
@section('title', 'Scholarship - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('scholarship') }}" style="color: black">{{ __('masterdata.scholarship') }}</a>
                </li>
                <li class="active">    
                    <strong>{{ __('masterdata.edit') }}</strong>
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
                        {{ __('masterdata.edit_scholarship') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <input type="hidden" name="scholarship_id" value="{{ $scholarship->scholarship_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="scholarship_type">{{ __('masterdata.scholarship_type') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="scholarship_type" name="scholarship_type" value="{{$scholarship->scholarship_type }}"  placeholder="{{ __('masterdata.scholarship_type') }}" autocomplete="off">
                                </div>   
                                <div class="form-group">
                                    <label for="scholarship_type_desc">{{ __('masterdata.scholarship_type_desc') }}<span style="color:red;">*</span></label>                                    
                                    <textarea class="form-control" id="scholarship_type_desc" name="scholarship_type_desc" cols="30" rows="6" placeholder="{{ __('masterdata.scholarship_type_desc') }}">{{ $scholarship->scholarship_type_desc }}</textarea>
                                </div>  
                                <div class="form-group ">
                                    <label for="is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio"{{$scholarship->scholarship_is_active == '1' ? 'checked' : '' }} name= "is_active" value="1"> {{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{$scholarship->scholarship_is_active == '0' ? 'checked' : '' }}  name="is_active" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>                     
                            </div>
  
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('scholarship') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editScholarship()">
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
            $('select[name=university_id').select2({
                placeholder: 'Pilih Perguruan Tinggi',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            });;

        });
        window.lang = {
            validationError: "{{ __('message.validation_error') }}",
            successAdd: "{{ __('masterdata.success') }}",
            successDesc: "{{ __('masterdata.success_message') }}"
        };

        var editScholarship = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=scholarship_id]").val();

            console.log(recordID);

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type' : 'multipart/form-data'
                }
            } ;

            axios.post("/scholarship/" + recordID, formData, settings)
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
                                Swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    text: "Failed form validation. Please check your input",
                                });

                                break;
                            case 500:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    text: "Something went wrong",
                                });
                                break; 
                            default:
                                Swal.fire({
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
    </script>
@endsection