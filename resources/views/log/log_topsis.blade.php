@extends('layouts.backend')
@section('title', 'Log TOPSIS')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li class="active">
                    <strong>{{ __('masterdata.topsis_calculation') }}</strong>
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
                        {{ __('masterdata.topsis_calculation') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="logTopsis" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>{{__('masterdata.session_id')}}</th>
                                            <th>{{__('masterdata.student_name')}}</th>
                                            <th>{{__('masterdata.university_name')}}</th>
                                            <th>{{__('masterdata.reputation_rating_new')}}</th>
                                            <th>{{__('masterdata.facilities_rating_new')}}</th>
                                            <th>{{__('masterdata.location_rating')}}</th>
                                            <th>{{__('masterdata.accredication_rating')}}</th>
                                            <th>{{__('masterdata.reputation_nk')}}</th>
                                            <th>{{__('masterdata.facilities_nk')}}</th>
                                            <th>{{__('masterdata.location_nk')}}</th>
                                            <th>{{__('masterdata.accredication_nk')}}</th>
                                            <th>{{__('masterdata.reputation_na')}}</th>
                                            <th>{{__('masterdata.facilities_na')}}</th>
                                            <th>{{__('masterdata.location_na')}}</th>
                                            <th>{{__('masterdata.accredication_na')}}</th>
                                            <th>{{__('masterdata.reputation_mktb')}}</th>
                                            <th>{{__('masterdata.facilities_mktb')}}</th>
                                            <th>{{__('masterdata.location_mktb')}}</th>
                                            <th>{{__('masterdata.accredication_mktb')}}</th>
                                            <th>{{__('masterdata.reputation_pos')}}</th>
                                            <th>{{__('masterdata.facilities_pos')}}</th>
                                            <th>{{__('masterdata.location_pos')}}</th>
                                            <th>{{__('masterdata.accredication_pos')}}</th>
                                            <th>{{__('masterdata.reputation_neg')}}</th>
                                            <th>{{__('masterdata.facilities_neg')}}</th>
                                            <th>{{__('masterdata.location_neg')}}</th>
                                            <th>{{__('masterdata.accredication_neg')}}</th>
                                            <th>{{__('masterdata.solusi_positif')}}</th>
                                            <th>{{__( 'masterdata.solusi_negatif')}}</th>
                                            <th>{{__('masterdata.distance')}}</th>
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
        var table = $("#logTopsis").DataTable({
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
                "url": "/datatable/logTopsis",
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
            },  {
                target: 8,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 9,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 10,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 11,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 12,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 13,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 14,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 15,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 16,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 17,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 18,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 19,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 20,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 21,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 22,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 23,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 24,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 25,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            },{
                target: 26,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            },],

            columns: [{
                data: 'session_id',
                name: 'session_id',
            },{
                data: 'student_name',
                name: 'student_name',
            },{
                data: 'university_name',
                name: 'university_name',
            },{
                data: 'reputation_rating',
                name: 'reputation_rating',
            },{
                data: 'facilities_rating',
                name: 'facilities_rating',
            },{
                data: 'location_rating',
                name: 'location_rating',
            },{
                data: 'accredication_rating',
                name: 'accredication_rating',
            },{
                data: 'reputation_nk',
                name: 'reputation_nk',
            },{
                data: 'facilities_nk',
                name: 'facilities_nk',
            },{
                data: 'location_nk',
                name: 'location_nk',
            },{
                data: 'accredication_nk',
                name: 'accredication_nk',
            },{
                data: 'reputation_na',
                name: 'reputation_na',
            },{  
                data: 'facilities_na',
                name: 'facilities_na',
            },{ 
                data: 'location_na',
                name: 'location_na', 
            },{  
                data: 'accredication_na',
                name: 'accredication_na',
            },{ 
                data: 'reputation_mktb',
                name: 'reputation_mktb',
            },{
                data: 'facilities_mktb',
                name: 'facilities_mktb',
            },{
                data: 'location_mktb',
                name: 'location_mktb', 
            },{ 
                data: 'accredication_mktb',
                name: 'accredication_mktb',
            },{  
                data: 'reputation_pos',
                name: 'reputation_pos', 
            },{ 
                data: 'facilities_pos',
                name: 'facilities_pos',
            },{
                data: 'location_pos',
                name: 'location_pos',
            },{
                data: 'accredication_pos',
                name: 'accredication_pos',
            },{
                data: 'reputation_neg',
                name: 'reputation_neg',
            },{
                data: 'facilities_neg',
                name: 'facilities_neg',
            },{
                data: 'location_neg',
                name: 'location_neg',
            },{
                data: 'accredication_neg',
                name: 'accredication_neg',
            },{
                data: 'solusi_positif',
                name: 'solusi_positif',
            },{
                data: 'solusi_negatif',
                name: 'solusi_negatif',
            },{
                data: 'distance',
                name: 'distance',
            }],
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