@extends('layouts.backend')
@section('title', 'Recommendation')
@section('content')
<style>
</style>
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                        <strong><a href="{{ url('calculation_rs') }}" style="color: black">{{ __('fitur1.perhitungan_sr') }}</a></strong>
                    </span>
                </li>
            </ol>
        </div>
    </div>
    <div class="row row-card-pf">
        <div class="col-xs-12">
            <div class="card-pf-body">
                <div class="intro_header" style="text-align: center; margin-bottom: 30px;">
                    <h1>{{ __('fitur1.confirmation') }}</h1>
                </div>
                <div class="intro_desc" style= "display:flex; justify-content: center; align-items:center;">
                    <div class="intro_desc_container" style=" border: 2px solid black; padding: 15px; font-size: 15px; width: 600px; text-align:justify;">
                        <table style="width: 570px;">
                            <h2>{{ __('fitur1.pt_confirmation') }}</h2>
                            <tr>
                                <td><b>{{ __('fitur1.confirm_loc') }}</b></td>
                                @if(session('dn_loc') == 'Luar Bandung')
                                    <td>Luar Bandung</td>
                                @else
                                    <td>Bandung</td>
                                @endif
                            </tr>
                                @if(session('dn_loc') == 'Luar Bandung')
                                    <td><b>{{ __('fitur1.lk_pre') }}</b></td>
                                    <td>{{session('lk_pre')}}</td>
                                @endif
                            <tr>
                                <td><b>{{ __('fitur1.univ_type_preference') }}</b></td>
                                <td>{{ session('univ_type') == 'PTS' ? 'Perguruan Tinggi Swasta (PTS)' : 'Perguruan Tinggi Negeri (PTN)'}}</td>                              
                            </tr>
                            @if(session('univ_type') == 'PTS') 
                                <tr>
                                    <td><b>{{ __('fitur1.ss_choose') }}</b></td>
                                    <td>{{ session('is_beasiswa') == '1' ? 'Ya' : 'Tidak' }}</td>
                                </tr>
                            @endif
                            
                            @if(session('dn_loc') == 'Luar Bandung')
                                <tr>
                                    <td><b>{{ __('fitur1.dorm_choose') }}</b></td>
                                    <td>{{ session('enable_dorm') == '0' ? 'Tidak' : 'Ya'}}</td>
                                </tr>
                            @endif
                            <tr>
                                <td><b>{{ __('fitur1.major_preference') }}</b> </td>
                                <td>
                                    @foreach($major as $mjr) 
                                        <li>{{ $mjr->major_name }}</li>
                                    @endforeach                       
                                </td>
                            </tr>
                        </table>
                            <h2>{{ __('fitur1.priority_confirmation') }}</h2>
                        <table>
                            <tr>
                                <th></th>
                                <th></th>
                            </tr>
                            <tr>
                                <td>
                                    @foreach (session('ranking') as $ctg)
                                        <li>{{ $ctg['category_name'] }}</li>
                                    @endforeach
                                </td>
                            </tr>
                        </table>
                        <div class="row" style="display:flex; justify-content:center; gap: 30px; margin-top: 30px;">
                            <a href="{{ url('/calculation_rs/category') }}" class="btn btn-default" style="padding:10px;">
                                <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                            </a>
                            <button class="btn btn-primary" style="padding: 10px"><a style="text-decoration: none; color: white;" onclick="submit_filter()">{{ __('fitur1.submit') }}</a></button>
                        </div>
                    </div>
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
        successDesc: "{{ __('masterdata.success_message') }}",
        title_noresult: "{{ __('fitur1.title_noresult') }}",
        body_noresult:   "{{ __('fitur1.body_noresult') }}",
        title_only_one: "{{ __('fitur1.title_only_one') }}",
        body_only_one:   "{{ __('fitur1.body_only_one') }}",
        yes: "Ok",

        };

        var submit_filter = function () {
            swal.fire({
                title: '{{ __('fitur1.submit_title') }}',
                text: '{{__('fitur1.submit_desc') }}',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _submitRecommendation()                 

                }
            })
    };

    var _submitRecommendation = function () {
        axios.post("{{ route('afterConfirmation') }}")
            .then(function (response) {
                if (response.data.status == 1) {
                    swal.fire({
                        icon: "success",
                        title: window.lang.successAdd,
                        text: response.data.message,
                        confirmButtonText: 'Ok'
                    }). then(function() {
                        window.location.replace("/calculation_rs/result_report");
                    });
                }

                else if(response.data.status == 'not_enough') {
                    Swal.fire({
                        icon: 'info',
                        title: window.lang.title_noresult,
                        text: window.lang.body_noresult,
                        confirmButtonText: window.lang.yes,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ url('/calculatior_rs/filtering/step1') }}";
                            sessionStorage.clear();
                        }
                    });                
                }

                else if(response.data.status == 'not_enough_filter') {
                    Swal.fire({
                        icon: 'info',
                        title: window.lang.title_only_one,
                        text: window.lang.body_only_one,
                        confirmButtonText: window.lang.yes,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ url('/calculatior_rs/filtering/step1') }}";
                            sessionStorage.clear();
                        }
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
            console.log('Axios Error:', error);
            if (error.response) {
                switch(error.response.status) {
                    case 422:
                        Swal.fire({
                            icon: 'error',
                            title: "Oops!",
                            text: 'Failed form validation. Please check your input',
                        });
                    break;
                    
                    case 500:
                        Swal.fire({
                            icon: 'error',
                            title: "Oops!",
                            text: 'Something went wrong' || error.response.data.message,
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