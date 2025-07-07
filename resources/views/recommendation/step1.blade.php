@extends('layouts.backend')
@section('title', 'Recommendation')
@section('content')
<style>
.select2-container--default .select2-selection--single .select2-selection__rendered {
    text-align: left;
    width: 100%;
}

.select2-container--default .select2-selection--single .select2-selection__placeholder {
    text-align: left;
}

.location-button.active {
    background-color: #007bff;
    border-color: none;
    color: #ffffff;
}

.option-div {
    display: none;
}

.option-div.active {
    display: block;
}

.ln-button.active {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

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
                    <form action="{{ route('after_step1') }}" method="POST">
                        @csrf
                        <div class="step2">   
                            <div class="step2_header" style="text-align: center; margin-bottom: 20px;">
                                <h2>{{ __('fitur1.step3_header') }}</h2>
                                    <div style="padding: 15px;">
                                        <label class="radio-inline">
                                            <input type="radio" name="univ_type" id="radio" value="PTS">
                                            Perguruan Tinggi Swasta (PTS)
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="univ_type" id="radio" value="PTN">
                                            Perguruan Tinggi Negeri (PTN)
                                        </label>
                                    </div>
                            </div>
    
                                <div class="step2_header" style="text-align: center; margin-bottom: 30px;">
                                    <h2>{{ __('fitur1.step3_major') }}</h2>
                                    <div class="select_univ_type" id="selected_major" style="display:flex; justify-content:center; margin-top: 20px; gap: 20px;">
                                        <div class="col-md-5"  id="list_option_major"  style="display:flex; gap: 20px; flex-direction: column; justify-content: center;">
                                            <div class="major_student" style="display:flex; gap: 20px; justify-content:center; border-radius:10px; background: #D8D8D8; padding: 15px;">
                                                <span style="font-weight: bold;">{{ __('fitur1.option') }} 1</span>
                                                <select name="major_name[]" class="major_name form-control" style="width: 250px; border: none; background:none;">
                                                    <option value = "0">{{ __('fitur1.choose_major') }}</option>
                                                @foreach ($major as $mj)
                                                    <option value="{{ $mj->major_id }}">{{ $mj->major_name }}</option>
                                                @endforeach
                                                </select>  
                                            </div>                               
                                        </div>
                                    </div>
                                </div>

                                <div class="row" style="display:flex; justify-content:center; gap: 30px;">
                                    <button type="button" id="add_major">{{ __('fitur1.add_major') }}</button>
                                </div>
                                
                                <div class="step2_header" style="text-align: center; margin-bottom: 30px;" id="scholarship_option" hidden>
                                    <h2 style="margin-bottom: 30px;">{{ __('fitur1.scholarship') }}</h2>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_beasiswa" id="radio" value="1">{{__('masterdata.active_yes')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_beasiswa" id="radio" value="0">{{__('masterdata.active_no') }}
                                        </label>
                                    </div>
                                </div>

                                <div class="step1_header" style="text-align: center; margin-bottom: 15px;">
                                    <h2>{{ __('fitur1.step2_header') }}</h2>
                                </div>  
                                <div class="step1_body" style="display: flex; gap: 50px; justify-content:center; margin-top: 20px; padding: 15px;">
                                    <button class="location-button"  onclick="showdiv('bandung_option', this)" style="text-decoration: none;" value="Bandung" name="location">
                                        <div style=" display:grid; padding: 5px; justify-content:center;">
                                            <b><p style="font-size: 15px;">Bandung</p></b>
                                        </div>
                                    </button>
                                    <button class="location-button" onclick="showdiv('luarkota_option', this)" style="text-decoration: none;" value="Luar Kota" name="location">
                                        <div style="padding: 5px; display:grid; justify-content:center;">
                                            <b><p style="font-size: 15px;">{{ __('fitur1.outside_bandung') }}</p></b>
                                        </div>
                                    </button>
                                </div>     
                            
                                <div id="bandung_option"  class="option-div">
                                        <input type="hidden" name="province_name" value="PV-002">
                                        <input type="hidden" name="city_name" value="CT-028">
                                        <div class="step2_header" style="text-align: center; margin-bottom: 15px;">
                                            <h2>{{ __('fitur1.location') }}<span id="tooltip_coordinate" class="fa fa-info-circle icon-tooltip" onclick="info_popup()"></span></h2>
                                            <div class="koordinat" style="display: flex; gap: 50px; justify-content:center; margin-top: 20px; padding: 5px;">
                                                <input type="text" name="koordinat" id="koordinat" class="form-control" placeholder="{{ __('fitur1.coordinate') }}" style="width: 400px;" autocomplete="off">            
                                            </div>
                                        </div>   
                                </div>
                                <div id="luarkota_option" class="option-div">
                                <div class="step1_header" style="text-align: center; margin-bottom: 15px;">
                                    <h2>{{ __('fitur1.specify_lb') }}<span id="tooltip_coordinate" class="fa fa-info-circle icon-tooltip" onclick="infolk_popup()"></span></h2>
                                </div>  

                                <div class="step1_body" style="display: flex; gap: 50px; justify-content:center; margin-top: 20px; padding: 15px;">
                                    <button class="ln-button" onclick="btne(this)" value="Jabodetabek" name="location_lkk">
                                        <div style="display:grid; padding: 5px; justify-content:center;">
                                            <b><p style="font-size: 15px;">{{ __('fitur1.jabodetabek') }}</p></b>
                                        </div>
                                    </button>
                                    <button class="ln-button" onclick="btne(this)" value="Wilayah Lain" name="location_lkk">
                                        <div style="display:grid; padding: 5px; justify-content:center;">
                                            <b><p style="font-size: 15px;">{{ __('fitur1.other') }}</p></b>
                                        </div>
                                    </button>

                                    <input type="hidden" id="lk_choice" name="location_lkk">
                                </div>

                                        <div id="option_div" style="text-align: center; margin-bottom: 5px;">
                                            <h2 style="margin-bottom: 15px;">{{ __('fitur1.dorm_option') }}</h2>
                                            <div>
                                                <label class="radio-inline">
                                                    <input type="radio" name="enable_dorm" id="radio" value="1">{{__('masterdata.active_yes')}}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="enable_dorm" id="radio" value="0">{{__('masterdata.active_no') }}
                                                </label>
                                            </div>
                                        </div>  
                                </div>
                            </div> 
                        </div>
                        @if ($errors->any())
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                swal.fire({
                                    icon: 'error',
                                    title:  `{{ __('message.validation_error') }}`,
                                    html: `
                                        <div style="text-align: center;">
                                            {!! implode('', $errors->all(':message <br>')) !!}
                                        </div>
                                    `
                                });
                            });
                            </script>
                        @endif
                        <div class="row" style="display:flex; justify-content:center;margin-top: 20px; gap: 25px;">
                            <a href="{{ url('/calculation_rs') }}" class="btn btn-default">
                                <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                            </a>
                            <button type="submit" name="submit" class="btn btn-success"><i class="fa fa-arrow-circle-right"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.next') }}</button>
                            <input type="hidden" name="location_choice" id="location_choice" value="">
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection
@section('script')
    <script type="text/javascript">
        window.lang = {
            header_info: "How to get coordinate in Google Maps",
            header_desc: "{{ __('fitur1.info_coordnate') }}",
            successDesc: "{{ __('masterdata.success_message') }}",
            distance_ph: "{{ __('fitur1.choose_distance') }}",
            choose_province: "{{ __('fitur1.choose_province') }}",
            choose_city: "{{ __('fitur1.choose_city') }}",
        };
        
