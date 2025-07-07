@extends('layouts.backend')
@section('title', 'University Scholarship - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('univ_scholarship') }}" style="color: black">{{ __('masterdata.univ_scholarship') }}</a>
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
                        {{ __('masterdata.edit_univ_scholarship') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <input type="hidden" name="univ_scholarship_id" value="{{ $univ_scholarship->univ_scholarship_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="scholarship_name">{{ __('masterdata.scholarship_name') }}<span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="scholarship_name" name="scholarship_name" value="{{ $univ_scholarship->univ_scholarship_name  }}" placeholder="{{ __('masterdata.scholarship_name') }}" autocomplete="off">
                                </div>   
                                <div class="form-group">
                                    <label for="university_name">{{ __('masterdata.university_name') }}<span style="color: red;">*</span></label> <br>
                                    <select name="university_name" id="university_name" class="form-control">
                                        <option></option>
                                        @foreach ($university as $uv)
                                        <option value="{{ $uv->university_id }}" {{ $uv->university_id == $univ_scholarship->university_id ? 'selected' : '' }}>{{ $uv->university_id }} - {{ $uv->university_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="scholarship_type">{{ __('masterdata.scholarship_type') }}<span style="color: red;">*</span></label> <br>
                                    <select name="scholarship_type" id="scholarship_type" class="form-control">
                                        <option></option>
                                        @foreach ($scholarship_type as $st)
                                        <option value="{{ $st->scholarship_id }}" {{ $st->scholarship_id == $univ_scholarship->scholarship_id ? 'selected' : '' }}>{{ $st->scholarship_type}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="scholarship_coverage">{{ __('masterdata.scholarship_coverage') }}</label>
                                    <input type="text" class="form-control" id="scholarship_coverage" name="scholarship_coverage"  value="{{ $univ_scholarship->univ_scholarship_coverage }}"  placeholder="{{ __('masterdata.scholarship_coverage') }}" autocomplete="off">
                                </div>               
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="univ_scholarship_desc">{{ __('masterdata.univ_scholarship_desc') }}<span style="color:red;">*</span></label>                                    
                                    <textarea class="form-control" id="univ_scholarship_desc" name="univ_scholarship_desc" cols="30" rows="6" placeholder="{{ __('masterdata.univ_scholarship_desc') }}">{{ $univ_scholarship->univ_scholarship_desc }}</textarea>
                                </div>  
                                <div class="form-group">
                                    <label for="admission_path_web">{{ __('masterdata.admission_path_web') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="admission_path_web" name="admission_path_web" value="{{ $univ_scholarship->info_link }}"   placeholder="{{ __('masterdata.admission_path_web') }}" autocomplete="off">
                                </div>  
                                <div class="form-group ">
                                    <label for="is_active">{{__('masterdata.is_active') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $univ_scholarship->umiv_scholarship_is_active == 1 ? 'checked' : '' }} name="is_active" value="1">{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $univ_scholarship->umiv_scholarship_is_active == 0 ? 'checked' : '' }}name="is_active" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>   
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('univ_scholarship') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editUnivScholarship()">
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
            $('select[name=scholarship_type').select2({
                placeholder: 'Pilih Tipe Beasiswa',
                allowClear: true,
            });
            $('select[name=university_name').select2({
                placeholder: 'Pilih Nama Perguruan Tinggi',
                allowClear: true,
            });

        });
        
        window.lang = {
            validationError: "{{ __('message.validation_error') }}",
            successAdd: "{{ __('masterdata.success') }}",
            successDesc: "{{ __('masterdata.success_message') }}"
        };

    var min_coverage = document.getElementById('min_coverage');
        min_coverage.addEventListener('keyup', function(e) {
            min_coverage.value = formatRupiah(this.value, 'Rp. ');
        });

    var max_coverage = document.getElementById('max_coverage');
        max_coverage.addEventListener('keyup', function(e) {
            max_coverage.value = formatRupiah(this.value, 'Rp. ');
        })
    
        function editUnivScholarship() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=univ_scholarship_id]").val();

            console.log(recordID);

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            };

            axios.post("/univ_scholarship/" + recordID, formData, settings)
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