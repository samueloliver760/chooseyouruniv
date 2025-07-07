@extends('layouts.backend')
@section('title', 'Consult Note')
<style>
    * {
  box-sizing: border-box;
  padding: 0;
  margin: 0;
}

body {
  background-color: #303032;
}

main {
  display: grid;
  grid-template-columns: 1fr repeat(12, minmax(auto, 60px)) 1fr;
  grid-gap: 40px;
  padding: 20px 0;
}

.text--medium {
  font-family: "Open Sans", sans-serif;
  font-size: 16px;
  line-height: 20px;
  font-weight: 400;
  color: #ecf0f1;
}

.cards {
  grid-column: 2 / span 12;
  display: grid;
  grid-template-columns: repeat(12, minmax(auto, 150px));
  grid-gap: 50px;
}

.card {
  grid-column-end: span 3;
  display: flex;
  flex-direction: column;
  background-color: #39393b;
  cursor: pointer;
  transition: all 0.3s ease 0s;
}

.card:hover {
  transform: translateY(-7px);
}

.card__content {
  padding: 20px;
  border: 2px solid black;
  border-radius: 5px;
}

.card__title {
  margin-bottom: 10px;
  font-size: 20px;
}

.card__info {
  display: flex;
  align-self: end;
  align-items: center;
  margin-bottom: 15px;
}

.card__price {
  margin-left: auto;
  padding: 5px 20px;
  background-color: #303032;
  border-radius: 20px;
}

@media only screen and (max-width: 1000px) {
  .card {
    grid-column-end: span 6;
  }
}

@media only screen and (max-width: 700px) {
  main {
    grid-gap: 20px;
  }
  .card {
    grid-column-end: span 12;
  }
}

@media only screen and (max-width: 500px) {
  main {
    grid-template-columns: 10px repeat(6, 1fr) 10px;
    grid-gap: 10px;
  }
  .cards {
    grid-column: 2 / span 6;
    grid-template-columns: repeat(6, 1fr);
    grid-gap: 20px;
  }
  .card {
    grid-column-end: span 6;
  }
}


