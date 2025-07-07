@extends('layouts.backend')
@section('title', 'Recommendation')
@section('content')
<style>
    *:focus {
    outline: none !important;
    box-shadow: none !important;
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
    <div class="row eow-card-pf">
        <div class="col-xs-12">
            <div class="card-pf-body">
            <div class="step2">
                <div class="card-pf-body">
                    <div class="intro_header" style="text-align: center; margin-bottom: 15px;">
                        <h1>{{ __('fitur1.category_header') }}</h1>
                    </div>
                    <div id="accordion" style="display: flex; justify-content: center; ">
                        <div class="card" style="width: 600px;">
                            <div class="card-header">
                            <a class="card-link" data-toggle="collapse" href="#collapseOne" style="text-decoration: none; color:black;font-size:15px;">
                                {{ __('fitur1.category_info') }}
                            </a>
                            </div>
                            <div id="collapseOne" class="collapse" data-parent="#accordion">
                                <div class="card-body" style="font-size: 13px;">
                                    <ol style="margin: 10px;">
                                        <li>
                                            <b>Reputation (Reputasi)</b>  
                                            <p style="text-align: justify">
                                                How the university is recognized by public, industries, and other institutions in both local and national. A strong reputation can increase your changes for better networking, job opportunities, and social crediblitiy after graduation.
                                            </p>
                                        <li>
                                            <b>Facilities (Fasilitas)</b> 
                                            <p style="text-align: justify">
                                                How are the quality of resources and infrastructure does the university provide such as classroom, laboratories, internet access, library, dormitories, and others. Good facilities help support your studies and campus life.
                                            </p>
                                        <li><b>Location (Lokasi)</b> 
                                            <p style="text-align: justify">
                                                @if (session('univ_type') == 'Bandung')
                                                    How far is the university from your home. We'll calculate the distance from your home to each university. A closer campus may mean easier transportation, lower costs, and more comfort.
                                                @else
                                                    How strategic is the university's location. It'll be based on how accessible the city is, as well as the opportunities it offers such as internships, job opportunities, or networking.
                                                @endif
                                            </p>
                                        <li>
                                            <b>Major Accreditation (Akreditasi Jurusan)</b> 
                                            <p style="text-align: justify">
                                                How good is the academic program you're interested in.This looks at the accredication score of the specific major at a university. A highly accredited major usually reflects strong curriculum, qualified lectures, and good graduate outcomes.
                                            </p>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="intro_desc" style= "display:flex; justify-content: center; align-items:center;">
                        <form action="{{ route('after_category') }}" method="POST">
                        @csrf
                        <div class="intro_desc_container" style=" border: 2px solid black; padding: 15px; font-size: 15px; width: 600px; text-align:justify;">
                            <table style="width: 540px;">
                                <tr>
                                    <th></th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <td>{{ __('fitur1.1priority') }}</td>
                                    <td style="height: 70px;">
                                        <div class="form-group">
                                            <select name="rank_1" id="rank_1" class="form-control" data-rank="1" >
                                                <option value="0">{{ __('fitur1.1priority_ph') }} </option>
                                                @foreach ($category as $ctg)
                                                    <option value="{{$ctg->category_id}}">{{ $ctg->category_name }}</option>
                                                @endforeach
                                            </select>                                   
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ __('fitur1.2priority') }}</td>
                                    <td style="height: 70px;">
                                        <div class="form-group">
                                            <select name="rank_2" id="rank_2" class="form-control" data-rank="2">
                                                <option value="0">{{ __('fitur1.2priority_ph') }} </option>
                                                @foreach ($category as $ctg)
                                                    <option value="{{$ctg->category_id}}">{{ $ctg->category_name }}</option>
                                                @endforeach
                                            </select>                                   
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ __('fitur1.3priority') }}</td>
                                    <td style="height: 70px;">
                                        <div class="form-group">
                                            <select name="rank_3" id="rank_3" class="form-control" data-rank="3">
                                                <option value="0">{{ __('fitur1.3priority_ph') }} </option>
                                                @foreach ($category as $ctg)
                                                    <option value="{{$ctg->category_id}}">{{ $ctg->category_name }}</option>
                                                @endforeach
                                            </select>                                   
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ __('fitur1.4priority') }}</td>
                                    <td style="height: 70px;">
                                        <div class="form-group">
                                            <select name="rank_4" id="rank_4" class="form-control" data-rank="4">
                                                <option value="0">{{ __('fitur1.4priority_ph') }} </option>
                                                @foreach ($category as $ctg)
                                                    <option value="{{$ctg->category_id}}">{{ $ctg->category_name }}</option>
                                                @endforeach
                                            </select>                                   
                                        </div>
                                    </td>
                                </tr>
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
                            </table>
                            <div class="row" style="display:flex; justify-content:center; gap: 30px; margin-top: 30px;">
                                <a href="{{ url('/calculatior_rs/filtering') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.back') }}
                                </a>
                                <button type="submit" class="btn btn-success"><i class="fa fa-arrow-circle-right"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.next') }}</button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
    document.querySelectorAll(".form-control").forEach(select => {
        select.addEventListener("change", () => {
            const selectedValues = Array.from(document.querySelectorAll(".form-control"))
                .map(s => s.value);

            document.querySelectorAll(".form-control").forEach(select => {
                const currentValue = select.value;
                const options = select.querySelectorAll("option");

                options.forEach(option => {
                    if (option.value === "" || option.disabled) 
                        return;

                    if (!selectedValues.includes(option.value) || option.value === currentValue) {
                        option.hidden = false;
                    } else {
                        option.hidden = true;
                    }
                });
            });
        });
    });
</script>
@endsection