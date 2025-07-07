@extends('layouts.backend')
@section('title', 'University Major')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                        <a href="{{ url('univ_major') }}" style="color: black">{{ __('masterdata.univ_major') }}</a>
                    </span>
                </li>
                <li class="active">
                    <strong>{{ __('masterdata.list_univ_major') }}</strong>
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
                        {{ __('masterdata.list_univ_major') }}
                    </h1>
                </div>
                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/univ_major/create') }}" class="btn btn-default btn">
                                <i class="fa fa-plus-square"></i>&nbsp;&nbsp;&nbsp;{{ __('masterdata.create_univ_major') }}

                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <p>&nbsp;</p>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="univMajorTable" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>{{ __('masterdata.action') }}</th>
                                            <th>{{ __('masterdata.university_name') }}</th>
                                            <th>{{ __('masterdata.major_name') }}</th>
                                            <th>{{ __('masterdata.major_accreditation') }}</th>
                                            <th>{{ __('masterdata.snbp_capacity') }}</th>
                                            <th>{{ __('masterdata.snbt_capacity') }}</th>
                                            <th>{{ __('masterdata.mandiri_capacity') }}</th>
                                            <th>{{ __('masterdata.required_portofolio') }}</th>
                                            <th>{{ __('masterdata.is_active') }}</th>
                                            <th>{{ __('masterdata.created_at') }}</th>
                                            <th>{{ __('masterdata.updated_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th></th>
                                            <th>{{ __('masterdata.university_name') }}</th>
                                            <th>{{ __('masterdata.major_name') }}</th>
                                            <th>{{ __('masterdata.major_accreditation') }}</th>
                                            <th>{{ __('masterdata.snbp_capacity') }}</th>
                                            <th>{{ __('masterdata.snbt_capacity') }}</th>
                                            <th>{{ __('masterdata.mandiri_capacity') }}</th>
                                            <th>{{ __('masterdata.required_portofolio') }}</th>
                                            <th>{{ __('masterdata.is_active') }}</th>
                                            <th>{{ __('masterdata.created_at') }}</th>
                                            <th>{{ __('masterdata.updated_at') }}</th>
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
        $('#univMajorTable tfoot th').each(function () {
            var title = $(this).text();
            if (title != '') {
                $(this).html('<input type="text" class="form-control" placeholder="{{ __('masterdata.search') }} ' + title + '" style="width: 100%;" />');
            }

            if (title == 'Created At' || title == 'Dibuat') {
                $(this).html('<input type="text" class="datepicker form-control" placeholder="{{ __('masterdata.search') }} ' + title + '" style="width: 100%;" />');
            }

            if (title == 'Updated_At' || title == 'Diperbarui') {
                $(this).html('<input type="text" class="datepicker form-control" placeholder="{{ __('masterdata.search') }} ' + title + '" style="width: 100%;" />');
            }

            if (title == 'Is Active' || title == 'Aktif') {
                $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="0"> {{ __('masterdata.active_no') }} </option> <option value="1"> {{ __('masterdata.active_yes') }} &nbsp; &nbsp; </option></select>');   
            }

            if (title == 'Membutuhkan Portofolio' || title == 'Required Portofolio') {
                 $(this).html('<select class="form-control" style="width: 100%;"> <option value=""> {{ __('masterdata.all') }} </option> <option value="0"> {{ __('masterdata.active_no') }} </option> <option value="1"> {{ __('masterdata.active_yes') }} &nbsp; &nbsp; </option></select>');                  
            }
        });

        var table = $("#univMajorTable").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            stateSave: true,
            stateDuration: 5,
            lengthMenu: [[10,50,75,-1], [10,50,75,"All"]],
            pageLength: 10,
            order: [[1, 'asc']],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/univ_major",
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
                target: 2,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 3,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            },{
                target: 4,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            },{
                target: 5,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            },{
                target: 6,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }, {
                target: 7,
                className: 'vertical-align-middle dt-head-center dt-body-center' 
            }, {
                target: 8,
                className: 'vertical-align-middle dt-head-center dt-body-center' 
            },{
                target: 9,
                className: 'vertical-align-middle dt-head-center dt-body-left'                 
            }, {
                target: 10,
                className: 'vertical-align-middle dt-head-center dt-body-left' 
            }],

            columns: [{
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }, {
                data: 'university_name',
                name: 'university_name',
            },{
                data: 'major_name',
                name: 'major_name',
            }, {
                data: 'univ_major_accreditation',
                name: 'univ_major_accreditation',
            },{
                data: 'snbp_capacity',
                name: 'snbp_capacity',
            },{
                data: 'snbt_capacity',
                nane: 'snbt_capacity',
            },{
                data: 'mandiri_capacity',
                name: 'mandiri_capacity',
            },{
                data: 'required_portofolio',
                name: 'required_portofolio',
                render: function (data, type, full, meta) {
                    if (data == 0) {
                            return '<span class="label label-danger">{{ __('masterdata.active_no') }}</span>';
                    } else {
                            return '<span class="label label-success">{{ __('masterdata.active_yes') }}</span>';
                    }
                }
            },{
                data: 'univ_major_active',
                name: 'univ_major_active',
                render: function (data, type, full, meta) {
                    if (data == 0) {
                            return '<span class="label label-danger">{{ __('masterdata.active_no') }}</span>';
                    } else {
                            return '<span class="label label-success">{{ __('masterdata.active_yes') }}</span>';
                    }
                }
            },
            {
                data: 'created_at',
                name: 'created_at'
            }, {
                data: 'updated_at',
                name: 'updated_at'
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

    var deleteUnivMajor = function (me) {
        swal.fire({
            title: '{{ __('masterdata.ays_message') }}',
            text: '{{__('masterdata.ays_submessage') }}',
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes",
            showLoaderOnConfirm: true,
            preConfirm: () => {
                _deleteUnivMajor(me)
            }
        })
    };

    var _deleteUnivMajor = function (me) {
        var recordID = me.data('record-id');

        axios.delete("/univ_major/" + recordID) 
            .then(function (response) {
                if (response.data.status == 1) {
                    console.log('Swal should appear now');
                    swal.fire({
                        title: window.lang.successAdd,
                        text: response.data.message,
                        icon: "success", 
                        confirmButtonText: 'Ok'
                    });  
                    $('#univMajorTable').DataTable().ajax.reload(null, false);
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