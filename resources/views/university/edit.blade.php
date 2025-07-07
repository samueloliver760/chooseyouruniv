@extends('layouts.backend')
@section('title', 'University - Edit')
@section('content')
<style>

    .material-symbols-outlined.active {
    color: #FFDF00;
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
                <strong>{{ __('masterdata.edit') }}</strong>
            </li>
        </ol>
    </div>

        <div class="row row-cards-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading">
                    <h1>
                        <span class="pficon pficon-catalog"></span>
                        {{ __('masterdata.edit_university') }}
                    </h1>
                </div>
            <div class="card-pf-body">
                <form id="main_form">
                    @csrf
                    <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <input type="hidden" class="form-control" value="{{ $university->university_id }}"  id="university_id" name="university_id" placeholder="{{ __('masterdata.university_id') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="image" class="control-label">{{ __('masterdata.university_logo') }} <span
                                        style="color: red;">*</span></label>
                                <div class="col-12">
                                    <div id="previewUniversityLogo">
                                        <img id="university_logo_preview" src="{{ $current_photo }}" alt="{{ __('masterdata.university_logo') }}"
                                            style="width: 150px; height:200px;">
                                    </div>
                                </div>

                                <input type="hidden" name="existing_university_logo" value="{{ $university->unviersity_logo }}">

                                <div class="col-12" style="margin-top:15px;">
                                    <input type="file" name="unviersity_logo" id="unviersity_logo" class="form-control"
                                        accept="image/*">
                                </div>
                                </div>
                                <div class="form-group">
                                    <label for="ppdikti_code">{{ __('masterdata.university_ppdikti_code') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="ppdikti_code" name="ppdikti_code" value="{{ $university->university_ppdikti_code }}"  placeholder="{{ __('masterdata.university_ppdikti_code') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="university_name">{{ __('masterdata.university_name') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="university_name" value="{{ $university->university_name }}" name="university_name" placeholder="{{ __('masterdata.university_name') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="university_accreditation">{{ __('masterdata.university_accreditation') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="university_accreditation" value="{{ $university->university_accreditation }}"  name="university_accreditation" placeholder="{{ __('masterdata.university_accreditation') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="university_phone">{{ __('masterdata.university_phone') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="university_phone" name="university_phone" value="{{ $university->university_phone }}"  placeholder="{{ __('masterdata.university_phone') }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="university_website">{{ __('masterdata.university_website') }}<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="university_website" name="university_website" value="{{ $university->university_website }}"  placeholder="{{ __('masterdata.university_website') }}" autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="major_number">{{ __('masterdata.major_number') }}</label>
                                    <input type="number" min="0" class="form-control" id="major_number" value="{{ $university->university_major_number }}"  name="major_number" placeholder="{{ __('masterdata.major_number') }}" autocomplete="off">
                                </div>
                                    <div id="pvc_name" class= "form-group">
                                        <label for="province_name">{{ __('masterdata.province_name') }}<span style="color: red;">*</span></label> <br>
                                        <select name="province_name" id="province_name" class="form-control">
                                            @foreach($province as $pvc) 
                                                <option value={{ $pvc->province_id }} {{ $pvc->province_id == $university->province_id ? 'selected' : '' }}>{{ $pvc->province_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="city_name">{{ __('masterdata.city_name') }}<span style="color: red;">*</span></label> <br>
                                        <select name="city_name" id="city_name" class="form-control">
                                            @foreach($city as $cty) 
                                                <option value={{ $cty->city_id }} {{ $cty->city_id == $university->city_id ? 'selected' : '' }}>{{ $cty->city_name}}</option>
                                            @endforeach
                                            </select>
                                    </div>                     
                                <div class="form-group">
                                    <label for="ut_name">{{ __('masterdata.ut_name') }}<span style="color: red;">*</span></label> <br>
                                    <select name="ut_name" id="ut_name" class="form-control">
                                        <option></option>
                                        <option value="PTN" {{ $university->university_type == 'PTN' ? 'selected' : '' }}>Perguruan Tinggi Negeri (PTN)</option>
                                        <option value="PTS" {{ $university->university_type == 'PTS' ? 'selected' : '' }}>Perguruan Tinggi Swasta (PTS)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="univ_address">{{ __('masterdata.univ_address') }}<span style="color: red;">*</span></label><br>
                                    <textarea name="univ_address" id="univ_address" cols="65" rows="5">{{ $university->university_address }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="coordinate">{{ __('masterdata.coordinate') }}<span id="tooltip_coordinate" class="fa fa-info-circle icon-tooltip" style="margin-left: 5px;"  onclick="info_popup()"></span><span style="color:red; margin-left: 5px;">*</span></label>
                                    <input type="text" class="form-control" id="coordinate" name="coordinate"  value="{{ $university->university_coordinate }}"  placeholder="{{ __('masterdata.coordinate') }}" autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group ">
                                    <label for="is_dorm_avilable">{{__('masterdata.is_dorm_avilable') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $university->dorm_avillable == '1' ? 'checked' : '' }} name="is_dorm_avilable" value="1">{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $university->dorm_avillable == '0' ? 'checked' : '' }} name="is_dorm_avilable" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <label for="is_available_scholarship">{{__('masterdata.is_available_scholarship') }}<span style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $university->is_available_scholarship == '1' ? 'checked' : '' }} name="is_available_scholarship" value="1">{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $university->is_available_scholarship == '0' ? 'checked' : '' }} name="is_available_scholarship" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                     <label for="ranking">{{ __('masterdata.univ_ranking') }}</label>
                                    <input type="number" min="0" class="form-control" id="ranking" value="{{ $university->university_ranking }}" name="ranking" placeholder="{{ __('masterdata.univ_ranking') }}" autocomplete="off">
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
                                                "Student Lounge", "Carrer Center", "ATM Center", "Layanan Konseling",
                                                "Klinik", "Fasilitas untuk Disabilitas"
                                            ];

                                            $selectedFacilities = old('facilities', json_decode($university->facilities ?? '[]', true));
                                        @endphp

                                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                            @foreach ($facilityOptions as $facility)
                                                @php
                                                    $isChecked = in_array($facility, $selectedFacilities);
                                                @endphp

                                                <label class="... {{ $isChecked ? 'ring-2 ring-blue-500 bg-blue-50' : '' }}">
                                                    <input
                                                        type="checkbox"
                                                        name="facilities[]"
                                                        value="{{ $facility }}"
                                                        class="form-checkbox text-blue-600"
                                                        {{ $isChecked ? 'checked' : '' }}
                                                    >
                                                    <span>{{ $facility }}</span>
                                                </label>
                                            @endforeach

                                        </div>



                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                                <a href="{{ url('university') }}" class="btn btn-default">
                                <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                            </a>
                            <button  type="button" class="btn btn-success pull-right" id="btnSave" onclick="editUniversity()">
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
        $('.select2').select2({
            placeholder: "Pilih Bahasa Pengantar",
            allowClear: true
        });

        $("#university_logo").change(function() {
            loadImage(this, 'university_logo_preview');
            $('#previewUniversityLogo').show();
        }).trigger('change');
    });

    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('language_of_inst');
        const hsk = document.getElementById('hsk');
        const hsk_score = document.getElementById('min_score_hsk');
        const hsk_level = document.getElementById('min_level');
        const toefl = document.getElementById('toefl');
        const ielts = document.getElementById('ielts');

        function toggleFields() {
            const selected = Array.from(select.selectedOptions).map(opt => opt.value);

                if (selected.includes('Mandarin')) {
                    hsk.style.display = 'block';
                } else {
                    hsk.style.display = 'none';                   
                     $("#hsk input.form-control").val('');
                     $("#hsk input[type=radio]").prop('checked', false);
                }

                if (selected.includes('Inggris')) {
                    toefl.style.display = 'block';
                    ielts.style.display = 'block';

                } else {
                    toefl.style.display = 'none';          
                    ielts.style.display = 'none';   
                     $("#toefl input.form-control").val('');
                     $("#toefl input[type=radio]").prop('checked', false);
                    $("#ielts input.form-control").val('');
                    $("#ielts input[type=radio]").prop('checked', false);
                }
            }

        if (select) {
            $(select).on('change', toggleFields);
            toggleFields();
        }
    });

        function info_popup() {
            swal.fire({
                icon: "info",
                title: "Cara mendapatkan titik koordinat",
                html: "<p>Di google maps, klik kanan pada lokasi yang diinginkan dan klik baris pertama. </p>",
                confirmButtonText: 'Ok'
            });    
        }
        $('#country_id').on('change', function() {
            console.log($(this).val());

            var country_id = $(this).val();
            if (country_id == 'CY-001') {
                $.ajax({
                     url: '/get_province_info/' + country_id,
                    type: 'GET',
                    cache: false,
                    success: function (data) {
                        $('#province_name').empty().append('<option value="">Pilih Provinsi</option>');
                        $('#pvc_name').show();
                        $('#toefl').hide();
                        $('#ielts').hide();
                        console.log(data.province_name);

                        $.each(data.province_name, function (key, value) {
                            $('#province_name').append('<option value="' + value.province_id + '">' + value.province_name + '</option>');
                        });
                    }                   
                });
            }

            else {
                $.ajax({
                     url: '/get_city_from_country/' + country_id,
                    type: 'GET',
                    cache: false,
                    success: function (data) {
                        $('#city_name').empty().append('<option value="">Pilih Kota</option>');
                        $('#pvc_name').hide();
                        $('#toefl').show();
                        $('#ielts').show();
                        console.log(data.city_name);

                        $.each(data.city_name, function (key, value) {
                            $('#city_name').append('<option value="' + value.city_id + '">' + value.city_name + '</option>');
                        });
                    }                   
                });
            }
        })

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

        $('#country_id').on('change', function() {
            console.log($(this).val());

            var country_id = $(this).val();
            if (country_id) {
                $.ajax({
                     url: '/get_univ_type/' + country_id,
                    type: 'GET',
                    cache: false,
                    success: function (data) {
                        $('#univ_type').empty().append('<option value="">Pilih Tipe Universitas</option>');

                        console.log(data.university_type_name);

                        $.each(data.university_type_name, function (key, value) {
                            $('#univ_type').append('<option value="' + value.university_type_id + '">' + value.university_type_name + ' (' + value.university_type_code + ')</option>');
                        });
                    }                   
                });
            }

            else {
                $('#province_name').append('<option value="">Pilih Provinsi</option>');
            }
        })

        $(document).ready(function() {
            $("#unviersity_logo").change(function() {
                loadImage(this, 'university_logo_preview');
                $('#previewUniversityLogo').show();
            }).trigger('change');
        })
        

            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.rating-container').forEach(container => {
                    const stars = container.querySelectorAll('span');
                    const input = container.querySelector('input[type="hidden"]');
                    const initialRating = parseInt(container.dataset.rating || 0);
                    
                    input.value = initialRating;

                    stars.forEach((star, index) => {
                        star.classList.toggle('active', index < initialRating);

                        star.addEventListener('click', () => {
                            const rating = index + 1;
                            input.value = rating;
                            
                            stars.forEach((s,i) => {
                                s.classList.toggle('active', i < rating);
                            });
                        });
                    });
                });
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
        
    var min_fee = document.getElementById('min_fee');
        min_fee.addEventListener('keyup', function(e) {
            min_fee.value = formatRupiah(this.value, 'Rp. ');
        });

    var max_fee = document.getElementById('max_fee');
        max_fee.addEventListener('keyup', function(e) {
            max_fee.value = formatRupiah(this.value, 'Rp. ');
        })

    var min_fee_sn = document.getElementById('min_fee_sn');
        min_fee_sn.addEventListener('keyup', function(e) {
        min_fee_sn.value = formatRupiah(this.value, 'Rp. ');
    });

    var max_fee_sn = document.getElementById('max_fee_sn');
        max_fee_sn.addEventListener('keyup', function(e) {
        max_fee_sn.value = formatRupiah(this.value, 'Rp. ');
    })
    
    function formatRupiah(angka, prefix) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split    = number_string.split(','),
                sisa     = split[0].length % 3,
                rupiah     = split[0].substr(0, sisa),
                ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
                
            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }

        function editUniversity() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=university_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type' : 'multipart/form-data'
                }
            } ;

 
            axios.post("/university/" + recordID, formData, settings)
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
        };
    </script>
@endsection
