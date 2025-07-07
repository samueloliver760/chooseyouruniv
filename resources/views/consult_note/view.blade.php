@extends('layouts.backend')
@section('title', 'View Note')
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
                <strong>{{ __('fitur3.view') }}</strong>
            </li>
        </ol>
    </div>

    <div class="row row-cards-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading">
                       <h1>
                        <span class="pficon pficon-catalog"></span>
                        {{ __('fitur3.view_note') }}
                    </h1>                 
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="note_id">{{ __('fitur3.note_id') }}</label>
                                <input readonly type="text" class="form-control" id="note_id" name="note_id" value = {{$student_cn->note_id}}>
                            </div>   
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="available_date">{{ __('fitur3.consult_date') }}</label>
                                <input readonly type="text" class="form-control" id="available_date" name="available_date" value="{{ \Carbon\Carbon::parse($available->available_date)->format('d F Y') }}">
                            </div>   
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                    <label class="control-label">{{ __('fitur3.consult_time') }}</label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control timepic" id="start_time" name="start_time" readonly value="{{ \Carbon\Carbon::parse($available->start_time)->format('H:i') }}">
                                        <div class="input-group-addon">-</div>
                                        <input type="text" class="form-control timepic" id="start_time" name="start_time" readonly value="{{ \Carbon\Carbon::parse($available->end_time)->format('H:i') }}">
                                    </div>
                            </div>   
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="note_topic">{{ __('fitur3.note_topic') }}</label>
                                <input type="text" class="form-control" id="note_topic" name="note_topic" autocomplete="off" value="{{ $student_cn->note_topic }}" readonly> 
                            </div>
                        </div>
                    </div>

                    <div class="row">
                         <div class="col-md-6">
                            <div class="form-group">
                                <label for="note_desc">{{ __('fitur3.note_desc') }}</label>                                    
                                    <textarea readonly  class="form-control" id="note_desc" name="note_desc" cols="100" rows="15">{{ $student_cn->note_description }}</textarea>
                            </div>  
                        </div>
                    </div>

                    <div class="row">
                         <div class="col-md-4">
                            <div class="form-group">
                                <label for="note_summary">{{ __('fitur3.note_summary') }}</label>
                                <input type="text" class="form-control" id="note_summary" name="note_summary" autocomplete="off" value="{{ $student_cn->note_summary }}" readonly> 
                            </div>  
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{ url('consult_note') }}" class="btn btn-default">
                                <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
