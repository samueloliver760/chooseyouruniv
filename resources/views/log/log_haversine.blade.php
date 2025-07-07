@extends('layouts.backend')
@section('title', 'Log Haversine')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li class="active">
                    <strong>{{ __('masterdata.log_haversine') }}</strong>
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
                        {{ __('masterdata.log_haversine') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="logHaversineTable" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>{{ __('masterdata.session_id') }}</th>
                                            <th>{{__('masterdata.student_name')}}</th>
                                            <th>{{ __('masterdata.university_name') }}</th>
                                            <th>{{ __('masterdata.langituate') }}</th>
                                            <th>{{ __('masterdata.longitute') }}</th>
                                            <th>{{ __('masterdata.lang_radians') }}</th>
                                            <th>{{ __('masterdata.long_radians') }}</th>
                                            <th>{{ __('masterdata.subr_lang') }}</th>
                                            <th>{{ __('masterdata.subr_long') }}</th>
                                            <th>{{ __('masterdata.a_value') }}</th>
                                            <th>{{ __('masterdata.c_value') }}</th>
                                            <th>{{ __('masterdata.d_value') }}</th>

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
        var table = $("#logHaversineTable").DataTable({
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
                "url": "/datatable/logHaversine",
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
            }],

            columns: [{
                data: 'session_id',
                name: 'session_id',
            },{
                data: 'student_name',
                name: 'student_name',
            },{
                data: 'university_name',
                name: 'university_name'
            }, {
                data: 'univ_lang',
                name: 'univ_lang'
            }, {
                data: 'univ_long',
                name: 'univ_long'
            }, {
                data: 'lang_radians',
                name: 'lang_radians'
            }, {
                data: 'long_radians',
                name: 'long_radians'
            }, {
                data: 'subr_lang',
                name: 'subr_lang'
            }, {
                data: 'subr_long',
                name: 'subr_long'
            }, {
                data: 'a_value',
                name: 'a_value'
            }, {
                data: 'c_value',
                name: 'c_value'
            }, {
                data: 'd_value',
                name: 'd_value'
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