@extends('layouts.backend')
@section('title', 'Recommendation')
@section('content')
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
                    <h1>{{ __('fitur1.welcome') }}</h1>
                </div>
                <div class="intro_desc" style= "display:flex; justify-content: center; align-items:center;">
                    <div class="intro_desc_container" style=" border: 2px solid black; padding: 15px; font-size: 15px; width: 600px; text-align:justify;">
                        <p>
                            {{ __('fitur1.par_1') }}
                        </p>
                        <p>
                            {{ __('fitur1.par_2') }}
                        </p>
                        <p>
                            {{ __('fitur1.par_3') }}
                        </p>
                        <p>
                            {{ __('fitur1.par_4') }}
                        </p>

                        <div class="button_start" style="text-align: center; padding: 10px; ">
                            <button class="btn btn-primary" style="padding: 10px;"><a href="{{ url('calculatior_rs/filtering') }}" style="text-decoration: none; color: white;">{{ __('fitur1.mulai') }}</a></button>
                        </div>
                    </div>
                </div>
            </div>
            </div>
    </div>
@endsection
