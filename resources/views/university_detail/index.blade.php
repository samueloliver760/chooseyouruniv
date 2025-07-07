@extends('layouts.backend')
@section('title', 'Schedule Availability - Edit')
@section('content')
<style>
    .cards {
  grid-column: 2 / span 12;
  display: grid;
  grid-template-columns: repeat(12, minmax(auto, 150px));
  grid-gap: 50px;
}

    .card {
    grid-column-end: span 3;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    transition: all 0.3s ease 0s;
    }

    .card:hover {
    transform: translateY(-7px);
    }

    .card__content {
    padding: 20px;
    border: 2px solid black;
    border-radius: 5px;
    }

    .card__title {
    margin-bottom: 10px;
    font-size: 13px;
    }

    .card__info {
    display: flex;
    align-self: end;
    align-items: center;
    margin-bottom: 15px;
    }
    
    .card__info_apd {
        height: 120px;
    }

    .desc {
        height: 320px;
    }

    .card__price {
    margin-left: auto;
    padding: 5px 20px;
    background-color: #303032;
    border-radius: 20px;
    }

    tr {
        height: 35px;
    }

    .stati{
    background: #fff;
    height: 6em;
    padding:1em;
    margin:1em 0; 
        -webkit-transition: margin 0.5s ease,box-shadow 0.5s ease; /* Safari */
        transition: margin 0.5s ease,box-shadow 0.5s ease; 
    -moz-box-shadow:0px 0.2em 0.4em rgb(0, 0, 0,0.8);
    -webkit-box-shadow:0px 0.2em 0.4em rgb(0, 0, 0,0.8);
    box-shadow:0px 0.2em 0.4em rgb(0, 0, 0,0.8);
    }
    .stati:hover{ 
    margin-top:0.5em;  
    -moz-box-shadow:0px 0.4em 0.5em rgb(0, 0, 0,0.8); 
    -webkit-box-shadow:0px 0.4em 0.5em rgb(0, 0, 0,0.8); 
    box-shadow:0px 0.4em 0.5em rgb(0, 0, 0,0.8); 
    }
    .stati i{
    font-size:3.5em; 
    } 
    .stati div{
    width: calc(100% - 3.5em);
    display: block;
    float:right;
    text-align:right;
    }
    .stati div b {
    font-size:2.2em;
    width: 100%;
    padding-top:0px;
    margin-top:-0.2em;
    margin-bottom:-0.2em;
    display: block;
    }
    .stati div span {
    font-size:1em;
    width: 100%;
    color: rgb(0, 0, 0,0.8); !important;
    display: block;
    }

    .stati.left div{ 
    float:left;
    text-align:left;
    }

    .stati.bg-turquoise { background: rgb(26, 188, 156); color:white;} 
    .stati.bg-emerald { background: rgb(46, 204, 113); color:white;} 
    .stati.bg-peter_river { background: rgb(52, 152, 219); color:white;} 
    .stati.bg-amethyst { background: rgb(155, 89, 182); color:white;} 
    .stati.bg-wet_asphalt { background: rgb(52, 73, 94); color:white;} 
    .stati.bg-green_sea { background: rgb(22, 160, 133); color:white;} 
    .stati.bg-nephritis { background: rgb(39, 174, 96); color:white;} 
    .stati.bg-belize_hole { background: rgb(41, 128, 185); color:white;} 
    .stati.bg-wisteria { background: rgb(142, 68, 173); color:white;} 
    .stati.bg-midnight_blue { background: rgb(44, 62, 80); color:white;} 
    .stati.bg-sun_flower { background: rgb(241, 196, 15); color:white;} 
    .stati.bg-carrot { background: rgb(230, 126, 34); color:white;} 
    .stati.bg-alizarin { background: rgb(231, 76, 60); color:white;} 
    .stati.bg-clouds { background: rgb(236, 240, 241); color:white;} 
    .stati.bg-concrete { background: rgb(149, 165, 166); color:white;} 
    .stati.bg-orange { background: rgb(243, 156, 18); color:white;} 
    .stati.bg-pumpkin { background: rgb(211, 84, 0); color:white;} 
    .stati.bg-pomegranate { background: rgb(192, 57, 43); color:white;} 
    .stati.bg-silver { background: rgb(189, 195, 199); color:white;} 
    .stati.bg-asbestos { background: rgb(127, 140, 141); color:white;} 
  