</style>
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li class="active">
                       <strong><a href="{{ url('consult_note') }}" style="color: black">{{ __('fitur3.consult_note') }}</a></strong>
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
                        {{ __('fitur3.consult_note') }}
                    </h1>
                </div>

                @if (Auth::user()->user_role_id != 'R-002') 
                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/consult_note/create') }}" class="btn btn-default btn">
                                <i class="fa fa-plus-square"></i>&nbsp;&nbsp;&nbsp;{{ __('fitur3.create_note') }}
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <p>&nbsp;</p>
                    </div>

                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label id="labelName">{{ __('fitur3.student_name') }}</label><span style="color: red;">*</span>
                                <select name="nameList" id="nameList" class="form-control">
                                    <option value="" selected>Select Student</option>
                                    <option value="all_student">All student</option>
                                    @foreach ($student as $std)
                                        <option value={{ $std->student_id }}>{{ $std->student_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label id="label_date">{{ __('fitur3.month') }}</label><span style="color: red;">*</span>
                                <div class="input-group-date" id="dateList">
                                    <input class="form-control" name="tanggalNote" id="tanggalNote" autocomplete="off" placeholder="Select Month">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <button type="button" class="btn btn-primary" style="margin-top: 25px" id="btnFilter" onclick="search()" ><i class="fa fa-search fa-fw"></i>&nbsp; Search</button> &nbsp; &nbsp;
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="consultNoteRecap" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>{{ __('fitur3.action') }}</th>
                                            <th>{{ __('fitur3.consult_date') }}</th>
                                            <th>{{ __('fitur3.student_name') }}</th>
                                            <th>{{ __('fitur3.consult_topic') }}</th>
                                            <th>{{ __('fitur3.consult_desc') }}</th>
                                            <th>{{ __('fitur3.consult_summary') }}</th>                                    
                                            <th>{{ __('fitur3.created_at') }}</th>
                                            <th>{{ __('fitur3.updated_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                 <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <main>
                                <section class="cards">
                                @foreach($note_student as $ns) 
                                <div class="card">
                                    <div class="card__content">
                                        <p class="card__title text--medium" style="color: black; font-weight:bold;">
                                            {{ $ns->note_topic }}
                                        </p>
                                        <div class="card__info" style="font-size: 13px;">
                                            <div class="desc">
                                                <p>{!! Str::limit($ns->note_description, 70, '...') !!}</p>
                                            </div>
                                        </div>
                                        <div class="card__footer" style="border-top: 2px dashed black;">
                                            <br>
                                            <div class="created_at" style="display: flex; ">
                                               <i class="fa fa-clock-o" style="font-size: 20px; margin-right: 10px;"></i>
                                               <p class="text--medium" style="color: black; font-size: 13px;">{{ Carbon\Carbon::parse($ns->created_at)->translatedFormat('d F Y H:i')}}</p>                                           
                                            </div>
                                            <div class="updated_at" style="display: flex; margin-bottom: 10px;">
                                               <i class="fa fa-refresh" style="font-size: 20px; margin-right: 10px;"></i>
                                               <p class="text--medium" style="color: black;font-size: 13px">{{ Carbon\Carbon::parse($ns->updated_at)->translatedFormat('d F Y H:i')}}</p>                                           
                                            </div>
                                            <div class="more_detail" style="text-align: center;">
                                                <button class="btn btn-primary" style="padding: 5px;"><a href="{{ url('consult_note/' . $ns->note_id . '/view') }}" style="text-decoration: none; color: white;">View More</a></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </section>
                            </main>
                        </div>
                    </div>
                </div>               
                @endif 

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
        chooseMonth: "{{ __('fitur3.choose_month') }}"

    };


    $(document).ready(function () {
        $('#consultNoteRecap tfoot th').each(function () {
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

        });


        $("#tanggalNote").datepicker({
            clearBtn: true,
            format: "MM yyyy",             
            autoclose: true,
            minViewMode: 1,                 
            endDate: "0d",
            changeYear: true,
            calendarWeeks: true,
            toggleActive: true,
            language: 'en'                 
        });

    });

    $('#nameList').off('change');

    function search() {
        if ($.fn.DataTable.isDataTable('#consultNoteRecap')) {
            $('#consultNoteRecap').DataTable().clear().destroy();
        }
        
        var table = $("#consultNoteRecap").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            stateSave: true,
            stateDuration: 5,
            lengthMenu: [[10,50,75,-1], [10,50,75,"All"]],
            pageLength: 10,
            order: [[6, 'desc']],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/consult_note",
                "type": "POST",
                data: function (data) {
                    data.student_name = $('#nameList option:selected').val();
                    data.available_date = $('#tanggalNote').val();
                },
                dataSrc: function (json) {
                    return json.data;
                },
                error: function (xhr, error, code) {
                    console.log('Datatable ajax error: ', error, code);
                },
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
                className: 'vertical-align-middle dt-head-center dt-body-center table-view-pf-action',
            }, {
                targets: 1,
                className: 'vertical-align-middle dt-head-center dt-body-left',
            }, {
                targets: 2,
                className: 'vertical-align-middle dt-head-center dt-body-left',
            }, {
                targets: 3,
                className: 'vertical-align-middle dt-head-center dt-body-left',
            }, {
                targets: 4,
                className: 'vertical-align-middle dt-head-center dt-body-left',
            }, {
                targets: 5,
                className: 'vertical-align-middle dt-head-center dt-body-left',

            }, {
                targets: 6,
                className: 'vertical-align-middle dt-head-center dt-body-left',
            },{
                targets: 7,
                className: 'vertical-align-middle dt-head-center dt-body-left',
            }],

            columns: [{
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }, {
                data: 'available_date',
                name: 'table_avilabilities.available_date',
            },{
                data: 'student_name',
                name: 'table_student.student_name',
            },{
                data: 'note_topic',
                name: 'table_consult_note.note_topic',
            }, {
                data: 'note_description',
                name: 'table_consult_note.note_description',
            }, {
                data: 'note_summary',
                name: 'table_consult_note.note_summary',
            }, {
                data: 'created_at',
                name: 'table_consult_note.created_at',
            }, {
                data: 'updated_at',
                name: 'table_consult_note.updated_at',
            }]
        });

        
    }

    var deleteNote = function (me) {
        swal.fire({
            title: '{{ __('masterdata.ays_message') }}',
            text: '{{__('masterdata.ays_submessage') }}',
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes",
            showLoaderOnConfirm: true,
            preConfirm: () => {
                _deleteNote(me)
            }
        })
    };

    var _deleteNote = function (me) {
        var recordID = me.data('record-id');

        axios.delete("/consult_note/" + recordID) 
            .then(function (response) {
                if (response.data.status == 1) {
                    console.log('Swal should appear now');
                    swal.fire({
                        title: window.lang.successAdd,
                        text: response.data.message,
                        icon: "success", 
                        confirmButtonText: 'Ok'
                    });  
                    $('#consultNoteRecap').DataTable().ajax.reload(null, false);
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