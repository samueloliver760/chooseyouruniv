@extends('layouts.backend')
@section('title', 'Category - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('consult_note') }}" style="color: black">{{ __('fitur3.consult_note') }}</a>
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
                        {{ __('fitur3.create_note') }}
                    </h1>
                </div>    
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="schedule_id">{{ __('fitur3.schedule_id') }}<span style="color: red;">*</span></label> <br>
                                    <select name="schedule_id" id="schedule_id" class="form-control">
                                        <option>Choose Schedule Id</option>
                                        @foreach ($schedule_id as $shd)
                                        <option value="{{ $shd->schedule_id }}">
                                            {{ $shd->schedule_id }} - {{ \Carbon\Carbon::parse($shd->available_date)->format('d F Y') }} ({{ \Carbon\Carbon::parse($shd->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($shd->end_time)->format('H:i') }})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="consult_date">{{ __('fitur3.consult_date') }}</label>
                                    <input type="text" class="form-control" id="consult_date" name="consult_date" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">{{ __('fitur2.available_time') }}</label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control timepic" id="start_time" name="start_time" readonly>
                                        <div class="input-group-addon">-</div>
                                        <input type="text" class="form-control timepic" id="end_time" name="end_time" readonly>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="teacher_name">{{ __('fitur3.teacher_name') }}</label>
                                    <input type="text" class="form-control" id="teacher_name" name="teacher_name" readonly>
                                </div> 
                                <input type="hidden" id="student_id"  name="student_id">
                                <div class="form-group">
                                    <label for="student_name">{{ __('fitur3.student_name') }}</label> <br>
                                    <input type="text" class="form-control" id="student_name" name="student_name" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="note_topic">{{ __('fitur3.note_topic') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="note_topic" name="note_topic" placeholder="{{ __('fitur3.note_topic') }}" autocomplete="off">
                                </div>   
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="note_desc">{{ __('fitur3.note_desc') }}<span style="color:red;">*</span></label>                                    
                                    <textarea class="form-control" id="note_desc" name="note_desc" cols="30" rows="18"></textarea>
                                </div>  
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="note_summary">{{ __('fitur3.note_summary') }}<span style="color:red;">*</span></label>                                    
                                    <textarea class="form-control" id="note_summary"  name="note_summary" cols="30" rows="5" placeholder="{{ __('fitur3.note_summary') }}"></textarea>
                                </div>                                
                            </div>

                            <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('category') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="create_note()">
                                    <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.save') }}
                                </button>
                            </div>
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
            validationError: "{{ __('message.validation_error') }}",
            successAdd: "{{ __('masterdata.success') }}",
            successDesc: "{{ __('masterdata.success_message') }}"
        };

        $('#schedule_id').on('change', function() {
            console.log($(this).val());
            var schedule_id = $(this).val();
            if (schedule_id) {
                $.ajax({
                    url: '/get_schedule_info/' + schedule_id,
                    type: 'GET',
                    cache: false,
                    success: function (data) {
                        $('#consult_date').val(data.consult_date);
                        $('#start_time').val(data.start_time );
                        $('#end_time').val(data.end_time);
                        $('#teacher_name').val(data.teacher_name);
                        $('#student_name').val(data.student_name);
                        $('#student_id').val(data.student_id);                   }
                });
            } 

            else {
                $('#consult_date').val('');
                $('#student_name').empty();
            }
        });
            
        var create_note = function() {
            $("#btnSave").prop('disabled', 'true');            
            var formData = new FormData ($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };
            axios.post("/consult_note", formData, settings)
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
                    console.log(error);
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