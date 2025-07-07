@extends('layouts.backend')
@section('title', 'Calculation')
@section('content')
<style>
    .collapsible-link {
        width: 100%;
        position: relative;
        text-align: left;
    }

    .collapsible-link::before {
        content: "\f107";
        position: absolute;
        top: 50%;
        right: 0.8rem;
        transform: translateY(-50%);
        display: block;
        font-family: "FontAwesome";
        font-size: 1.1rem;
    }

    .collapsible-link[aria-expanded="true"]::before {
        content: "\f106";
    }

    math {
        font-size: 18px;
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
                <li>
                        <strong>{{ __('fitur1.calculation_topsis') }}</strong>
                    </span>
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
                            {{ __('fitur1.calculation_topsis') }}
                        </h1>
                    </div>
                    <div class="card-pf-body">
                        <div id="accordionExample" class="accordion shadow">
                                <div class="card">
                                    <div id="headingOne" class="card-header bg-white shadow-sm border-0">
                                        <h2 class="mb-0">
                                        <button type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne"
                                            class="btn btn-link text-dark font-weight-bold text-uppercase collapsible-link">
                                            {{ __('fitur1.filter_awal') }}
                                        </button>
                                        </h2>
                                    </div>
                                    <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample" class="collapse">
                                        <div class="card-body p-5">
                                        <h2><b>{{ __('fitur1.filter_awal') }}</b></h2>
                                        <p>{{ __('fitur1.desc_filter_awal') }}</p>
                                        <table id="univ_filter" class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('masterdata.university_name') }}</th>
                                                    <th>{{ __('masterdata.university_accreditation') }}</th>
                                                    <th>{{__('masterdata.univ_address')}}</th>
                                                     <th>{{__('masterdata.province_name')}}</th>
                                                      <th>{{__('masterdata.city_name')}}</th>
                                                     <th>{{__('masterdata.coordinate')}}</th>
                                                     <th>{{__('masterdata.univ_ranking')}}</th>

                                                </tr>
                                            </thead>
                                            <tbody>     
                                                <tr>                                  
                                                @foreach ($logfa as $lfa)
                                                    <th style="font-weight: normal;">{{ $lfa->university_name}}</th>
                                                    <th style="font-weight: normal;">{{ $lfa->university_accreditation }}</th>     
                                                    <th style="font-weight: normal;">{{$lfa->university_address}}</th>      
                                                    <th style="font-weight: normal;">{{ $lfa->province_name }}</th>     
                                                    <th style="font-weight: normal;">{{$lfa->city_name}}</th>        
                                                    <th style="font-weight: normal;">{{$lfa->university_coordinate}}</th>     
                                                    <th style="font-weight: normal;">{{$lfa->university_ranking}}</th>                                                          
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div id="headingTwo" class="card-header bg-white shadow-sm border-0">
                                        <h2 class="mb-0">
                                        <button type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo"
                                            class="btn btn-link collapsed text-dark font-weight-bold text-uppercase collapsible-link">
                                            {{ __('fitur1.haversine') }}
                                        </button>
                                        </h2>
                                    </div>
                                    <div id="collapseTwo" aria-labelledby="headingTwo" data-parent="#accordionExample" class="collapse">
                                        <div class="card-body p-5">
                                            <h2><b>{{ __('fitur1.header_one') }}</b></h2>  
                                            <p>{{ __('fitur1.desc_header_one') }}</p>
                                            <table id="univ_pre_coordinate" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('masterdata.university_name') }}</th>
                                                        <th>{{ __('masterdata.langituate') }}</th>
                                                        <th>{{ __('masterdata.longitute') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>                                       
                                                    @foreach ($logfh as $lfh)
                                                        <th style="font-weight: normal;">{{ $lfh->university_name }}</th>
                                                        <th style="font-weight: normal;">{{ $lfh->univ_lang }}</th>
                                                        <th style="font-weight: normal;">{{ $lfh->univ_long }}</th>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tbody>
                                                </tbody>
                                            </table>

                                            <h2><b>{{ __('fitur1.header_two') }}</b></h2>
                                            <p>{{ __('fitur1.desc_header_two') }}</p>
                                            <img width="300" src="{{ asset('images/rumus_3.png') }}" alt=" logo"/>
                                            <p></p>
                                                <table id="univ_radians" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('masterdata.university_name') }}</th>
                                                            <th>{{ __('masterdata.langituate') }}</th>
                                                            <th>{{ __('masterdata.longitute') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                       
                                                        @foreach ($logfh as $lfh)
                                                            <th style="font-weight: normal;">{{ $lfh->university_name }}</th>
                                                            <th style="font-weight: normal;">{{ $lfh->lang_radians}}</th>
                                                            <th style="font-weight: normal;">{{ $lfh->long_radians }}</th>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            
                                            <h2><b>{{ __('fitur1.header_three') }}</b></h2>
                                            <p>{{ __('fitur1.desc_header_three') }}</p>
                                                <b><math xmlns="http://www.w3.org/1998/Math/MathML"><mo>&#x25b3;</mo><mi>l</mi><mi>a</mi><mi>t</mi><mo>&#xA0;</mo><mo>=</mo><mi>L</mi><mi>i</mi><mi>n</mi><mi>t</mi><mi>a</mi><mi>n</mi><mi>g</mi><mo>&#xA0;</mo><mi>P</mi><mi>T</mi><mo>-</mo><mo>&#xA0;</mo><mi>L</mi><mi>i</mi><mi>n</mi><mi>t</mi><mi>a</mi><mi>n</mi><mi>g</mi><mo>&#xA0;</mo><mi>T</mi><mi>T</mi></math></b> &nbsp; untuk lintang. <br><br>
                                                <b><math xmlns="http://www.w3.org/1998/Math/MathML"><mo>&#x25b3;</mo><mi>l</mi><mi>o</mi><mi>n</mi><mi>g</mi><mo>&#xA0;</mo><mo>=</mo><mi>B</mi><mi>u</mi><mi>j</mi><mi>u</mi><mi>r</mi><mo>&#xA0;</mo><mi>P</mi><mi>T</mi><mo>-</mo><mo>&#xA0;</mo><mi>B</mi><mi>u</mi><mi>j</mi><mi>u</mi><mi>r</mi><mo>&#xA0;</mo><mi>T</mi><mi>T</mi></math></b>&nbsp; untuk bujur

                                                <table id="univ_subr" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('masterdata.university_name') }}</th>
                                                            <th>{{ __('masterdata.langituate') }}</th>
                                                            <th>{{ __('masterdata.longitute') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                       
                                                        @foreach ($logfh as $lfh)
                                                            <th style="font-weight: normal;">Tempat tinggal ke {{ $lfh->university_name}}</th>
                                                            <th style="font-weight: normal;">{{ $lfh->subr_lang}}</th>
                                                            <th style="font-weight: normal;">{{ $lfh->subr_long }}</th>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                    <tbody>
                                                    </tbody>
                                                </table>

                                            <h2><b>Haversine</b></h2>
                                            <p>{{ __('fitur1.desc_header_four') }}</p>
                                            <img width="700" src="{{ asset('images/rumus_4.png') }}" alt=" logo"/> <br>
                                            <img width="300" src="{{ asset('images/rumus_5.png') }}" alt=" logo"/> <br>
                                            <img width="150" src="{{ asset('images/rumus_6.png') }}" alt=" logo"/> <br>

                                                <table id="univ_haversine" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('masterdata.university_name') }}</th>
                                                            <th>a</th>
                                                            <th>c</th>
                                                            <th>{{ __('masterdata.university_distance') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                       
                                                        @foreach ($logfh as $lfh)
                                                            <th style="font-weight: normal;">Tempat tinggal ke {{ $lfh->university_name }}</th>
                                                            <th style="font-weight: normal;">{{ $lfh->a_value}}</th>
                                                            <th style="font-weight: normal;">{{ $lfh->c_value }}</th>
                                                            <th style="font-weight: normal;">{{ $lfh->d_value}} km</th>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                                                                                    
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div id="headingThree" class="card-header bg-white shadow-sm border-0">
                                        <h2 class="mb-0">
                                        <button type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false"
                                            aria-controls="collapseThree"
                                            class="btn btn-link collapsed text-dark font-weight-bold text-uppercase collapsible-link">
                                            TOPSIS Calculation</button>
                                        </h2>
                                    </div>
                                    <div id="collapseThree" aria-labelledby="headingThree" data-parent="#accordionExample" class="collapse">
                                        <div class="card-body p-5">

                                            <h2><b>{{ __('fitur1.topsis_one') }}</b></h2>
                                            <p>All category will be adjusted as follows:</p>
                                            <div style="display: flex; gap: 50px;">
                                                <div>
                                                    <h4>Location</h4>
                                                    <table class="table table-striped table-bordered table-hover" style="width: 150px;">
                                                        <thead>
                                                            <tr>
                                                                <th>Distance</th>
                                                                <th>Weight</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>0-3 km</td>
                                                                <td>5</td>
                                                            </tr>
                                                            <tr>
                                                                <td>0-6 km</td>
                                                                <td>4</td>
                                                            </tr>
                                                            <tr>
                                                                <td>0-9 km</td>
                                                                <td>3</td>
                                                            </tr>
                                                            <tr>
                                                                <td>0-12 km</td>
                                                                <td>2</th>
                                                            </tr>
                                                            <tr>
                                                                <td>0-15 km</td>
                                                                <td>1</th>
                                                            </tr>
                                                            <tr>
                                                                <td>> 15 km</td>
                                                                <td>1</th>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div>
                                                    <h4>Major Accredication</h4>
                                                    <table class="table table-striped table-bordered table-hover" style="width: 200px;">
                                                        <thead>
                                                            <tr>
                                                                <th>Accredication Score</th>
                                                                <th>Weight</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>A atau Unggul</td>
                                                                <td>5</td>
                                                            </tr>
                                                            <tr>
                                                                <td>B atau Baik Sekali</td>
                                                                <td>3</th>
                                                            </tr>
                                                            <tr>
                                                                <td>C atau Baik</td>
                                                                <td>1</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div>
                                                    <h4>Facilities</h4>
                                                    <table class="table table-striped table-bordered table-hover" style="width: 200px;">
                                                        <thead>
                                                            <tr>
                                                                <th>Number of Facilities</th>
                                                                <th>Weight</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>13-15</td>
                                                                <td>5</td>
                                                            </tr>
                                                            <tr>
                                                                <td>10-12</td>
                                                                <td>4</th>
                                                            </tr>
                                                            <tr>
                                                                <td>7-9</td>
                                                                <td>3</td>
                                                            </tr>
                                                            <tr>
                                                                <td>4-6</td>
                                                                <td>2</td>
                                                            </tr>
                                                            <tr>
                                                                <td>< 4</td>
                                                                <td>1</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div>
                                                    <h4>Reputation (Accredication)</h4>
                                                    <table class="table table-striped table-bordered table-hover" style="width: 200px;">
                                                        <thead>
                                                            <tr>
                                                                <th>Accredication Score</th>
                                                                <th>Weight</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>A atau Unggul</td>
                                                                <td>5</td>
                                                            </tr>
                                                            <tr>
                                                                <td>B atau Baik Sekali</td>
                                                                <td>3</th>
                                                            </tr>
                                                            <tr>
                                                                <td>C atau Baik</td>
                                                                <td>1</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div>
                                                    <h4>Reputation (Ranking)</h4>
                                                    <table class="table table-striped table-bordered table-hover" style="width: 200px;">
                                                        <thead>
                                                            <tr>
                                                                <th>Ranking</th>
                                                                <th>Weight</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1-1000</td>
                                                                <td>5</td>
                                                            </tr>
                                                            <tr>
                                                                <td>1001-5000</td>
                                                                <td>4</th>
                                                            </tr>
                                                            <tr>
                                                                <td>5000-10000/td>
                                                                <td>3</td>
                                                            </tr>
                                                             <tr>
                                                                <td>10000-25000</td>
                                                                <td>2</td>
                                                            </tr>
                                                              <tr>
                                                                <td>> 25000</td>
                                                                <td>1</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <p>The results of the weight adjustment are as follows:</p>
                                            <table id="univ_pre_coordinate" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('masterdata.university_name') }}</th>
                                                        <th>{{ __('masterdata.reputation') }}</th>
                                                        <th>{{ __('masterdata.facilities') }}</th>
                                                        <th>{{ __('masterdata.location') }}</th>
                                                        <th>{{ __('masterdata.major_accreditation') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($logtopsis as $lt)
                                                        <tr>
                                                            <td>{{ $lt->university_name }}</td>
                                                            <td>{{ $lt->reputation_rating }}</td>
                                                            <td>{{ $lt->facilities_rating }}</td>
                                                            <td>{{ $lt->location_rating }}</td>
                                                            <td>{{ $lt->accredication_rating}}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                            <h2><b>{{ __('fitur1.topsis_two') }}</b></h2>
                                            <p>All ratings in each category will be normalized using the following formula:</p><br>
                                            <img width="200" src="{{ asset('images/rumus_11.png') }}" alt=" logo"/>
                                             <table id="univ_pre_coordinate" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('masterdata.category_name') }}</th>
                                                        <th>{{ __('masterdata.result') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>{{ __('masterdata.reputation') }}</td>
                                                            <td>{{ $lt->reputation_nk}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('masterdata.facilities') }}</td>
                                                            <td>{{ $lt->facilities_nk}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('masterdata.location') }}</td>
                                                            <td>{{ $lt->location_nk}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('masterdata.major_accreditation') }}</td>
                                                            <td>{{ $lt->accredication_nk}}</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <h2><b>{{ __('fitur1.topsis_three') }}</b></h2>
                                            <p>Each category of all alternative university will be normalized using the formula:</p><br>
                                            <img width="150" src="{{ asset('images/rumus_12.png') }}" alt=" logo"/>
                                                <table id="univ_alt_normal" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('masterdata.university_name') }}</th>
                                                            <th>{{ __('masterdata.reputation') }}</th>
                                                            <th>{{ __('masterdata.facilities') }}</th>
                                                            <th>{{ __('masterdata.location') }}</th>
                                                            <th>{{ __('masterdata.major_accreditation') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($logtopsis as $lt)
                                                            <tr>
                                                                <td>{{ $lt->university_name}}</td>
                                                                <td>{{ $lt->reputation_na}}</td>
                                                                <td>{{ $lt->facilities_na }}</td>
                                                                <td>{{ $lt->location_na }}</td>
                                                                <td>{{ $lt->accredication_na}}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>

                                            <h2><b>{{ __('fitur1.topsis_four') }}</b></h2>
                                            <p>
                                                The results of the alternative normalization in each category will be multiplied by the priority weight that has been determined by the student previously using the following formula: <br><br>
                                            </p>
                                            <img width="200" src="{{ asset('images/rumus_10.png') }}" alt=" logo"/>
                                             <table id="univ_mktb" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('masterdata.university_name') }}</th>
                                                            <th>{{ __('masterdata.reputation') }}</th>
                                                            <th>{{ __('masterdata.facilities') }}</th>
                                                            <th>{{ __('masterdata.location') }}</th>
                                                            <th>{{ __('masterdata.major_accreditation') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($logtopsis as $lt)
                                                            <tr>
                                                                <td>{{ $lt->university_name }}</td>
                                                                <td>{{ $lt->facilities_mktb}}</td>
                                                                <td>{{ $lt->location_mktb }}</td>
                                                                <td>{{ $lt->accredication_mktb }}</td>
                                                                <td>{{ $lt->reputation_mktb }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>

                                            <h2><b>{{ __('fitur1.topsis_five') }}</b></h2>
                                            <p>
                                                The results of the previous weighted decision matrix will be analyzed to determine the positive and negative ideal solutions based on each category. This determination takes into account the type of criteria, namely <i>Benefit</i> dan <i>Cost</i>:
                                            </p>
                                            <p><i>Benefit:</i> The higher the value, the better (example: Reputation, Facilities, Environment, and Major Accreditation).</p>
                                            <p><i>Cost:</i> The lower the value, the better (example: Location).</p>
                                            <p>
                                                In the <b>positive solution</b> (best case situation), the <i>benefit</i> category is taken from the maximum value, while the <i>cost</i> category is taken from the minimum value.<br>
                                                On the other side, in the <b>negative solution</b> (worst case situation), the <i>benefit</i> category is taken from the minimum value, and the <i>cost</i> category is taken from the maximum value.
                                            </p>

                                            <table id="univ_solusi_kategori" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('masterdata.category_name') }}</th>
                                                        <th>{{ __('masterdata.solution+') }}</th>
                                                        <th>{{ __('masterdata.solution-') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>{{ __('masterdata.reputation') }}</td>
                                                        <td>{{$lt->reputation_pos}}</td>
                                                        <td>{{$lt->reputation_neg}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('masterdata.facilities') }}</td>
                                                        <td>{{$lt->facilities_pos}}</td>
                                                        <td>{{$lt->facilities_neg}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('masterdata.location') }}</td>
                                                        <td>{{$lt->location_pos}}</td>
                                                        <td>{{$lt->location_neg}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('masterdata.major_accreditation') }}</td>
                                                        <td>{{$lt->accredication_pos}}</td>
                                                        <td>{{$lt->accredication_neg}}</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <h2><b>{{ __('fitur1.topsis_six') }}</b></h2>
                                            <p>
                                                Each alternative will be calculated its distance to the <b>positive solution</b> (best situation) and <b>negative solution</b> (worst situation). This calculation uses the results of the positive and negative solutions in each category, as well as the normalized decision matrix that has been multiplied by weights. The formula used is as follows: </p>                                             <br>
                                            <img width="500" src="{{ asset('images/rumus_8.png') }}" alt=" logo"/>
                                            <table id="univ_solusi_alt" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('masterdata.university_name') }}</th>
                                                        <th>{{ __('masterdata.solution+') }}</th>
                                                        <th>{{ __('masterdata.solution-') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($logtopsis as $lt)
                                                        <tr>
                                                            <td>{{ $lt->university_name }}</td>
                                                            <td>{{ $lt->solusi_positif }}</td>
                                                            <td>{{ $lt->solusi_negatif}}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                            <h2><b>{{ __('fitur1.topsis_seven') }}</b></h2>
                                            <table id="univ_distance" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                <p>
                                                    The final step in the TOPSIS method is to calculate the level of closeness of each alternative to the ideal solution. This closeness is calculated based on the distance of the alternative to the positive and negative solutions using the following formula:                                                </p>  
                                                <img width="150" src="{{ asset('images/rumus_9.png') }}" alt=" logo"/>

                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('masterdata.university_name') }}</th>
                                                            <th>{{ __('masterdata.result_alt') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($logtopsis as $lt)
                                                            <tr>
                                                                <td>{{ $lt->university_name}}</td>
                                                                <td>{{ $lt->distance }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                            </table>

                                            <h2><b>{{ __('fitur1.topsis_eight') }}</b></h2>
                                            <table id="univ_final" class="table table-striped table-bordered table-hover" style="margin-top: 20px;">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('masterdata.university_name') }}</th>
                                                        <th>{{ __('masterdata.result_alt') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($topsis_detail as $td)
                                                        <tr>
                                                            <td>{{ $td->university_name}}</td>
                                                            <td>{{ $td->result_score }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
