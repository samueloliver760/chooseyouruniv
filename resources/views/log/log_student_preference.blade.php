@extends('layouts.backend')
@section('title', 'Student Preference')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li class="active">
                    <strong>{{ __('masterdata.student_preference') }}</strong>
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
                        {{ __('masterdata.student_preference') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="logStudentPre" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>{{ __('masterdata.student_name') }}</th>
                                            <th>{{ __('masterdata.location_preference') }}</th>
                                           <th>{{ __('masterdata.province_name') }}</th>
                                            <th>{{ __('masterdata.city_name') }}</th>
                                            <th>{{ __('masterdata.university_type') }}</th>
                                            <th>{{ __('masterdata.major_name') }}</th>
                                            <th>{{ __('masterdata.other_major') }}</th>
                                            <th>{{__('masterdata.enabled_dorm')}}</th>
                                            <th>{{__('masterdata.enable_scholarship')}}</th>
                                            <th>{{ __('masterdata.priorty1') }}</th>
                                            <th>{{ __('masterdata.priorty2') }}</th>
                                            <th>{{ __('masterdata.priorty3') }}</th>
                                            <th>{{ __('masterdata.priorty4') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>{{ __('masterdata.student_name') }}</th>
                                            <th>{{ __('masterdata.location_preference') }}</th>
                                           <th>{{ __('masterdata.province_name') }}</th>
                                            <th>{{ __('masterdata.city_name') }}</th>
                                            <th>{{ __('masterdata.university_type') }}</th>
                                            <th>{{ __('masterdata.major_name') }}</th>
                                            <th>{{ __('masterdata.other_major') }}</th>
                                            <th>{{__('masterdata.enabled_dorm')}}</th>
                                            <th>{{__('masterdata.enable_scholarship')}}</th>
                                            <th>{{ __('masterdata.priorty1') }}</th>
                                            <th>{{ __('masterdata.priorty2') }}</th>
                                            <th>{{ __('masterdata.priorty3') }}</th>
                                            <th>{{ __('masterdata.priorty4') }}</th>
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
            $('#logStudentPre tfoot th').each(function () {
            var title = $(this).text();
            if (title != '') {
                $(this).html('<input type="text" class="form-control" placeholder="{{ __('masterdata.search') }} ' + title + '" style="width: 100%;" />');
            }

            if (title == 'Location') {
                $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="Luar Bandung"> Luar Bandung </option> <option value="Bandung"> Dalam Kota &nbsp; &nbsp; </option></select>');   
            }

            if (title == 'Region Name') {
                $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="Bandung"> Bandung </option> <option value="Jabodetabek"> Jabodetabek </option> <option value="Jawa Tengah"> Jawa Tengah </option><option value="Jawa Timur"> Jawa Timur </option><option value="Yogyakarta"> Yogyakarta</option></select>');   
            }

            if (title == 'University Type') {
                $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="PTS">PTS</option> <option value="PTN">PTN &nbsp; &nbsp; </option></select>');   
            }

            if (title == 'Priority 1' || title == 'Priority 2' || title == 'Priority 3' || title == 'Priority 4' || title == 'Priority 5') {
                $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="Reputasi">Reputasi</option> <option value="Fasilitas">Fasilitas</option><option value="Akreditasi Jurusan">Akreditasi Jurusan </option><option value="Lokasi"> Lokasi &nbsp; &nbsp; </option></select>');   
            }

            if (title == 'Opsi Asrama / Kos') {
                $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="1"> Yes </option> <option value="0"> No &nbsp; &nbsp; </option></select>');   
            }

            if (title = 'Opsi Beasiswa') {
                $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="1"> Yes </option> <option value="0"> No &nbsp; &nbsp; </option></select>');   
            }

        });
        var table = $("#logStudentPre").DataTable({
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
                "url": "/datatable/logStudentPreference",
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
            },{
                target: 1,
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
                className: 'vertical-align-middle dt-head-center dt-body-center' 
            }, {
                target: 8,
                className: 'vertical-align-middle dt-head-center dt-body-center' 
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
            }],

            columns: [{
                data: 'student_name',
                name: 'student_name',
            }, {
                data: 'location_preference',
                name: 'location_preference'
            }, {
                data: 'province_name',
                name: 'province_name'
            }, {
                data: 'city_name',
                name: 'city_name'
            },{
                data: 'university_type',
                name: 'university_type'
            }, {
                data: 'major_name',
                name: 'major_name'
            }, {
                data: 'other_major',
                name: 'other_major',
            },{
                data: 'enabled_dorm',
                name: 'enabled_dorm',
                render: function (data, type, full, meta) {
                    if (data == 0) {
                            return '<span class="label label-danger">{{ __('masterdata.active_no') }}</span>';
                    } else {
                            return '<span class="label label-success">{{ __('masterdata.active_yes') }}</span>';
                    }
                } 
            },{
                data: 'enable_scholarship',
                name: 'enable_scholarship',
                render: function (data, type, full, meta) {
                    if (data == 0) {
                            return '<span class="label label-danger">{{ __('masterdata.active_no') }}</span>';
                    } else {
                            return '<span class="label label-success">{{ __('masterdata.active_yes') }}</span>';
                    }
                } 
            },{
                data: 'priority_1',
                name: 'priority_1'
            }, {
                data: 'priority_2',
                name: 'priority_2'
            }, {
                data: 'priority_3',
                name: 'priority_3'
            }, {
                data: 'priority_4',
                name: 'priority_4'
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