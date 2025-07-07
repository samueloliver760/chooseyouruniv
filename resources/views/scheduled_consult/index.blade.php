@extends('layouts.backend')
@section('title', 'Scheduled Consult')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li active>
                        <strong><a href="{{ url('scheduled_consult') }}" style="color: black">{{ __('fitur2.scheduled_consult') }}</a></strong>
                    </span>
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
                    {{ __('fitur2.scheduled_consult') }}
                </h1>
            </div>
            <div class="card-pf-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="column-title"><h3>{{ __('fitur2.pending') }}</h3></div>
                        <hr>
                        <div id="pending" class="card-column">
                            @foreach($consult as $cst) 
                                @if ($cst->schedule_status === "Menunggu")
                                <div class="card">
                                    <div class="card-header" style="justify-content: space-between">
                                        <div style="justify-content: center; padding: 5px; text-align: center;">
                                            {{ __('fitur2.consult_id') }}: <strong>{{ $cst->schedule_id}}</strong>
                                        </div>
                                        @if ($cst->schedule_status === "Menunggu")
                                            <span style="padding: 4px; background-color: yellow; border-radius: 4px; padding: 5px; font-size: 13px;" >
                                                {{ __('fitur2.status_2') }}
                                            </span>                                                
                                        @endif
                                    </div>
                                    @php
                                        $language = Carbon\Carbon::setLocale(session('language_switched') == 'en' ? 'en' : 'id');
                                    @endphp
                                    <div class="card-body">
                                        <div class="detail">
                                            <p class="card-text">{{ __('fitur2.date') }}: {{ Carbon\Carbon::parse($cst->available_date)->translatedFormat('d F Y')}}</p>
                                            <p class="card-text">{{ __('fitur2.place') }}: {{$cst->consult_place }}</p>
                                            <p class="card-text">{{ __('fitur2.time') }}: {{ date('H:i', strtotime( $cst->start_time )) }} - {{ date('H:i', strtotime( $cst->end_time )) }} </p>
                                            <p class="card-text">{{ __('fitur2.student') }}: {{ $cst->all_students }}</p>                                          
                                        </div>
                                            @if (Auth::user()->user_role_id === 'R-002') 
                                                <div class="action">
                                                    <a href="#" id="cancel" class="btn btn-warning" data-id="{{ $cst->schedule_id }}" data-available="{{ $cst->availability_id }}">{{ __('fitur2.cancel') }}</a>
                                                </div>
                                            @else 
                                                <div class="action">
                                                    <a href="#" id="accept" class="btn btn-primary"  data-id="{{ $cst->schedule_id }}" data-available="{{ $cst->availability_id }}"> {{ __('fitur2.accept') }}</a>
                                                    <a href="#" id="unavailable" class="btn btn-warning" data-id="{{ $cst->schedule_id }}" data-available="{{ $cst->availability_id }}">{{ __('fitur2.unavailable') }}</a>
                                                </div>
                                            @endif
                                    </div>
                                </div>
                                
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="column-title"><h3>{{ __('fitur2.active') }}</h3></div>
                        <hr>
                        <div id="active" class="card-column">
                            @foreach($consult as $cst) 
                                @if ($cst->schedule_status === "Aktif")
                                <div class="card">
                                    <div class="card-header" style="justify-content: space-between">
                                        <div style="justify-content: center; padding: 5px; text-align: center;">
                                            {{ __('fitur2.consult_id') }}: <strong>{{ $cst->schedule_id}}</strong>
                                        </div>
                                        @if ($cst->schedule_status === "Aktif")
                                            <span style="padding: 4px; background-color: yellowgreen; border-radius: 4px; padding: 5px; text-align: right;" >
                                                {{ __('fitur2.active')}}
                                            </span>                                                
                                        @endif
                                    </div>

                                    <div class="card-body">
                                        <div class="detail">
                                            <p class="card-text">{{ __('fitur2.date') }}: {{ Carbon\Carbon::parse($cst->available_date)->translatedFormat('d F Y')}}</p>
                                            <p class="card-text">{{ __('fitur2.place') }}: {{$cst->consult_place }}</p>
                                            <p class="card-text">{{ __('fitur2.time') }}: {{ date('H:i', strtotime( $cst->start_time )) }} - {{ date('H:i', strtotime( $cst->end_time )) }} </p>
                                            <p class="card-text">{{ __('fitur2.student') }}: {{ $cst->all_students }}</p>                                             
                                        </div>
                                        <div class="action">
                                            @if (Auth::user()->user_role_id === 'R-002') 
                                                <div class="action">
                                                    <a href="#" id="cancel" class="btn btn-warning" data-id="{{ $cst->schedule_id }}" data-available="{{ $cst->availability_id }}">{{ __('fitur2.cancel') }}</a>
                                                </div>
                                            @else 
                                                <div class="action">
                                                    <a href="#" id="finish" class="btn btn-success"  data-id="{{ $cst->schedule_id }}" data-available="{{ $cst->availability_id }}"> {{ __('fitur2.finish') }}</a>
                                                    <a href="#" id="unavailable" class="btn btn-warning" data-id="{{ $cst->schedule_id }}" data-available="{{ $cst->availability_id }}">{{ __('fitur2.unavailable') }}</a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="column-title"><h3>{{ __('fitur2.finished') }}</h3></div>
                        <hr>
                        <div id="finished" class="card-column"></div>
                             @foreach($consult as $cst) 
                                @if ($cst->schedule_status === "Selesai")
                                <div class="card">
                                    <div class="card-header" style="justify-content: space-between">
                                        <div style="justify-content: center; padding: 5px; text-align: center;">
                                            {{ __('fitur2.consult_id') }}: <strong>{{ $cst->schedule_id}}</strong>
                                        </div>
                                        @if ($cst->schedule_status === "Selesai")
                                            <span style="padding: 4px; background-color: lightblue; border-radius: 4px; padding: 5px; text-align: right;" >
                                                {{ __('fitur2.finish')}}
                                            </span>                                                
                                        @endif
                                    </div>

                                    <div class="card-body">
                                        <div class="detail">
                                            <p class="card-text">{{ __('fitur2.date') }}: {{ Carbon\Carbon::parse($cst->available_date)->translatedFormat('d F Y')}}</p>
                                            <p class="card-text">{{ __('fitur2.place') }}: {{$cst->consult_place }}</p>
                                            <p class="card-text">{{ __('fitur2.time') }}: {{ date('H:i', strtotime( $cst->start_time )) }} - {{ date('H:i', strtotime( $cst->end_time )) }} </p>
                                            <p class="card-text">{{ __('fitur2.student') }}: {{ $cst->all_students }}</p>                                             
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                    </div>

                @if(Auth::user()->user_role_id != 'R-002')
                    <div class="col-md-3">
                        <div class="column-title"><h3>{{ __('fitur2.cancel') }}</h3></div>
                        <hr>
                            <div id="cancel" class="card-column">
                            @foreach($consult as $cst) 
                                @if ($cst->schedule_status === "Batal oleh Siswa")
                                    <div class="card">
                                        <div class="card-header" style="justify-content: space-around;">
                                        <div style="justify-content: left; padding: 5px; text-align: left;">
                                            {{ __('fitur2.consult_id') }}: <strong>{{ $cst->schedule_id}}</strong>
                                        </div>
                                            @if ($cst->schedule_status === "Batal oleh Siswa")
                                                <span style="padding: 4px; background-color: red; border-radius: 4px; padding: 5px; text-align: right;" >
                                                    {{ __('fitur2.cancel_student') }}
                                                </span>                                                
                                            @endif
                                        </div>

                                        <div class="card-body">
                                            <div class="detail">
                                                <p class="card-text">{{ __('fitur2.date') }}: {{ Carbon\Carbon::parse($cst->available_date)->translatedFormat('d F Y')}}</p>
                                                <p class="card-text">{{ __('fitur2.place') }}: {{$cst->consult_place }}</p>
                                                <p class="card-text">{{ __('fitur2.time') }}: {{ date('H:i', strtotime( $cst->start_time )) }} - {{ date('H:i', strtotime( $cst->end_time )) }} </p>
                                                <p class="card-text">{{ __('fitur2.student') }}: {{ $cst->all_students }}</p>                                             
                                            </div>
                                        </div>
                                    </div>

                                @elseif ($cst->schedule_status === "Batal oleh Guru")
                                    <div class="card">
                                        <div class="card-header" style="justify-content: space-around">
                                        <div style="justify-content: center; padding: 5px; text-align: center;">
                                            {{ __('fitur2.consult_id') }}: <strong>{{ $cst->schedule_id}}</strong>
                                        </div>
                                            @if ($cst->schedule_status === "Batal oleh Guru")
                                                <span style="padding: 4px; background-color: red; border-radius: 4px; padding: 5px; text-align: right;" >
                                                    {{__('fitur2.cancel_teacher') }}
                                                </span>                                                
                                            @endif
                                        </div>

                                        <div class="card-body">
                                            <div class="detail">
                                                <p class="card-text">{{ __('fitur2.date') }}: {{ Carbon\Carbon::parse($cst->available_date)->translatedFormat('d F Y')}}</p>
                                                <p class="card-text">{{ __('fitur2.place') }}: {{$cst->consult_place }}</p>
                                                <p class="card-text">{{ __('fitur2.time') }}: {{ date('H:i', strtotime( $cst->start_time )) }} - {{ date('H:i', strtotime( $cst->end_time )) }} </p>
                                                <p class="card-text">{{ __('fitur2.student') }}: {{ $cst->all_students }}</p>                                             
                                            </div>
                                        </div>
                                    </div>                              
                                @endif
                            @endforeach
                            </div>
                    </div>
                @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
    <script>
        window.lang = {
            success_approve: "Status konsultasi menjadi aktif !",
            successAdd: "{{ __('masterdata.success') }}",
            changestatus_success: "{{ __('fitur2.status_accept') }}",
            changestatus_finish: "{{ __('fitur2.status_finish') }}",
            changestatus_cancel: "{{ __('fitur2.status_cancel') }}"
    };

        $(document).on('click', '#accept', function() {
            const schedule_id = $(this).data('id');
            const availabiliy_id = $(this).data('available');

            $.ajax({
                url: '/consult_schedule/accept/' + schedule_id + '/' + availabiliy_id,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },

                success: function(response) {
                    const card = $('button[data-id="' + schedule_id + '"][data-available="' + availabiliy_id + '"]').closest('.card');
                    $('#active').append(card);

                    swal.fire({
                        icon: "success",
                        title: window.lang.successAdd,
                        text: window.lang.changestatus_success,
                        confirmButtonText: 'Ok',
                    }).then(function(){ 
                        location.reload();
                        }
                    );
                    
                },
                erorr: function() {
                    console.log('Gagal memperbarui status');
                }
            })
        });

        $(document).on('click', '#finish', function() {
            const schedule_id = $(this).data('id');
            const availabiliy_id = $(this).data('available');

            $.ajax({
                url: '/consult_schedule/finish/' + schedule_id + '/' + availabiliy_id,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },

                success: function(response) {
                    const card = $('button[data-id="' + schedule_id + '"][data-available="' + availabiliy_id + '"]').closest('.card');
                    $('#finished').append(card);

                    swal.fire({
                        icon: "success",
                        title: window.lang.successAdd,
                        text: window.lang.changestatus_finish,
                        confirmButtonText: 'Ok',
                    }).then(function(){ 
                        location.reload();
                        }
                    );
                    
                },
                erorr: function() {
                    console.log('Gagal memperbarui status');
                }
            })
        });

        $(document).on('click', '#cancel', function() {
            const schedule_id = $(this).data('id');
            const availabiliy_id = $(this).data('available');

            $.ajax({
                url: '/consult_schedule/cancel/' + schedule_id + '/' + availabiliy_id,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },

                success: function(response) {
                    const card = $('button[data-id="' + schedule_id + '"][data-available="' + availabiliy_id + '"]').closest('.card');
                    $('#cancel').append(card);

                    swal.fire({
                        icon: "success",
                        title: window.lang.successAdd,
                        text: window.lang.changestatus_cancel,
                        confirmButtonText: 'Ok',
                    }).then(function(){ 
                        location.reload();
                        }
                    );
                    
                },
                erorr: function() {
                    console.log('Gagal memperbarui status');
                }
            })
        });

        $(document).on('click', '#unavailable', function() {
            const schedule_id = $(this).data('id');
            const availabiliy_id = $(this).data('available');

            $.ajax({
                url: '/consult_schedule/unavailable/' + schedule_id + '/' + availabiliy_id,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },

                success: function(response) {
                    const card = $('button[data-id="' + schedule_id + '"][data-available="' + availabiliy_id + '"]').closest('.card');
                    $('#cancel').append(card);

                    swal.fire({
                        icon: "success",
                        title: window.lang.successAdd,
                        text: window.lang.changestatus_cancel,
                        confirmButtonText: 'Ok',
                    }).then(function(){ 
                        location.reload();
                        }
                    );
                    
                },
                erorr: function() {
                    console.log('Gagal memperbarui status');
                }
            })
        });
    </script>
@endsection