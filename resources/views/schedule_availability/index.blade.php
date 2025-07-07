@extends('layouts.backend')
@section('title', 'Schedule Availability')
@section('content')
<div class="row row-cards-pf">
    <div class="row-cards-pf card-pf">
        <ol class="breadcrumb">
            <li>
                <a href="{{ url('home') }}" style="color: black">Dashboard</a>
            </li>
            <li>
                    <a href="{{ url('schedule_availability') }}" style="color: black">{{ __('fitur2.schedule_availability') }}</a>
                </span>
            </li>
            <li class="active">
                <strong>{{ __('fitur2.list_schedule_availability') }}</strong>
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
                    {{ __('fitur2.list_schedule_availability') }}
                </h1>
            </div>
            <div class="card-pf-body">
                <div class="row">
                    <div class="col-md-12">
                        <a href="{{ url('/schedule_availability/create') }}" class="btn btn-default btn">
                            <i class="fa fa-plus-square"></i>&nbsp;&nbsp;&nbsp;{{ __('fitur2.create_schedule_availability') }}

                        </a>
                    </div>
                </div>
                <div class="row">
                    <p>&nbsp;</p>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="availabilityTable" class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('fitur2.action') }}</th>
                                        <th>{{ __('fitur2.name') }}</th>
                                        <th>{{ __('fitur2.date') }}</th>
                                        <th>{{ __('fitur2.place') }}</th>
                                        <th>{{ __('fitur2.start_time') }}</th>
                                        <th>{{ __('fitur2.end_time') }}</th>
                                        <th>{{ __('fitur2.status') }}</th>
                                        <th>{{ __('fitur2.created_at') }}</th>
                                        <th>{{ __('fitur2.updated_at') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th></th>
                                        <th>{{ __('fitur2.name') }}</th>
                                        <th>{{ __('fitur2.date') }}</th>
                                        <th>{{ __('fitur2.place') }}</th>
                                        <th>{{ __('fitur2.start_time') }}</th>
                                        <th>{{ __('fitur2.end_time') }}</th>
                                        <th>{{ __('fitur2.status') }}</th>
                                        <th>{{ __('fitur2.created_at') }}</th>
                                        <th>{{ __('fitur2.updated_at') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
    <script>
            window.lang = {
        noData: "{{ __('masterdata.no_data') }}",
        lengthData: "{{ __('masterdata.lenght_data') }}",
        infoEmpty: "{{ __('masterdata.infoEmpty') }}",
        info1: "{{ __('masterdata.info_1') }}",
        info2: "{{ __('masterdata.info_2') }}",
        info3: "{{ __('masterdata.info_3') }}",
        info4: "{{ __('masterdata.info_4') }}",
        info5: "{{ __('masterdata.info_5') }}",
        info6: "{{ __('masterdata.info_6') }}",
        successDesc: "{{ __('masterdata.success_message_roles') }}",
        successAdd: "{{ __('masterdata.success') }}",

    };


    $(document).ready(function () {
        $('#availabilityTable tfoot th').each(function () {
            var title = $(this).text();
            if (title != '') {
                $(this).html('<input type="text" class="form-control" placeholder="{{ __('masterdata.search') }} ' + title + '" style="width: 100%;" />');
            }

            if (title == 'Created At' || title == 'Dibuat') {
                $(this).html('<input type="text" class="datepicker form-control" placeholder="{{ __('masterdata.search') }} ' + title + '" style="width: 100%;" />');
            }

            if (title == 'Date' || title == 'Tanggal') {
                $(this).html('<input type="text" class="datepicker form-control" placeholder="{{ __('masterdata.search') }} ' + title + '" style="width: 100%;" />');
            }

            if (title == 'Updated_At' || title == 'Diperbarui') {
                $(this).html('<input type="text" class="datepicker form-control" placeholder="{{ __('masterdata.search') }} ' + title + '" style="width: 100%;" />');       
            }

            if (title == 'Tanggal' || title == 'Date    ') {
                $(this).html('<input type="text" class="datepicker form-control" placeholder="{{ __('masterdata.search') }} ' + title + '" style="width: 100%;" />');       
            }

            if (title == 'Status') {
                $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="0"> {{ __('fitur2.status_0') }} </option> <option value="1"> {{ __('fitur2.status_1') }} &nbsp; &nbsp; </option><option value="2"> {{ __('fitur2.status_2') }} &nbsp; &nbsp; </option><option value="3"> {{ __('fitur2.status_3') }} &nbsp; &nbsp; </option></select>');   
            }

            if (title == 'Tipe Konsultasi' || title == 'Consult Type') {
                $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="Individu"> {{ __('fitur2.individual') }} </option> <option value="Kelompok"> {{ __('fitur2.group') }} &nbsp; &nbsp; </option></select>');   
            }
        });

        var table = $("#availabilityTable").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            stateSave: true,
            stateDuration: 5,
            lengthMenu: [[10,50,75,-1], [10,50,75,"All"]],
            pageLength: 10,
            order: [[2, 'asc']],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/availability",
                "type": "POST",
                dataSrc: function (json) {
                    return json.data;
                },
                error: function (xhr, error, code) {
                    console.log('Datatable ajax error: ', error, code);
                }
            },
            language: {
                emptyTable: window.lang.noData,
                lengthMenu: "_MENU_ " + window.lang.lengthData,
                infoEmpty: window.lang.infoEmpty,
                info: window.lang.info1 + "_START_" + window.lang.info2 + "_END_" + window.lang.info3 + "_TOTAL_" + window.lang.info4,
                infoFiltered: "(" + window.lang.info5 + " _MAX_" + window.lang.info6 + ")",
            },

            columnDefs: [{
                targets: 0,
                className: 'vertical-align-middle dt-head-center dt-body-center table-view-pf-action'
            }, {
                targets: 1,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                targets: 2,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                targets: 3,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                targets: 4,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                targets: 5,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                targets: 6,
                className: 'vertical-align-middle dt-head-center dt-body-center' 
            },{
                targets: 7,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }],

            columns: [{
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }, {
                data: 'teacher_name',
                name: 'teacher_name',
            }, {
                data: 'available_date',
                name: 'available_date',
            }, {
                data: 'consult_place',
                name: 'consult_place',
            },{
                data: 'start_time',
                name: 'start_time',
            }, {
                data: 'end_time',
                name: 'end_time'
            },{
                data: 'availability_status',
                name: 'availability_status',
                render: function (data, type, full, meta) {
                    if (data == 0) {
                        return '<span class="label label-danger">{{ __('fitur2.status_0') }}</span>';
                    } 
                    
                    if (data == 1) {
                        return '<span class="label label-success">{{ __('fitur2.status_1') }}</span>';                        
                    }

                    if (data == 2) {
                        return '<span class="label label-info">{{ __('fitur2.status_2') }}</span>';                        
                    }
                    else {
                        return '<span class="label label-warning">{{ __('fitur2.status_3') }}</span>';
                    }
                }
            }, {
                data: 'created_at',
                name: 'created_at',
            }, {
                data: 'updated_at',
                name: 'updated_at',
            }]
        });

        table.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup', function() {
                event.preventDefault();

                if (event.keyCode === 13) {
                    var keyword = this.value;

                    if (that.search() !== keyword) {
                        that 
                            .search(keyword)
                            .draw();
                    }
                }
            });

            $('select', this.footer()).on('change', function() {
                event.preventDefault();

                var keyword = this.value;

                if (that.search() !== keyword) {
                    that
                        .search(keyword)
                        .draw();
                }
            });
        });

        $("tfoot .datepicker").datepicker({
            language: 'id',
            autoclose: true,
            endDate: "0d",
            format: "yyyy-mm-dd",
            todayHighlight: true,
            weekStart: 1,
        });
    });

    var deleteAvailability = function (me) {
        swal.fire({
            title: '{{ __('masterdata.ays_message') }}',
            text: '{{__('masterdata.ays_submessage') }}',
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes",
            showLoaderOnConfirm: true,
            preConfirm: () => {
                _deleteAvailability(me)
            }
        })
    };

    var _deleteAvailability = function (me) {
        var recordID = me.data('record-id');

        axios.delete("/schedule_availability/" + recordID) 
            .then(function (response) {
                if (response.data.status == 1) {
                    console.log('Swal should appear now');
                    swal.fire({
                        title: window.lang.successAdd,
                        text: response.data.message,
                        icon: "success", 
                        confirmButtonText: 'Ok'
                    });  
                    $('#availabilityTable').DataTable().ajax.reload(null, false);
                }

                else {
                    swal.fire({
                        icon: 'error',
                        title: "Oops!",
                        text: response.data.message,
                        confirmButtonText: 'Ok'         
                    });
                }
            })

            .catch(function (error) {
                console.log('Caught error:', error);
                switch (error.response) {
                    case 422:
                        swal.fire({
                            title: "Oops!",
                            text: 'Failed form validation. Please check your input.',
                            icon: "error"
                        });
                        break;
                    case 500:
                    swal.fire({
                            title: "Oops!",
                            text: 'Something went wrong.',
                            icon: "error"
                        });
                        break;
                    }
                });
    };
    </script>
@endsection