@extends('layouts.backend')
@section('title', 'Result Recommendation')
@section('content')
<style>
    .cards {
    grid-column: 2 / span 12;
    display: grid;
    grid-gap: 5px;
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
    font-size: 20px;
    }

    .card__info {
    display: flex;
    align-self: end;
    align-items: center;
    margin-bottom: 15px;
    }

    .card__price {
    margin-left: auto;
    padding: 5px 20px;
    background-color: #303032;
    border-radius: 20px;
    }
</style>

    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                        <a href="{{ url('calculation_rs/result_report') }}" style="color: black">{{ __('masterdata.result_recommendation') }}</a>
                    </span>
                </li>
                <li class="active">
                    <strong>{{ __('masterdata.list_result_recommendation') }}</strong>
                </li>
            </ol>
        </div>
    </div>
    <div class="row row-card-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">        
                <div class="card-pf-heading">
                    <h1>
                        <span class="pficon pficon-category"></span>
                        {{ __('masterdata.list_result_recommendation') }}
                    </h1>
                </div>
                @php
                    $user_role = Auth::user()->user_role_id;
                @endphp

                @if ($user_role == 'R-001' || $user_role == 'R-003')
                    <div class="card-pf-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table id="resultRecommendationTable" class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th style="text-align: center">{{ __('masterdata.student_name') }}</th>
                                                <th style="text-align: center">{{ __('masterdata.result_date') }}</th>
                                                <th style="text-align: center">{{ __('masterdata.university_name') }}</th>
                                                <th style="text-align: center">{{ __('masterdata.result_score') }}</th>
                                                <th style="text-align: center">{{ __('masterdata.university_type') }}</th>
                                                <th style="text-align: center">{{ __('masterdata.province_name') }}</th>
                                                <th style="text-align: center">{{ __('masterdata.city_name') }}</th>
                                                <th style="text-align: center">{{ __('masterdata.major_name') }}</th>
                                            </tr>
                                        </thead>
                                        @php
                                    $groupResults = $result->sortByDesc('result_date')->groupBy('session_id');
                                        @endphp

                                        <tbody>
                                            @foreach($groupResults as $session_id => $group) 
                                                @foreach($group as $index => $row)
                                                <tr>
                                                    @if ($index === 0)
                                                        <td rowspan="{{ count($group) }}" style="vertical-align: middle; text-align: center;">                                                            <div style="display: inline-block; vertical-align: middle; line-height: normal;">
                                                                <a href="{{ url("/calculation_rs/{$row->session_id}/{$row->student_id}/topsis_calc") }}" id="cancel" class="btn btn-info">{{ __('fitur1.detail_calculate') }}</a>
                                                            </div>                                                        
                                                        </td>
                                                        <td rowspan="{{ count($group) }}" style="vertical-align: middle; text-align: center;">{{ $row->student_name}}</td>
                                                        <td rowspan="{{ count($group) }}" style="vertical-align: middle; text-align: center;">{{ \Carbon\Carbon::parse($row->result_date)->format('d F Y H:i') }}</td>
                                                    @endif
                                                    <td>{{ $row->university_name }}</td>
                                                    <td>{{ $row->result_score }}</td>
                                                    @if($index === 0)
                                                        <td rowspan="{{ count($group) }}" style="vertical-align: middle; text-align: center;">{{ $row->university_type }}</td>
                                                        @php
                                                            $provinceNames = collect($group)->pluck('province_name')->unique()->implode(', ');
                                                        @endphp
                                                        <td rowspan="{{ count($group) }}" style="vertical-align: middle; text-align: center;">{{ $provinceNames }}</td>
                                                        @php
                                                            $cityNames = collect($group)->pluck('city_name')->unique()->implode(', ');
                                                        @endphp
                                                            <td rowspan="{{ count($group) }}" style="vertical-align: middle; text-align: center;">{{ $cityNames }}</td>
                                                            @php
                                                                $row = $group[0];
                                                                $major_ids = array_filter(array_map('trim', explode(',', $row->other_major ?? '')));
                                                                $major_names = DB::table('table_major')
                                                                    ->whereIn('major_id', $major_ids)
                                                                    ->pluck('major_name');
                                                            @endphp

                                                            <td rowspan="{{ count($group) }}">
                                                                <ul style="padding-left: 16px;">
                                                                    <li>{{ $row->major_name }}</li>
                                                                    @if ($major_names->isNotEmpty())
                                                                        @foreach ($major_names as $major)
                                                                            <li>{{ $major }}</li>
                                                                        @endforeach
                                                                    @endif
                                                                </ul>
                                                            </td>
                                                    @endif
                                                </tr>    
                                                @endforeach
                                            @endforeach                      
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>        
                @else
                 <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <main>
                                @php
                                    $groupResults = $result->sortByDesc('result_date')->groupBy('session_id');
                                @endphp
                            <section class="cards">
                                @foreach($groupResults as $session_id => $group) 
                                    <div class="card__content" style="margin-bottom: 15px;">
                                        <h2 style="font-weight: bold; font-size: 20px; margin-bottom: 12px;">Recommendation Result</h2>
                                        <div class="card__info" style="font-size: 13px;">  
                                            <div class="desc" style="display: flex; justify-content:flex-end;">
                                                @php $firstRow = $group[0]; 
                                                    $cityNames = collect($group)->pluck('city_name')->unique()->implode(', ');
                                                    $provinceNames = collect($group)->pluck('province_name')->unique()->implode(', ');
                                                
                                                    $major_ids = array_map('trim', explode(',', $firstRow->other_major));
                                                $major_names = DB::table('table_major')
                                                    ->whereIn('major_id', $major_ids)
                                                    ->pluck('major_name');
                                                @endphp

                                                <div class="desc_preference" style="flex: 2; min-width: 300px;">
                                                    <p>Result Date: {{ \Carbon\Carbon::parse($firstRow->result_date)->translatedFormat('d F Y H:i') }}</p>
                                                    <p>Location Preference: {{ $firstRow->location_preference }}</p>
                                                    @if($firstRow->location_preference == 'Luar Bandung')
                                                        <p>Province Preference: {{ $provinceNames }}</p>
                                                    @endif
                                                    <p>City Preference: {{ $cityNames }}</p>
                                                    <p>Major Preference: {{ $firstRow->major_name }}</p>
                                                    <p>Other Major Preference: {{ $major_names->implode(', ') == NULL ? '-' : $major_names->implode(', ') }}
                                                    </p>
                                                    <p>University Type Preference: {{ $firstRow->university_type }}</p>
                                                    <p>Scholarship Preference: {{ $firstRow->enable_scholarship == '1' ? 'Ya' : 'Tidak' }}</p>

                                                    @if($firstRow->location_preference == 'Luar Bandung')
                                                        <p>Dorm Preference : {{ $firstRow->enabled_dorm == '1' ? 'Ya' : 'Tidak' }}</p>
                                                    @endif 
                                                </div>

                                                <div class="desc_recommendation" style="flex: 2; display: flex; gap: 16px; padding: 10px; justify-content: flex-start; align-items: stretch;">
                                                    @foreach($group as $index => $row)
                                                        @php
                                                            $rank = $index + 1;
                                                            $color = match($rank) {
                                                                1  => 'gold',
                                                                2 => 'silver',
                                                                3 => '#cd7f32',
                                                                default => '#f0f0f0'
                                                            }
                                                        @endphp
                                                        <div style="min-width: 320px; border: 1px solid #ddd; padding: 12px; border-radius: 6px;">
                                                            <div class="card_title">
                                                                <div class="rank" style="text-align: center; margin-bottom: 15px; padding: 10px;" >
                                                                    <span style="border: 2px solid {{ $color }}; padding: 10px; background-color: {{ $color }}"><b>Recommendation {{ $index + 1 }}</b></span>
                                                                </div>
                                                                <h2 style="margin: 0 0 6px; font-weight: bold; text-align:center; margin-bottom: 35px; height: 30px;">{{ $row->university_name }}</h2>
                                                            </div>
                                                            <div class="card_body">
                                                                <div class="img" style="text-align: center; margin-bottom: 30px;">
                                                                    <img src="/storage/{{ $row->unviersity_logo }}" style="height: 50px;">                                                                
                                                                </div>
                                                                <div class="more_detail" style="text-align: center;">
                                                                    <button class="btn btn-primary" style="padding: 5px;"><a href="{{ url('view/' . $row->university_id . '/' . $row->session_id) }}" style="text-decoration: none; color: white;">View More</a></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </section>
                            </main>
                        </div>
                    </div>
                </div>                                 
                @endif
            </div>
        </div>
    </div>
@endsection
