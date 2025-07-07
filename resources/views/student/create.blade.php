@extends('layouts.backend')
@section('title', 'Student - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('student') }}" style="color: black">{{ __('masterdata.student') }}</a>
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
                        {{ __('masterdata.create_student') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="student_id">{{ __('masterdata.student_id') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="student_id" name="student_id" placeholder="{{ __('masterdata.student_id') }}" autocomplete="off">
                                </div>                                                        
                                <div class="form-group">
                                    <label for="student_name">{{ __('masterdata.student_name') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="student_name" name="student_name" placeholder="{{ __('masterdata.student_name') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="student_gender">{{ __('masterdata.student_gender') }}<span style="color: red;">*</span></label> <br>
                                    <select name="student_gender" id="student_gender" class="form-control">
                                        <option></option>
                                        <option value="Laki-Laki">{{ __('masterdata.boy') }}</option>
                                        <option value="Perempuan">{{ __('masterdata.girl') }} </option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="student_dob">{{ __('masterdata.student_dob') }}<span style="color: red;">*</span></label>
                                    <input type="date" class="form-control"  name="student_dob" id="student_dob">
                                </div>
                                <div class="form-group">
                                    <label for="student_domicile">{{ __('masterdata.student_domicile') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="student_domicile" name="student_domicile" placeholder="{{ __('masterdata.student_domicile') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="student_class">{{ __('masterdata.student_class') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="student_class" name="student_class" placeholder="{{ __('masterdata.student_class') }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="student_graduate_year">{{ __('masterdata.student_graduate_year') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="student_graduate_year" name="student_graduate_year" placeholder="{{ __('masterdata.student_graduate_year') }}" autocomplete="off">
                                </div>

                                <div class="form-group ">
                                    <label for="student_is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="student_is_active" value="1" checked>{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="student_is_active" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="user_id">{{ __('masterdata.user_id') }}<span style="color: red;">*</span></label> <br>
                                    <select name="user_id" id="user_id" class="form-control">
                                        <option></option>
                                        @foreach ($users as $user)
                                        <option value="{{ $user->user_id }}">{{ $user->user_id }} - {{ $user->user_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('student') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="create_student()">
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
            $("#student_photo").change(function() {
                if ($("#student_photo").val() == '') {
                    $('#previewStudentPhoto').hide();
                } else {
                    loadImage(this, 'student_photo_preview');
                    $('#previewStudentPhoto').show();
                }
            }).trigger('change');

            $('select[name=student_gender]').select2({
                placeholder: 'Choose Gender',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            });

            $('select[name=user_id]').select2({
                placeholder: 'Choose User Id',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            });
        })

        var loadImage = function(input, target_id) {
            var _URL = window.URL || window.webkitURL;

            // var file, img;
            var file = input.files[0];
            if (file) {
                var img = new Image();
                img.src = _URL.createObjectURL(file);

                img.onload = function() {
                    /* show image */
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('#' + target_id).attr('src', e.target.result);
                    };

                    reader.readAsDataURL(input.files[0]);
                };
            }
        };

        window.lang = {
            validationError: "{{ __('message.validation_error') }}",
            successAdd: "{{ __('masterdata.success') }}",
            successDesc: "{{ __('masterdata.success_message') }}"
        };

        var create_student = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData ($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/student", formData, settings)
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