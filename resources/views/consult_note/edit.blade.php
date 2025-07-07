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
                <a href="{{ url('consult_note') }}" style="color: black">{{ __('fitur3.consult_note') }}</a>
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
                        {{ __('fitur3.edit_note') }}
                    </h1>                 
                </div>

                <div class="card-pf-body">
                    <form class="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group" hidden>
                                    <input type="text" class="form-control" id="note_id" name="note_id" value = {{ $notes->note_id }}>
                                </div>    
                                <div class="form-group">
                                    <label for="schedule_id">{{ __('fitur3.schedule_id') }}<span style="color:red;">*</span></label>
                                    <input readonly type="text" class="form-control" id="schedule_id" name="schedule_id" value = {{ $notes->schedule_id }}>
                                </div>    

                                <div class="form-group">
                                    <label for="available_date">{{ __('fitur3.consult_date') }}<span style="color:red;">*</span></label>
                                    <input readonly type="text" class="form-control" id="available_date" name="available_date" value="{{ \Carbon\Carbon::parse($notes->available_date)->format('d F Y') }}">
                                </div>    

                                <div class="form-group">
                                    <label class="control-label">{{ __('fitur2.available_time') }} <span style="color: red;">*</span></label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control timepic" id="start_time" name="start_time" readonly value="{{ \Carbon\Carbon::parse($consult_data->start_time)->format('H:i') }}">
                                        <div class="input-group-addon">-</div>
                                        <input type="text" class="form-control timepic" id="end_time" name="end_time" readonly value="{{ \Carbon\Carbon::parse($consult_data->end_time)->format('H:i') }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="student_name">{{ __('fitur3.student_name') }}<span style="color:red;">*</span></label>
                                    <input readonly type="text" class="form-control" id="student_name" name="student_name" value = {{$student->student_name }}>
                                </div>   

                                <div class="form-group">
                                    <label for="note_topic">{{ __('fitur3.note_topic') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="note_topic" name="note_topic" autocomplete="off" value="{{ $notes->note_topic }}"> 
                                </div>
                                
                            </div>
 
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="note_desc">{{ __('fitur3.note_desc') }}<span style="color:red;">*</span></label>            
                                    <textarea class="form-control" id="note_desc" name="note_desc" cols="30" rows="18">{{ $notes->note_description }}</textarea>                        
                                </div>  
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="note_summary">{{ __('fitur3.note_summary') }}<span style="color:red;">*</span></label>                                    
                                    <textarea class="form-control" id="note_summary"  name="note_summary" cols="30" rows="5">{{ $notes->note_summary }}</textarea>
                                </div>  
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <a href="{{ url('category') }}" class="btn btn-default">
                                        <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                    </a>
                                    <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editNote()">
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
@endsection;
@section('script')
    <script>
        var editNote = function() {
            $("btnSave").prop('disabled',true);

            var recordID = $("input[name=note_id]").val();

            var formData = new FormData(document.querySelector('.main_form'));
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            for (var pair of formData.entries()) {
                console.log(pair[0]+ ': ' + pair[1]);
            }

            axios.post("/consult_note/" + recordID, formData, settings)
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
                            icon: "error",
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