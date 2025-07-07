@extends('layouts.backend')
@section('title', 'Teacher - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('teacher') }}" style="color: black">{{ __('masterdata.teacher') }}</a>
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
                        {{ __('masterdata.create_teacher') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="teacher_id">{{ __('masterdata.teacher_id') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="teacher_id" name="teacher_id" placeholder="{{ __('masterdata.teacher_id') }}" autocomplete="off">
                                </div>                               
                                <div class="form-group">
                                    <label for="teacher_name">{{ __('masterdata.teacher_name') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="teacher_name" name="teacher_name" placeholder="{{ __('masterdata.teacher_name') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="teacher_gender">{{ __('masterdata.teacher_gender') }}<span style="color: red;">*</span></label> <br>
                                    <select name="teacher_gender" id="teacher_gender" class="form-control">
                                        <option></option>
                                        <option value="Pria">{{ __('masterdata.man') }}</option>
                                        <option value="Wanita">{{ __('masterdata.woman') }} </option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="teacher_birthdate">{{ __('masterdata.teacher_dob') }}<span style="color: red;">*</span></label>
                                    <input type="date" class="form-control"  name="teacher_birthdate" id="teacher_birthdate">
                                </div>
                                <div class="form-group">
                                    <label for="teacher_domicile">{{ __('masterdata.teacher_domicile') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="teacher_domicile" name="teacher_domicile" placeholder="{{ __('masterdata.teacher_domicile') }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="teacher_status">{{ __('masterdata.teacher_status') }}<span style="color: red;">*</span></label> <br>
                                    <select name="teacher_status" id="teacher_status" class="form-control">
                                        <option></option>
                                        <option value="Honorer">{{ __('masterdata.honorer') }}</option>
                                        <option value="Tetap">{{ __('masterdata.tetap') }} </option>
                                    </select>
                                </div>
                                <div class="form-group ">
                                    <label for="teacher_is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="teacher_is_active" value="1" checked>{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="teacher_is_active" value="0">{{__('masterdata.active_no') }}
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
                                <a href="{{ url('teacher') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="create_teacher()">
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
            $("#teacher_photo").change(function() {
                if ($("#teacher_photo").val() == '') {
                    $('#previewTeacherPhoto').hide();
                } else {
                    loadImage(this, 'teacher_photo_preview');
                    $('#previewTeacherPhoto').show();
                }
            }).trigger('change');

            $('select[name=teacher_gender]').select2({
                placeholder: 'Choose Gender',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            });

            $('select[name=teacher_status]').select2({
                placeholder: 'Choose Status',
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

        var create_teacher = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData ($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/teacher", formData, settings)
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