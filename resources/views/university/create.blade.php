@extends('layouts.backend')
@section('title', 'University - Create')
@section('content')
<style>
    .material-symbols-outlined {
        color: lightgrey;
        font-size: 30px;
        cursor: pointer;
    }
    .multi-select-button {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    width: 14rem;
    border-radius: 0.375rem;
    border: 1px solid #d1d5db;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    padding: 0.5rem 1rem;
    background-color: #fff;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
    outline: none;
    min-height: 2.5rem;
    }

    .multi-select-button:hover {
    background-color: #f9fafb;
    }

    .multi-select-button:focus {
    box-shadow: 0 0 0 3px #9f946a66, 0 0 #0000;
    border-color: #9f946a;
    }

    .multi-select-button .selected-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.25rem;
    flex-grow: 1;
    text-align: left;
    }

    .multi-select-button .selected-tag {
    background-color: #9f946a;
    color: #ffffff;
    padding: 0.125rem 0.5rem;
    border-radius: 0.25rem;
    font-size: 0.75rem;
    white-space: nowrap;
    }

    .multi-select-button .placeholder {
    color: #6b7280;
    }

    .multi-select-button svg {
    margin-left: 0.5rem;
    height: 1.25rem;
    width: 1.25rem;
    }

    .multi-select-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    color: #374151;
    text-decoration: none;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out, color 0.15s ease-in-out;
    }

    .multi-select-option:hover {
    background-color: #f3f4f6;
    color: #111827;
    }

    .multi-select-option .checkbox-icon {
    width: 1rem;
    height: 1rem;
    border: 1px solid #9ca3af;
    border-radius: 0.125rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
    }

    .multi-select-option.selected .checkbox-icon {
    background-color: #4f46e5;
    border-color: #4f46e5;
    }

    .multi-select-option.selected .checkbox-icon svg {
    fill: none;
    stroke: #fff;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    }

</style>
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('university') }}" style="color: black">{{ __('masterdata.university') }}</a>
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
                        {{ __('masterdata.create_university') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="university_id">{{ __('masterdata.university_id') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="university_id" name="university_id" placeholder="{{ __('masterdata.university_id') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="image" class="control-label">{{ __('masterdata.university_logo') }} <span
                                        style="color: red;">*</span></label>
                                <div class="col-12">
                                    <div id="previewUniversityLogo">
                                        <img id="university_logo_preview" src="" alt="{{ __('masterdata.university_logo') }}"
                                            style="width: 150px; height:200px;">
                                    </div>
                                </div>
                                <div class="col-12" style="margin-top:15px;">
                                    <input type="file" name="unviersity_logo" id="unviersity_logo" class="form-control"
                                        accept="image/*">
                                </div>
                                </div>
                                <div class="form-group">
                                    <label for="ppdikti_code">{{ __('masterdata.university_ppdikti_code') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="ppdikti_code" name="ppdikti_code" placeholder="{{ __('masterdata.university_ppdikti_code') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="university_name">{{ __('masterdata.university_name') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="university_name" name="university_name" placeholder="{{ __('masterdata.university_name') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="university_accreditation">{{ __('masterdata.university_accreditation') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="university_accreditation" name="university_accreditation" placeholder="{{ __('masterdata.university_accreditation') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="university_phone">{{ __('masterdata.university_phone') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="university_phone" name="university_phone" placeholder="{{ __('masterdata.university_phone') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="university_website">{{ __('masterdata.university_website') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="university_website" name="university_website" placeholder="{{ __('masterdata.university_website') }}" autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                     <label for="major_number">{{ __('masterdata.major_number') }}</label>
                                    <input type="number" min="0" class="form-control" id="major_number" name="major_number" placeholder="{{ __('masterdata.major_number') }}" autocomplete="off">
                                </div>
                                <div id="pvc_name" class= "form-group">
                                    <label for="province_name">{{ __('masterdata.province_name') }}<span style="color: red;">*</span></label> <br>
                                    <select name="province_name" id="province_name" class="form-control">
                                        <option></option>
                                        @foreach ($province as $pvc)
                                        <option value="{{ $pvc->province_id }}">{{ $pvc->province_name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="city_name">{{ __('masterdata.city_name') }}<span style="color: red;">*</span></label> <br>
                                    <select name="city_name" id="city_name" class="form-control">
                                    </select>
                                </div>                     
                                <div class="form-group">
                                    <label for="ut_name">{{ __('masterdata.ut_name') }}<span style="color: red;">*</span></label> <br>
                                    <select name="ut_name" id="ut_name" class="form-control">
                                        <option></option>
                                        <option value="PTN">Perguruan Tinggi Negeri (PTN)</option>
                                        <option value="PTS">Perguruan Tinggi Swasta (PTS)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="univ_address">{{ __('masterdata.univ_address') }}<span style="color: red;">*</span></label><br>
                                    <textarea name="univ_address" id="univ_address" cols="65" rows="5"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="coordinate">{{ __('masterdata.coordinate') }}<span id="tooltip_coordinate" class="fa fa-info-circle icon-tooltip" style="margin-left: 5px;"  onclick="info_popup()"></span><span style="color:red; margin-left: 5px;">*</span></label>
                                    <input type="text" class="form-control" id="coordinate" name="coordinate"  placeholder="{{ __('masterdata.coordinate') }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label for="ranking">{{ __('masterdata.univ_ranking') }}</label>
                                    <input type="number" min="0" class="form-control" id="ranking" name="ranking" placeholder="{{ __('masterdata.univ_ranking') }}" autocomplete="off">
                                </div>
                                <div class="form-group ">
                                    <label for="is_dorm_avilable">{{__('masterdata.is_dorm_avilable') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_dorm_avilable" value="1">{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_dorm_avilable" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <label for="is_available_scholarship">{{__('masterdata.is_available_scholarship') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_available_scholarship" value="1">{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_available_scholarship" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="block font-semibold mb-2">
                                        {{ __('masterdata.facilities') }} <span style="color: red;">*</span>
                                    </label>

                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                        @php
                                            $facilityOptions = [
                                                "Perpustakaan", "Laboratorium", "Studio", "Lapangan Basket",
                                                "Lapangan Sepak Bola", "Gym", "Kantin", "WiFi", "Auditorium",
                                                "Student Lounge", "Carrer Center", "ATM Center", "Layanan Konseling", "Klinik", "Fasilitas untuk Disabilitas"
                                            ];
                                            $selectedFacilities = old('facilities', []);
                                        @endphp

                                        @foreach ($facilityOptions as $facility)
                                        <label @class([
                                            'w-full min-h-[56px] flex items-center gap-3 px-4 py-3 border rounded-xl shadow-sm bg-white cursor-pointer hover:shadow-md transition',
                                            'ring-2 ring-blue-500 bg-blue-50' => in_array($facility, $selectedFacilities)
                                        ])>
                                            <input
                                                type="checkbox"
                                                name="facilities[]"
                                                value="{{ $facility }}"
                                                class="form-checkbox text-blue-600"
                                                @checked(in_array($facility, $selectedFacilities))
                                            >
                                            <span class="text-sm text-gray-700" style="margin: 0px 5px;">{{ $facility }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>


                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('university') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="create_university()">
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
        $('select[name=ut_name').select2({
            placeholder: 'Choose University Type',
            minimumResultsForSearch: -1, // hide search button
            allowClear: true,               
        })

        $('select[name=province_name').select2({
            placeholder: 'Choose Province',
            minimumResultsForSearch: -1, // hide search button
            allowClear: true,               
        })

        $('select[name=city_name').select2({
            placeholder: 'Choose City',
            minimumResultsForSearch: -1, // hide search button
            allowClear: true,               
        })
    });

function info_popup() {
    Swal.fire({
        icon: "info",
        title: "How to get coordinate in Google Maps",
        html: `
            <p>
                1. In search bar, and type your location. <br>
                2. Go to red dotted location and right click on it <br>
                3. Choose the first line and click on it. It'll automatically copy to clipboard. <br>

                You can also watch the instruction below:
            </p>
            <img src="/video/instruksi.gif" width="100%" alt="Petunjuk GIF" />
        `,
        width: 600,
        confirmButtonText: 'Ok'
    });
}

        $('#province_name').on('change', function() {
            console.log($(this).val());

            var province_id = $(this).val();
            if (province_id) {
                $.ajax({
                     url: '/get_city_info/' + province_id,
                    type: 'GET',
                    cache: false,
                    success: function (data) {
                        $('#city_name').empty().append('<option value="">Pilih Kota</option>');

                        console.log(data.city_name);

                        $.each(data.city_name, function (key, value) {
                            $('#city_name').append('<option value="' + value.city_id + '">' + value.city_name + '</option>');
                        });
                    }                   
                });
            }

            else {
                $('#city_name').append('<option value="">Pilih Kota</option>');
            }
        })

        $(document).ready(function() {
            $('.rating-container').each(function() {
                const $container = $(this);
                const $stars = $container.find('.material-symbols-outlined');
                const inputId = $container.prevAll('input[type=hidden]').attr('id');
                
                $stars.hover(
                    function() {
                        $(this).prevAll().addBack().css("color", "#FFDF00");
                    },
                    function() {
                        const rating = $container.attr("data-rating");
                        if (!rating || rating == 0) {
                            $stars.css("color", "lightgrey");
                        }

                        else {
                            $stars.each(function (index) {
                                if (index < rating) {
                                    $(this).css("color", "#FFDF00");
                                }

                                else {
                                    $(this).css("color", "lightgrey");
                                }
                            });
                        }
                    }
                ). click(function () {
                    const selectedRating = $(this).prevAll().length + 1;
                    $container.attr("data-rating", selectedRating);
                    $('#' + inputId).val(selectedRating);      
                    console.log("Bintang diklik:", selectedRating);
                });
            });

            $("#unviersity_logo").change(function() {
                if ($("#unviersity_logo").val() == '') {
                    $('#previewUniversityLogo').hide();
                } else {
                    loadImage(this, 'university_logo_preview');
                    $('#previewUniversityLogo').show();
                }
            }).trigger('change');

        }); 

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

        function create_university() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData ($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/university", formData, settings)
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