function info_popup() {
    Swal.fire({
        icon: "info",
        title: window.lang.header_info,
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


        function infolk_popup() {
            swal.fire({
                icon: "info",
                title: "Information",
                html: 'If you choose Jabodetabek only, it\'ll use university in Jabodetabek region, but if you choose Other region, it\'ll use university in East Java, Central Java, and Yogyakarta',
                confirmButtonText: 'Ok'
            });    
        }

         function showdiv(divSelected, buttonElement) {
            document.getElementById("bandung_option").classList.remove("active");
            document.getElementById("luarkota_option").classList.remove('active');
        
            event.preventDefault();
            document.getElementById(divSelected).classList.add("active");
            
            document.getElementById("location_choice").value = (divSelected === 'bandung_option') ? 'Bandung' : 'Luar Kota';
                        
            const allButtons = document.querySelectorAll('.location-button');
            allButtons.forEach(btn => btn.classList.remove('active'));

            buttonElement.classList.add('active');
        }

        function btne(buttonElement) {
        
            event.preventDefault();
                        
            const allButtons = document.querySelectorAll('.ln-button');
            allButtons.forEach(btn => btn.classList.remove('active'));

            buttonElement.classList.add('active');

            const inputElement = document.getElementById("lk_choice");
            if (inputElement) {
                inputElement.value = buttonElement.value;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const passFiled = document.getElementById('spec_reg');
            const changeRadio = document.getElementsByName('spec_place')


            changeRadio.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    if (this.value === "Specific") {
                        passFiled.style.display = 'block';
                    }

                    else {
                        passFiled.style.display = 'none';
                    }
                })
            })
        })

        document.addEventListener('DOMContentLoaded', function() {
            const tombol = document.getElementById('add_major');
            const container = document.getElementById('list_option_major');
            let counter = 1;

            tombol.addEventListener('click', function() {
                counter++

                const wrapper = document.createElement('div');
                wrapper.innerHTML = `
                        <div class="major_student" style="display:flex; gap: 20px; justify-content:center; border-radius:10px; background: #D8D8D8; padding: 15px;">
                            <label style="font-weight: bold;"> {{ __('fitur1.option') }} ${counter}</label>
                        <select name="major_name[]" class="major_name form-control" style="width: 250px; border: none; background:none;">
                            <option value = "0">{{ __('fitur1.choose_major') }}</option>
                        @foreach ($major as $mj)
                            <option value="{{ $mj->major_id }}">{{ $mj->major_name }}</option>
                        @endforeach
                        </select>  
                    </div>  
            `;  

            container.appendChild(wrapper);
            });
        });

         document.addEventListener('DOMContentLoaded', function() {
            const passFiled = document.getElementById('scholarship_option');
            const changeRadio = document.getElementsByName('univ_type')


            changeRadio.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    if (this.value === "PTS") {
                        passFiled.style.display = 'block';
                    }

                    else {
                        passFiled.style.display = 'none';
                    }
                })
            })
        })
    </script>
@endsection