@extends('layouts.backend')
@section('title', 'Admission Path - Edit')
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
                        {{ __('masterdata.edit_admission_path') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <input type="hidden" name="admission_path_id" value="{{ $admission_path->admission_path_id }}">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="admission_path_type">{{ __('masterdata.admission_path_type') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="admission_path_type" value="{{ $admission_path->admission_path_type }}"  name="admission_path_type" placeholder="{{ __('masterdata.admission_path_type') }}" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="university_type">{{ __('masterdata.university_type') }}<span style="color:red;">*</span></label>
                                    <select name="university_type" id="university_type" class="form-control">
                                        <option></option>
                                        <option value="PTS" {{ $admission_path->university_type == 'PTS' ? 'selected' : '' }}>Perguruan Tinggi Swasta (PTS)</option>
                                        <option value="PTN" {{ $admission_path->university_type == 'PTN' ? 'selected' : '' }}>Perguruan Tinggi Negeri (PTN)</option>
                                    </select>                                   
                                </div>

                                <div class="form-group">
                                    <label for="admission_path_desc">{{ __('masterdata.admission_path_desc') }}<span style="color:red;">*</span></label>                                    
                                    <textarea class="form-control" id="admission_path_desc" name="admission_path_desc" cols="30" rows="10" placeholder="{{ __('masterdata.admission_path_desc') }}">{{ $admission_path->admission_path_desc }}</textarea>
                                </div>  
                                
                                <div class="form-group ">
                                    <label for="is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="1" {{ $admission_path->admission_path_is_active == '1' ? 'checked' : '' }} >{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="0" {{ $admission_path->admission_path_is_active == '0' ? 'checked' : '' }}>{{__('masterdata.active_no') }}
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
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editAP()">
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
                placeholder: 'Pilih Tipe Perguruan Tinggi',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,               
            })

        });

        var editAP = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=admission_path_id]").val();

           console.log(recordID);

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type' : 'multipart/form-data'
                }
            } ;

            axios.post("/admission_path/" + recordID, formData, settings)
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