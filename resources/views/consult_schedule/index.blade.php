@extends('layouts.backend')
@section('title', 'Consult Schedule')
@section('content')
<div class="row row-cards-pf">
    <div class="row-cards-pf card-pf">
        <ol class="breadcrumb">
            <li>
                <a href="{{ url('home') }}" style="color: black">Dashboard</a>
            </li>
            <li class="active">
                   <strong><a href="{{ url('consult_schedule') }}" style="color: black">{{ __('fitur2.consult_schedule') }}</a></strong> 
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
                    {{ __('fitur2.consult_schedule') }}
                </h1>
            </div>
            <div class="card-pf-body">
    <div id="accordion">
        <div class="card">
            <div class="card-header">
            <a class="card-link" data-toggle="collapse" href="#collapseOne" style="text-decoration: none; color:black;font-size:15px;">
                {{ __('fitur2.title_desc') }}
            </a>
            </div>
            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                <div class="card-body" style="font-size: 13px;">
                    {{ __('fitur2.color') }}: <br>  
                    <ul>
                        <li>🟩 =  {{ __('fitur2.green_desc') }}</li>
                        <li>🟦 = {{ __('fitur2.blue_desc') }}</li>
                        <li>🟥 =  {{ __('fitur2.red_desc') }}</li>
                        <li>🟪 =  {{ __('fitur2.purple_desc') }}</li>
                        <li>⬜ = {{ __('fitur2.grey_desc') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div> 
    
                <div id='calendar'></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
    <div class="midal-dialog">
        <form action="" method="post">
            @csrf
            <input type="hidden" name="avilability_id" id="availability_id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookingModalLabel">Booking Konsultasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <p>Apakah anda ingin memesan sesi berikut ?</p>
                    <ul>
                        <li><strong>Mulai:</strong><span id="booking-start"></span></li>
                        <li><strong>Selesai:</strong><span id="booking-end"></span></li>
                    </ul>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Ya</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
@section('script')
<script>
    window.currentStudentId = "{{ $currentStudentId }}";
    window.lang = {
        validationError: "{{ __('message.validation_error') }}",
        successAdd: "{{ __('masterdata.success') }}",
        successDesc: "{{ __('masterdata.success_message') }}",
        redWarning: "{{ __('fitur2.red_warning') }}",
        chooseStudent: "{{ __('fitur2.choose_student') }}",
        no_empty: "{{ __('fitur2.no_empty') }}",
        confirmation_error: "{{ __('fitur2.confirm_error') }}",
        no_same: "{{ __('fitur2.no_same') }}",
        success_booking: "{{ __('fitur2.success_consult') }}",
        warning_confirmation: "{{ __('fitur2.warning_waiting') }}",
        today: "{{ __('fitur2.today') }}",
        confirm: "{{ __('fitur2.confirmation') }}",
        past_schedule: "{{ __('fitur2.past_schedule') }}"
    };


    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                headerToolbar: {
                    left: 'today',
                    center: 'title',
                    right: 'prev,next',
                },
                buttonText: {
                    today: window.lang.today,
                },
                allDaySlot: false,
                hiddenDays: [0,6],
                slotMinTime: "07:00:00",
                slotMaxTime: "17:00:00",
                height: "auto",
                events: {
                    url: '/consult_schedule/show',
                    failure: function() {
                        alert('Gagal load data dari server');
                    },
                    success: function(data) {
                        console.log('Data berhasil dimuat: ', data);
                    }
                },

                eventDidMount: function(info) {
                    const now = new Date();
                    const eventStart = new Date (info.event.start);

                    if (eventStart < now) {
                        info.el.style.backgroundColor = '#d3d3d3';
                        info.el.style.borderColor = '#a9a9a9';
                        info.el.style.color = 'black';
                    }        
                },
                eventClick: function(info) {
                    const now = new Date();
                    const eventStart = new Date (info.event.start);

                    if (eventStart < now) {
                        swal.fire({
                            icon: 'error',
                            title: window.lang.confirmation_error,
                            text: window.lang.past_schedule,
                        })
                        return;
                    }

                    if (info.event.extendedProps.availability_status == 0) {
                        swal.fire({
                            icon: 'error',
                            title: window.lang.confirmation_error,
                            text: window.lang.redWarning,
                        })
                        return;
                    }

                    if (info.event.extendedProps.schedule_status == 'Menunggu') {
                    
                        swal.fire({
                            icon: 'error',
                            title: window.lang.confirmation_error,
                            text: window.lang.warning_confirmation,
                        })
                        return;
                    }
                    const options = {
                        year: "numeric",
                        month: "long",
                        day: "numeric",
                        };


                    const locale = '{{ session("language_switched") == "en" ? "en" : "id-ID" }}';
                    const tanggal = info.event.start.toLocaleDateString(locale, options);

                    const jam_mulai = info.event.start.toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false,
                    });

                    const jam_selesai = info.event.end.toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false,
                    });

                    const lokasi = info.event.extendedProps.place;
                    const guru = info.event.extendedProps.teacher;
                    let consult_type;

                    if ('{{ session("language_switched") == "en"}}' && info.event.extendedProps.consult_type == "Kelompok") {
                        consult_type = "Group"
                    }

                    else if ('{{ session("language_switched") == "en"}}' && info.event.extendedProps.consult_type == "Individu") {
                        consult_type = "Individual"
                    }

                    else if ('{{ session("language_switched") == "in"}}' && info.event.extendedProps.consult_type == "Individu") {
                        consult_type = "Individu"
                    }

                    else {
                        consult_type = "Kelompok"
                    }

                    const availability_id = info.event.id;
                    const schedule_status = info.event.extendedProps.schedule_status;

                    console.log(availability_id);

                    swal.fire({
                        title: '{{ __('fitur2.confirm_booking') }}',
                        html: `
                            <p>{{__('fitur2.confirmation_booking')}}</p>
                            <div style='text-align:center'>
                                <p>{{__('fitur2.date')}}: ${tanggal} </p>
                                <p>{{__('fitur2.time')}}: ${jam_mulai} - ${jam_selesai}</p>
                                <p>{{__('fitur2.location')}}: ${lokasi}</p>
                                <p>{{ __('fitur2.teacher') }}: ${guru}</p>
                                <p>{{ __('fitur2.type_consult') }}: ${consult_type}</p>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: window.lang.confirm,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.post('/consult_schedule/store', {
                                student_id: window.currentStudentId,
                                availability_id: info.event.id,
                            })
                            .then(response => {
                                if (response.data.status == 1) {
                                    swal.fire({
                                        icon: "success",
                                        title: window.lang.successAdd,
                                        text: window.lang.success_booking,
                                        confirmButtonText: 'Ok',
                                }). then(function() {
                                    window.location.replace('scheduled_consult');
                                });
                                } else {
                                    swal.fire({
                                        icon: "error",
                                        title: "Gagal",
                                        text: response.data.message || "Terjadi kesalahan saat booking.",
                                    });
                                }
                            })
                            .catch(error => {
                                console.error(error);
                                swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: "Terjadi kesalahan jaringan atau server.",
                                });
                            });
                        }
                    });


                },
                firstDay: 1,
                titleFormat: {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                },
                dayHeaderFormat: {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                },
                locale: '{{ session('language_switched') == 'en' ? 'en' : 'id' }}',
                slotLabelFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
            });
        calendar.render();
    });

</script>
@endsection