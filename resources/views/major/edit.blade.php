@extends('layouts.backend')
@section('title', 'Major - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                        <a href="{{ url('major') }}" style="color: black">{{ __('masterdata.major') }}</a>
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
                        {{ __('masterdata.edit_major') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <input type="hidden" name="major_id" value="{{ $major->major_id }}">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="major_name">{{ __('masterdata.major_name') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="major_name" name="major_name" value="{{ $major->major_name }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="major_field">{{ __('masterdata.major_field') }}<span style="color:red;">*</span></label>
                                        <select name="major_field" id="major_field" class="form-control">
                                        <option></option>
                                        <option value="Agama" {{ $major->major_field == 'Agama' ? 'selected' : '' }}>Agama</option>
                                        <option value="Ekonomi" {{ $major->major_field == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                                        <option value="Humaniora" {{ $major->major_field == 'Humaniora' ? 'selected' : '' }}>Humaniora</option>
                                        <option value="Kesehatan" {{ $major->major_field == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                        <option value="MIPA" {{ $major->major_field == 'MIPA' ? 'selected' : '' }}>MIPA</option>
                                        <option value="Pendidikan" {{ $major->major_field == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                        <option value="Pertanian" {{ $major->major_field == 'Pertanian' ? 'selected' : '' }}>Pertanian</option>
                                        <option value="Seni" {{ $major->major_field == 'Seni' ? 'selected' : '' }}>Seni</option>
                                        <option value="Sosial" {{ $major->major_field == 'Sosial' ? 'selected' : '' }}>Sosial</option>
                                        <option value="Teknik" {{ $major->major_field == 'Teknik' ? 'selected' : '' }}>Teknik</option>
                                    </select>            
                                </div>

                                <div class="form-group ">
                                    <label for="is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="1" {{ $major->major_is_active == '1' ? 'checked' : ''}}>{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="0" {{ $major->major_is_active == '0' ? 'checked' : ''}}>{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('major') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editMajor()">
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
            $('select[name=major_field').select2({
                placeholder: 'Pilih Bidang Jurusan',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,               
            })
        });
        var editMajor = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=major_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type' : 'multipart/form-data'
                }
            } ;

            axios.post("/major/" + recordID, formData, settings)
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