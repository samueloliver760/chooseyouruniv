@extends('layouts.backend')
@section('title', 'Schedule Availability - Edit')
@section('content')
<div class="row row-cards-pf">
    <div class="row-cards-pf card-pf">
        <ol class="breadcrumb">
            <li>
                <a href="{{ url('home') }}" style="color: black">Dashboard</a>
            </li>
            <li>
                <a href="{{ url('schedule_availability') }}" style="color: black">{{ __('fitur2.schedule_availability') }}</a>
            </li>
            <li class="active">    
                <strong>{{ __('fitur2.edit') }}</strong>
            </li>
        </ol>
    </div>

    <div class="row row-cards-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading">
                    <h1>
                        <span class="pficon pficon-catalog"></span>
                        {{ __('fitur2.edit_availability') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <input type="hidden" name="availability_id" value="{{ $availability->availability_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="teacher_name">{{ __('fitur2.teacher_name') }}<span style="color:red;">*</span></label>
                                    <select name="teacher_name" id="teacher_name" class="form-control">
                                        <option></option>
                                        @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->teacher_id }}"  {{ $teacher->teacher_id == $availability->teacher_id ? 'selected' : ''}}>{{ $teacher->teacher_name}}</option>
                                        @endforeach
                                    </select>                                
                                </div>   

                                <div class="form-group">
                                    <label for="available_date">{{ __('fitur2.available_date') }}<span style="color: red;">*</span></label>
                                    <input type="date" class="form-control"  name="available_date" id="available_date" value="{{ $availability->available_date }}">
                                </div>

                                <div class="form-group">
                                    <label for="consult_place">{{ __('fitur2.consult_place') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="consult_place" name="consult_place" placeholder="{{ __('fitur2.consult_place') }}" autocomplete="off" value="{{ $availability->consult_place }}"> 
                                </div>
                                <div class="form-group">
                                    <label class="control-label">{{ __('fitur2.available_time') }} <span style="color: red;">*</span></label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control timepic" id="start_time" name="start_time" placeholder="{{ __('fitur2.consult_time_start') }}" value="{{ $availability->start_time }}" autocomplete="off">
                                        <div class="input-group-addon">-</div>
                                        <input type="text" class="form-control timepic" id="end_time" name="end_time" placeholder="{{ __('fitur2.consult_time_end') }}" value="{{ $availability->end_time }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <label for="availability_status">{{__('masterdata.is_active') }}</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $availability->availability_status == 1 ? 'checked' : '' }}  name="availability_status" value="1">{{__('fitur2.status_1')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $availability->availability_status == 0 ? 'checked' : '' }}  name="availability_status" value="0">{{__('fitur2.status_0') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('student') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editAvailability()">
                                    <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.save') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
                $('select[name=teacher_name]').select2({
                placeholder: 'Select Teacher Name',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            });        

            $('#start_time').datetimepicker({
                    format: 'HH:mm'
            });

            $('#end_time').datetimepicker({
                    format: 'HH:mm'
            });

        });
        
        
        var editAvailability = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=availability_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type' : 'multipart/form-data'
                }
            } ;

            axios.post("/schedule_availability/" + recordID, formData, settings)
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