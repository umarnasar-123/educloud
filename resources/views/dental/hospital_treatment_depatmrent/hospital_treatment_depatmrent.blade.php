@extends('layout.main')
@section('title','Student Attendance')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <style>
            .modal-content {
                position: relative;
                display: flex;
                flex-direction: column;
                width: 170%;
                pointer-events: auto;
                background-color: #fff;
                background-clip: padding-box;
                border: 1px solid rgba(0,0,0,.2);
                border-radius: 0.3rem;
                outline: 0;
            }
            .t-Button--simple.t-Button--hot, .t-Button--simple.t-Button--hot .t-Icon {
                color: #0076df;
            }
            .t-Button--simple.t-Button--hot {
                box-shadow: 0 0 0 1px #0076df inset;
                background-color: #FFF;
            }

            element.style {
            }
            .t-Button--simple.t-Button--hot, .t-Button--simple.t-Button--hot .t-Icon {
                color: #0076df;
            }
            .t-Button--simple.t-Button--hot {
                box-shadow: 0 0 0 1px #0076df inset;
                background-color: #FFF;
            }
            .t-Button--stretch:last-child {
                margin-bottom: 0;
            }

            element.style {
            }
            .t-Button--simple.t-Button--hot, .t-Button--simple.t-Button--hot .t-Icon {
                color: #0076df;
            }
            .t-Button--simple.t-Button--hot {
                box-shadow: 0 0 0 1px #0076df inset;
                background-color: #FFF;
            }
            .t-Button--stretch:last-child {
                margin-bottom: 0;
            }
            .a-Button, .t-Button, .ui-button {
                border: none;
                text-shadow: none;
                border-radius: 2px;
                transition: background-color .2s ease,box-shadow .2s ease,color .2s ease;
            }
            .t-Button--small, .t-Button--tiny {
                min-width: 0;
            }
            .t-Button--small {
                font-size: 1.1rem;
                line-height: 0.6rem;
                padding: 0.4rem 0.8rem;
            }
            .t-Button--hot {
                font-weight: 700;
            }
            .t-Button {
                font-size: 1.2rem;
                line-height: 0.6rem;
                padding: 0.8rem 1.2rem;
                font-weight: 400;
            }

            element.style {
            }
            .t-Button--simple.t-Button--hot, .t-Button--simple.t-Button--hot .t-Icon {
                color: #0076df;
            }
            .t-Button--simple.t-Button--hot {
                box-shadow: 0 0 0 1px #0076df inset;
                background-color: #FFF;
            }
            .t-Button--stretch:last-child {
                margin-bottom: 0;
            }
            .a-Button, .t-Button, .ui-button {
                border: none;
                text-shadow: none;
                border-radius: 2px;
                transition: background-color .2s ease,box-shadow .2s ease,color .2s ease;
            }
            .t-Button--small, .t-Button--tiny {
                min-width: 0;
            }
            .t-Button--small {
                font-size: 1.1rem;
                line-height: 0.6rem;
                padding: 0.4rem 0.4rem;
            }
            .t-Button--hot {
                font-weight: 700;
            }
            .t-Button {
                font-size: 1.2rem;
                line-height: 1.6rem;
                padding: 0.3rem 0.5rem;
                font-weight: 400;
            }
            .t-Button--stretch {
                width: 100%;
                display: block;
                margin-bottom: 0.8rem;
            }
            .t-Button {
                -webkit-appearance: none;
                background: 0 0;
                background-clip: padding-box;
                border: 0.1rem solid;
                cursor: pointer;
                display: inline-block;
                font: inherit;
                margin: 0;
                text-align: center;
                user-select: none;
                vertical-align: middle;
            }
        </style>
    </head>
    <body>

    </body>
    </html>



    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor"><b>Hospital Treatments In Department Wise</b></h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('clg_dashboard')}}">College Dashboard</a></li>
                    <li class="breadcrumb-item active">Patient detail</li>


                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right"><a href="{{url('dental_create_hospital_treatment')}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                        <h4 class="card-title">This page is used to manage hospital treatments list for each department.</h4>
                        <form action="{{url('get_assigned_treatment')}}" method="get">
                            <div class="row">



                                <div class="col-md-12">
                                    <label>Department :</label>
                                    <div class='input-group mb-3'>
{{--                                        <input type="text" class="form-control" name="searchtransactions" id="searchtransactions">--}}
                                        <select class="custom-select form-control" required id="department_id" name="department_id" >

                                            <option value="">--- Choose ---</option>
                                            @foreach($departments as $department)
                                                <option value="{{$department->department_id}}" >{{$department->department_name}}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>

                            </div>
                                <div class="row">

                                    <div class="col-md-4">
                                        <div class='input-group' style="margin-top: 30px;">
                                            {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                            <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                                <i
                                                    class="fa fa-plus-circle"></i>Search
                                            </button>
                                        </div>
                                    </div>

                                </div>
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>


    <div class="row">
{{--        ***********************************************************--}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="row">
                                    <div class="col-12">
                                        @if(session()->has('success'))
                                            <div class="alert alert-success">
                                                {{ session()->get('success') }}
                                            </div>
                                        @endif

                                        @if(session()->has('errors'))
                                            <div class="alert alert-danger">
                                                {{ session()->get('errors') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="card-body">
                                    <h4 class="card-title"></h4>
                                    <h6 class="card-subtitle"></h6>
                                    <div class="table-responsive m-t-40">
                                        <h3>Treatments Already Assigned To Department</h3>
                                        &nbsp;    <button class="btn btn-primary float-right"><a href="{{url('delete_transaction_detail')}}" type="button" style="margin-top:1rem;margin-left:0.2rem;"  class="btn btn-primary float-right">delete</a></button>
{{--                                        <form action="{{url('update_transaction_detail')}}" method="POST">--}}
{{--                                            @csrf--}}

                                            {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                            <table id="example23"
                                                   class="display nowrap table table-hover table-striped table-bordered"
                                                   cellspacing="0" width="100%">
                                                <thead>

                                                @if( $errors->first('leave_start') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('leave_start') }}
                                                    </div>
                                        @endif
                                    </div>
                                </div>
                                <tr>
{{--                                    <th>.</th>--}}
                                    <th>treatment </th>
                                    <th>Regular Rate </th>
                                    <th>Fast Track Rate </th>
                                    <th>Executive Rate</th>
                                    <th>Operations</th>
                                </tr>
                                </thead>
                                @foreach($assigned_treatments as $assigned_treatment)
                                <tbody>
{{--                                <td><input name="assignedd[]" type="checkbox"></td>--}}
                                <input type="hidden"  name="department_ids" class="form-control" id="department_id" value="{{$department_ids}}">
                                <td>{{$assigned_treatment->treatment}}</td>
                                <td>{{$assigned_treatment->regular_rate}}</td>
                                <td>{{$assigned_treatment->fast_track_rate}}</td>
                                <td>{{$assigned_treatment->executive_rate}}</td>
                                <td><a href="{{url('delete_assigned_treatment')}}/{{$assigned_treatment->treatment_id}}/{{$department_ids}}">delete</a></td>


                                {{--@endif--}}

                                </tbody>
                                    @endforeach


                                </table>
                                <input type="submit" class="form-group btn btn-primary" value="Apply Changes">
{{--                                </form>--}}
                            </div>
                        </div>







                    </div>


                </div>

            </div>
        </div>
    </div>
    </div>
{{--        *************************************************************--}}


{{--        ###################################################################--}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="row">
                                    <div class="col-12">
                                        @if(session()->has('success'))
                                            <div class="alert alert-success">
                                                {{ session()->get('success') }}
                                            </div>
                                        @endif

                                        @if(session()->has('errors'))
                                            <div class="alert alert-danger">
                                                {{ session()->get('errors') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="card-body">
                                    <h4 class="card-title"></h4>
                                    <h6 class="card-subtitle"></h6>
                                    <div class="table-responsive m-t-40">
                                        <h3>Treatments Not Yet Assigned To Departments</h3>
                                        &nbsp;    <button class="btn btn-primary float-right"><a href="{{url('delete_transaction_detail')}}" type="button" class="btn btn-primary float-right">delete</a></button>
{{--                                        <form action="{{url('update_transaction_detail')}}" method="POST">--}}
{{--                                            @csrf--}}

                                            {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                            <table id="example23"
                                                   class="display nowrap table table-hover table-striped table-bordered"
                                                   cellspacing="0" width="100%">
                                                <thead>

                                                @if( $errors->first('leave_start') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('leave_start') }}
                                                    </div>
                                        @endif
                                    </div>
                                </div>
                                <tr>
                                    <th>Treatment Name  </th>
                                    <th>Add Treatment</th>

                                </tr>
                                </thead>
                                @foreach($ot_assigned_treatments as $ot_assigned_treatment)
{{--                                <form action="{{url('new_assigned_treatment')}}/{{$ot_assigned_treatment->treatment_id}}" enctype="multipart/form-data" method="post">--}}
                                    @csrf


                                <tbody>

                                {{--@endif--}}
                                <input type="hidden"  name="department_ids" class="form-control" id="department_id" value="{{$department_ids}}">
                                <input type="hidden"  name="treatment_ids" class="form-control" id="treatment_id" value="{{$ot_assigned_treatment->treatment_id}}">
                                <td><input type="text"  name="treatment_names" class="form-control" id="treatment_name" value="{{$ot_assigned_treatment->treatment_name}}"></td>
                                <td><a href="{{url('new_assigned_treatment')}}/{{$ot_assigned_treatment->treatment_id}}/{{$department_ids}}" type="button" class="t-Button t-Button--small t-Button--hot t-Button--simple t-Button--stretch">Add  Treatment</a></td>
{{--                                <td><button type="submit" class="t-Button t-Button--small t-Button--hot t-Button--simple t-Button--stretch">Add Treatment</button></td>--}}
                                </tbody>
                                    @endforeach

{{--                                </form>--}}

                                </table>
{{--                                <input type="submit" class="form-group btn btn-primary" value="Apply Changes">--}}
{{--                                </form>--}}
                            </div>
                        </div>







                    </div>


                </div>

            </div>
        </div>
    </div>
    </div>
{{--    ######################################################################--}}
    </div>





{{--    ********************************************************************************************************--}}
{{--***************************************************************************************************************    --}}


@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';



$todate = date("dd-mm-yy");

//dd($todate);
?>
@section('script')
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>


    <script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/icheck/icheck.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/icheck/icheck.init.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/moment/moment.js')}}"></script>
    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>


    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->


    <script>

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});

        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(document).ready(function () {
            {{--$(".singledate1").datepicker({--}}
            {{--    dateFormat: 'dd-mm-yy',--}}


            {{--}).datepicker("setDate", '<?=$prevous?>');--}}

            {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("d-m-Y")?>');--}}

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'

            });


            $('.singledate2').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true
            });


            $('.clockpicker').clockpicker({
                donetext: 'Done',


            }).find('input').change(function () {
                console.log(this.value);
            });

        });


        // $("#btn_loading").on('click',function (){
        //
        //     alert('loading');
        //     $("#summarize_loding").submit();
        //     $("#loading_2").show();
        //
        // })

    </script>
    <script>

{{--        $(document).on('change', '#searchdepartementwise', function () {--}}
{{--            $.ajax({--}}
{{--                type: "POST",--}}
{{--                url: '{{route("get_assigned_treatment")}}',--}}
{{--                data: $('#department_id').serialize(),--}}
{{--                success: function (response) {--}}
{{--                    var html = 'response';--}}
{{--                    console.log(html);--}}
{{--                    // console.log(response.data.data.emp_id);--}}
{{--                    $("#doctor_id").empty();--}}
{{--                    $("#doctor_id").append("<option value='0'>- select -</option>");--}}
{{--                    $.each(response.response.data, function (i, v) {--}}
{{--                        console.log(v.emp_id);--}}
{{--                        console.log(html);--}}
{{--                        $("#doctor_id").append("<option value='"+v.emp_id+"'>"+v.emp_name+"</option>");--}}
{{--                    })--}}
{{--                }--}}
{{--            });--}}
{{--        });--}}

    </script>

@endsection
