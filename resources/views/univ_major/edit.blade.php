@extends('layouts.backend')
@section('title', 'University Major - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                        <a href="{{ url('univ_major') }}" style="color: black">{{ __('masterdata.univ_major') }}</a>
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
                        {{ __('masterdata.edit_univ_major') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <input type="hidden" name="univ_major_id" value="{{ $univ_major->univ_major_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="univ_major_name">{{ __('masterdata.major_name') }}<span style="color:red;">*</span></label>
                                    <select name="major_name" id="major_name" class="form-control">
                                        <option></option>
                                        @foreach ($major as $mj)
                                        <option value="{{ $mj->major_id }}" {{ $mj->major_id == $univ_major->major_id ? 'selected' : '' }}>{{ $mj->major_name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="university_name">{{ __('masterdata.university_name') }}<span style="color: red;">*</span></label> <br>
                                    <select name="university_name" id="university_name" class="form-control">
                                        <option></option>
                                        @foreach ($university as $uv)
                                        <option value="{{ $uv->university_id }}" {{ $uv->university_id == $univ_major->university_id ? 'selected' : '' }}>{{ $uv->university_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="univ_major_accreditation">{{ __('masterdata.major_accreditation') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="univ_major_accreditation" name="univ_major_accreditation" value="{{ $univ_major->univ_major_accreditation }}"  placeholder="{{ __('masterdata.major_accreditation') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="snbt_capacity">{{ __('masterdata.snbt_capacity') }}</label>
                                    <input type="number" min="0" class="form-control" value="{{ $univ_major->snbt_capacity }}"  id="snbt_capacity" name="snbt_capacity" placeholder="{{ __('masterdata.snbt_capacity') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="snbp_capacity">{{ __('masterdata.snbp_capacity') }}</label>
                                    <input type="number" min="0" class="form-control" id="snbp_capacity" value="{{ $univ_major->snbp_capacity }}" name="snbp_capacity" placeholder="{{ __('masterdata.snbp_capacity') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="mandiri_capacity">{{ __('masterdata.mandiri_capacity') }}</label>
                                    <input type="number" min="0" class="form-control" id="mandiri_capacity" value="{{ $univ_major->mandiri_capacity }}" name="mandiri_capacity" placeholder="{{ __('masterdata.mandiri_capacity') }}" autocomplete="off">
                                </div>
                                <div class="form-group ">
                                    <label for="required_portofolio">{{__('masterdata.required_portofolio') }}</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $univ_major->required_portofolio	 == 1 ? 'checked' : '' }} name="required_portofolio" value="1">{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $univ_major->required_portofolio	 == 0 ? 'checked' : '' }} name="required_portofolio" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <label for="is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $univ_major->univ_major_active == 1 ? 'checked' : '' }}  name="is_active" value="1" >{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $univ_major->univ_major_active == 0 ? 'checked' : '' }}  name="is_active" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('univ_major') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="edit_univMajor()">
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
            $('select[name=university_name').select2({
                placeholder: 'Pilih Perguruan Tinggi',
                allowClear: true,               
            })
            $('select[name=major_name').select2({
                placeholder: 'Pilih Nama Jurusan',
                allowClear: true,               
            })
        });

        window.lang = {
            validationError: "{{ __('message.validation_error') }}",
            successAdd: "{{ __('masterdata.success') }}",
            successDesc: "{{ __('masterdata.success_message') }}"
        };

        var edit_univMajor = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=univ_major_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type' : 'multipart/form-data'
                }
            } ;

            axios.post("/univ_major/" + recordID, formData, settings)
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