</style>
<div class="row row-cards-pf">
    <div class="row-cards-pf card-pf">
        <ol class="breadcrumb">
            <li>
                <a href="{{ url('home') }}" style="color: black">Dashboard</a>
            </li>
            <li>
                    <a href="{{ url('result_recommendation') }}" style="color: black">{{ __('masterdata.result_recommendation') }}</a>
                </span>
            </li>
            <li class="active">
                <strong>{{ __('masterdata.university_detail') }}</strong>
            </li>
        </ol>
    </div>

    <div class="row row-cards-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading" style="display: flex; justify-content: space-between; padding:10px;">
                        <h1>{{$university->university_name}}</h1> 
                        <img src="{{ asset('storage/' . $university->unviersity_logo) }}" style="height: 50px;"> 
                </div>
                <div class="card-pf-body">
                <div class="row">
                <div class="col-md-3">
                    <div class="stati turquoise left">
                    <i class="fa-solid fa-ranking-star"></i>
                    <div>
                        <b>{{ $university->university_type}}</b>
                        <span>University Type</span>
                    </div> 
                    <i class="fa-solid fa-ranking-star"></i>
                    </div>
                </div> 
                <div class="col-md-3">
                    <div class="stati turquoise left">
                    <i class="fa-solid fa-ranking-star"></i>
                    <div>
                        <b>{{$university->university_ranking}}</b>
                        <span>University Rank (webometrics.org)</span>
                    </div> 
                    <i class="fa-solid fa-ranking-star"></i>
                    </div>
                </div> 
                <div class="col-md-3">
                    <div class="stati turquoise left">
                    <i class="fa-solid fa-ranking-star"></i>
                    <div>
                        <b>{{$university->university_accreditation}}</b>
                        <span>University Accredication</span>
                    </div> 
                    <i class="fa-solid fa-ranking-star"></i>
                    </div>
                </div> 
                <div class="col-md-3">
                    <div class="stati turquoise left">
                    <i class="fa-solid fa-ranking-star"></i>
                    <div>
                        <b>{{$university->university_major_number}}</b>
                        <span>Number of Major</span>
                    </div> 
                    <i class="fa-solid fa-ranking-star"></i>
                    </div>
                </div> 
                
            </div>
            <h2>Address</h2>
            @php
                $encodedAddress = urlencode($university->university_address);
            @endphp

            <iframe
                width="380px"
                height="1500px"
                style="border:1px"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps?q={{ $encodedAddress }}&output=embed">
            </iframe>
            <p style="width: 400px">{{ $university->university_address }}</p>

            <h2>More Information</h2>
            <table style="width: 570px; margin-bottom: 10px;" >
                            <tr>
                                <td style="width: 250px;"><b>Telephone Number</b></td>
                                <td>{{ $university->university_phone }}</td>
                            </tr>
                            <tr>
                                <td style="width: 250px;"><b>Website</b></td>
                                <td><a href="{{ url( $university->university_website ) }}" target="_blank" style="text-decoration: none; color: black;">{{ $university->university_website }}</td>
                            </tr>
                        </table>

                            @if($major_names->count())
                                <p>This university also has other major that you choose:
                                    @foreach($major_names as $mj)
                                        <span class="badge">{{ $mj }}</span>
                                    @endforeach
                                </p>
                            @endif
                            @php
                                $facilities = [
                                    "Perpustakaan", "Laboratorium", "Studio", "Lapangan Basket",
                                    "Lapangan Sepak Bola", "Gym", "Kantin", "WiFi", "Auditorium",
                                    "Student Lounge", "Carrer Center", "ATM Center", "Layanan Konseling", "Klinik", "Fasilitas untuk Disabilitas"
                                ];

                                $availableFacilities = json_decode($university->facilities, true) ?? [];

                                $availableFacilities = array_map('strtolower', $availableFacilities);
                            @endphp

                            <h2>Facilities</h2>
                            <div style="display: flex; flex-wrap: wrap; gap: 0px 20px; max-width: 500px;">
                                @foreach ($facilities as $facility)
                                    @if (in_array(strtolower($facility), $availableFacilities))
                                        <div style="width: 48%; margin-bottom: 6px;">✅ {{ $facility }}</div>
                                    @endif
                                @endforeach
                            </div>
                            @if($student_pre->enabled_dorm == "1")
                                <span class="badge">This university offer dorm</span>
                            @endif


                            <h2>Admission Path </h2>
                            <section class="cards">
                                @foreach($admissionpath_data as $apd)
                                    <div class="card">
                                        <div class="card__content">
                                            <h4 style="color: black; font-weight:bold;">
                                                {{ $apd->univap_name }}
                                            </h4>
                                            <div class="card__info_apd" style="font-size: 12px; text-align: justify;">
                                                <div class="desc">
                                                    <h5>Description:</h5>
                                                    <p><i>{{ $apd->univap_desc }}</i> </p>   
                                                </div>
                                            </div>
                                            <div class="card__footer">
                                                <div class="more_detail" style="text-align: center; margin-top: 15px;">
                                                    <button class="btn btn-primary" style="padding: 5px;"><a href="{{ url( $apd->admission_path_link) }}" target="_blank" style="text-decoration: none; color: white;"><i class="fa fa-info-circle" aria-hidden="true" style="padding: 10px;"><span style="margin: 15px;">More Information</span></i></a></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </section>
                        
                        @if(!empty($student_pre) && $student_pre->university_type == "PTS")
                            <h2>Scholarship Recommendation</h2>
                            <section class="cards">
                                @foreach($scholarship_data as $shd)
                                        <div class="card">
                                            <div class="card__content">
                                                <h4 style="color: black; font-weight:bold;">
                                                    {{ $shd->univ_scholarship_name }}
                                                </h4>
                                                <div class="card__info" style="font-size: 12px; text-align: justify;">
                                                    <div class="desc">
                                                        <h5>Description:</h5>
                                                        <p><i>{{ $shd->univ_scholarship_desc }}</i> </p>
                                                        <br>

                                                        <h5>Scholarship Type:</h5>
                                                        <p>{{ $shd->scholarship_type }}</p>
                                                        <br>

                                                        <h5>Coverage:</h5>
                                                        <p>{{ $shd->univ_scholarship_coverage }}</p>
                                                    
                                                    </div>
                                                </div>
                                                <div class="card__footer">
                                                    <div class="more_detail" style="text-align: center; margin-top: 15px;">
                                                        <button class="btn btn-primary" style="padding: 5px;"><a href="{{ url( $shd->info_link) }}" target="_blank" style="text-decoration: none; color: white;"><i class="fa fa-info-circle" aria-hidden="true" style="padding: 10px;"><span style="margin: 15px;">More Information</span></i></a></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                @endforeach
                            </section>
                        @endif

                        @if($student_pre_ptn->university_type == "PTN")
                            <h2>Kapasitas Jurusan</h2>
                            <section class="cards">
                                <div class="card" style="height: 200px;">
                                    <div class="card__content" style="height: 200px;">
                                        <h4 style="font-weight:bold;">
                                            Seleksi Nasional Berbasis Tes 
                                        </h4>
                                        <div class="card__info">
                                            <div class="desc">
                                                <h5 style="font-size: 40px;">{{ $test_result->snbt_capacity == NULL ? '-' : $test_result->snbt_capacity }}</h5>

                                                @if($test_result->required_portofolio == '1')
                                                    <p>Jurusan ini membutuhkan portofolio sebagai persyaratan</p>
                                                @endif
                                                <br>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="height: 200px;">
                                    <div class="card__content" style="height: 200px;">
                                        <h4 style="font-weight:bold;">
                                            Seleksi Nasional Berbasis Prestasi 
                                        </h4>
                                        <div class="card__info">
                                            <div class="desc">
                                                <h5 style="font-size: 40px;">{{ $test_result->snbp_capacity == NULL ? '-' : $test_result->snbp_capacity }}</h5>
                                                
                                                @if($test_result->required_portofolio == '1')
                                                    <p>Jurusan ini membutuhkan portofolio sebagai persyaratan</p>
                                                @endif
                                                <br>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="height: 200px;">
                                    <div class="card__content" style="height: 200px;">
                                        <h4 style="font-weight:bold;">
                                            Mandiri
                                        </h4>
                                        <div class="card__info">
                                            <div class="desc">
                                                <h5 style="font-size: 40px;">{{ $test_result->mandiri_capacity == NULL ? '-' : $test_result->mandiri_capacity }}</h5>
                                                @if($test_result->required_portofolio == '1')
                                                    <p>Jurusan ini membutuhkan portofolio sebagai persyaratan</p>
                                                @endif
                                                <br>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>  
                        @endif                      

                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
<script>
</script>
@endsection