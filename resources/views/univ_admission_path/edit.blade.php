@extends('layouts.backend')
@section('title', 'University Admission Path - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('univ_admission_path') }}" style="color: black">{{ __('masterdata.univ_admission_path') }}</a>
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
                        {{ __('masterdata.edit_univ_admission_path') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <input type="hidden" name="univ_admission_path" value="{{ $univ_admission_path-> univap_id  }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="admission_path_name">{{ __('masterdata.univ_admission_path_name') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="admission_path_name" name="admission_path_name" value="{{ $univ_admission_path->univap_name }}"  placeholder="{{ __('masterdata.univ_admission_path_name') }}" autocomplete="off">
                                </div>   
                                <div class="form-group">
                                    <label for="university_name">{{ __('masterdata.university_name') }}<span style="color: red;">*</span></label> <br>
                                    <select name="university_name" id="university_name" class="form-control">
                                        <option></option>
                                        @foreach ($university as $uv)
                                        <option value="{{ $uv->university_id }}" {{ $uv->university_id == $univ_admission_path->university_id ? 'selected' : '' }}>{{ $uv->university_id }} - {{ $uv->university_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="admission_type_name">{{ __('masterdata.admission_type_name') }}<span style="color: red;">*</span></label> <br>
                                    <select name="admission_type_name" id="admission_type_name" class="form-control">
                                        <option></option>
                                        @foreach ($admission_path as $ap)
                                        <option value="{{ $ap->admission_path_id}}" {{ $ap->admission_path_id == $univ_admission_path->admission_path_id ? 'selected' : '' }}>{{ $ap->admission_path_type}}</option>
                                        @endforeach
                                    </select>
                                </div> 
                                <div class="form-group">
                                    <label for="admission_path_desc">{{ __('masterdata.admission_path_desc') }}<span style="color:red;">*</span></label>                                    
                                    <textarea class="form-control" id="admission_path_desc" name="admission_path_desc" cols="30" rows="10" placeholder="{{ __('masterdata.admission_path_desc') }}">{{ $univ_admission_path->univap_desc }}</textarea>
                                </div>               
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="admission_path_web">{{ __('masterdata.admission_path_web') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="admission_path_web" name="admission_path_web" value="{{ $univ_admission_path->admission_path_link }}"  placeholder="{{ __('masterdata.admission_path_web') }}" autocomplete="off">
                                </div>  
                                    <div class="form-group">
                                    <label for="start_date">{{ __('masterdata.start_date') }}</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $univ_admission_path->start_date }}"  placeholder="{{ __('masterdata.start_date') }}" autocomplete="off">
                                </div>   
                                <div class="form-group">
                                    <label for="end_date">{{ __('masterdata.end_date') }}</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $univ_admission_path->end_date }}"  placeholder="{{ __('masterdata.end_date') }}" autocomplete="off">
                                </div>   
                                <div class="form-group">
                                    <label for="test_date">{{ __('masterdata.test_date') }}</label>
                                    <input type="date" class="form-control" id="test_date" name="test_date" value="{{ $univ_admission_path->test_date }}"  placeholder="{{ __('masterdata.test_date') }}" autocomplete="off">
                                </div>   
                                <div class="form-group">
                                    <label for="annocument_date">{{ __('masterdata.annocument_date') }}</label>
                                    <input type="date" class="form-control" id="annocument_date" name="annocument_date" value="{{ $univ_admission_path->start_date }}"   placeholder="{{ __('masterdata.annocument_date') }}" autocomplete="off">
                                </div>   
                                <div class="form-group ">
                                    <label for="is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $univ_admission_path->univap_is_active == '1' ? 'checked' : '' }} name="is_active" value="1">{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $univ_admission_path->univap_is_active == '0' ? 'checked' : '' }} name="is_active" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>   
                            </div>
                        </div>                        
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('univ_admission_path') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editUnivAdmissionPath()">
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
            $('select[name=admission_type_name').select2({
                placeholder: 'Pilih Tipe Jalur Masuk',
                allowClear: true,
            });
            $('select[name=university_name').select2({
                placeholder: 'Pilih Nama Perguruan Tinggi',
                allowClear: true,
            });

        });
        var editUnivAdmissionPath = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=univ_admission_path]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type' : 'multipart/form-data'
                }
            } ;

            axios.post("/univ_admission_path/" + recordID, formData, settings)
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
    </script>
@endsection
