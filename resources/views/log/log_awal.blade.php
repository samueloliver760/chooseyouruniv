@extends('layouts.backend')
@section('title', 'Log Filter Awal')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li class="active">
                    <strong>{{ __('masterdata.log_awal') }}</strong>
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
                        {{ __('masterdata.log_awal') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="logAwalTable" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>{{ __('masterdata.session_id') }}</th>
                                            <th>{{__('masterdata.student_name')}}</th>
                                            <th>{{ __('masterdata.university_name') }}</th>
                                            <th>{{ __('masterdata.university_ppdikti_code') }}</th>
                                            <th>{{ __('masterdata.university_accreditation') }}</th>
                                            <th>{{__('masterdata.university_ranking')}}</th>
                                            <th>{{ __('masterdata.ut_name') }}</th>
                                            <th>{{ __('masterdata.province_name') }}</th>
                                            <th>{{ __('masterdata.city_name') }}</th>
                                            <th>{{ __('masterdata.univ_address') }}</th>
                                            <th>{{ __('masterdata.is_available_scholarship') }}</th>
                                            <th>{{ __('masterdata.is_dorm_avilable') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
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
        var table = $("#logAwalTable").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            stateSave: true,
            stateDuration: 5,
            lengthMenu: [[10,50,75,-1], [10,50,75,"All"]],
            pageLength: 10,
            order: [[0, 'asc']],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/logFilterAwal",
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
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                targets: 1,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 2,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 3,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 4,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 5,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 6,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 7,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 8,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 9,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 10,
                className: 'vertical-align-middle dt-head-center dt-body-center' 
            }, {
                target: 11,
                className: 'vertical-align-middle dt-head-center dt-body-center' 
            }],

            columns: [{
                data: 'session_id',
                name: 'session_id',
            },{
                data: 'student_name',
                name: 'student_name'
            },
            {
                data: 'university_name',
                name: 'university_name'
            },{
                data: 'university_ppdikti_code',
                name: 'university_ppdikti_code',
            },{
                data: 'university_accreditation',
                name: 'university_accreditation',
            },{
                data: 'university_ranking',
                name: 'university_ranking',
            },{
                data: 'university_type',
                name: 'university_type',
            },{
                data: 'province_name',
                name: 'province_name',
            },{
                data: 'city_name',
                name: 'city_name',
            },{
                data: 'university_address',
                name: 'university_address',
            },{
                data: 'is_available_scholarship',
                name: 'is_available_scholarship',
                render: function (data, type, full, meta) {
                    if (data == 0) {
                            return '<span class="label label-danger">{{ __('masterdata.active_no') }}</span>';
                    } else {
                            return '<span class="label label-success">{{ __('masterdata.active_yes') }}</span>';
                    }
                } 
            },{
                data: 'dorm_avillable',
                name: 'dorm_avillable',
                 render: function (data, type, full, meta) {
                    if (data == 0) {
                            return '<span class="label label-danger">{{ __('masterdata.active_no') }}</span>';
                    } else {
                            return '<span class="label label-success">{{ __('masterdata.active_yes') }}</span>';
                    }
                } 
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
    });
</script>
@endsection