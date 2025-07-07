@extends('layouts.backend')
@section('title', 'Role - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black;">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('role') }}" style="color: black">{{ __('masterdata.role') }}</a>
                </li>
                <li class="active">
                    <strong>{{ __('masterdata.edit') }}</strong>
                </li>
            </ol>
        </div>
    </div>

    <div class="row row-cards-pf">
        <div class="col-xs-12">
            <div class="card-pf-heading">
                <h1>
                    <span class="pficon pficon-catalog"></span>
                    {{ __('masterdata.edit_role') }}
                </h1>
            </div>

            <div class="card-pf-body">
                <form id="main_form">
                    @csrf
                    <input type="hidden" name="role_id" value="{{ $role->role_id }}">
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="role_name">{{ __('masterdata.role_name') }}<span style="color: red;">*</span></label>
                                <input type="text" class="form-control" id="role_name" name="role_name" value="{{ $role->role_name }}" placeholder="{{ __('masterdata.role_name') }}" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="role_display">{{ __('masterdata.role_display') }}<span style="color: red;">*</span></label>
                                <input type="text" class="form-control" id="role_display" name="role_display" value="{{ $role->role_display }}" placeholder="{{ __('masterdata.role_display') }}" autocomplete="off">
                            </div>
    
                            <div class="form-group">
                                <label for="role_desc">{{ __('masterdata.role_desc') }}<span style="color: red;">*</span></label>
                                <textarea name="role_desc" id="role_desc" cols="75" rows="10" autocomplete="off" placeholder="Category Description">{{ $role->role_desc }}</textarea>
                            </div>
    
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{ url('category') }}" class="btn btn-default">
                                <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                            </a>
                            <button  type="button" class="btn btn-success pull-right" id="btnSave" onclick="editRole()">
                                <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.save') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        var editRole = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=role_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type' : 'multipart/form-data'
                }
            } ;

            axios.post("/role/" + recordID, formData, settings)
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