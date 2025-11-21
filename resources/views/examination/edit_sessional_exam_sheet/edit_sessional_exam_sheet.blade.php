@extends('layout.main')
@section('title','Edit Posted Sessional Exam Sheet
')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;font-size:14px;" ><b>Edit Posted Sessional Exam Sheet</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Edit Posted Sessional Exam Sheet</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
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

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                        {{--                        &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button>--}}
                        <h4 style="color: #008000;" class="card-title">Edit Posted Sessional Exam Sheet
                        </h4>
                        <hr>
                        <h6 class="card-subtitle" style="color: #9a0c02;">This page is used to change Sessional Exam Sheet
                        </h6>
                        <hr>
                        <form action="{{route('get-sessional-examsheet')}}" method="GET">
                            @csrf
                            <div class="row">



                                <div class="col-md-2">
                                    <label>Offer no:</label>
                                    <div class='input-group mb-3'>
                                        <input type="number" class="form-control" name="searchofferno" id="searchofferno">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label>Student Id:</label>
                                    <div class='input-group mb-3'>
                                        <input type="text" class="form-control" name="searchstdid" id="searchstdid">
                                    </div>
                                </div>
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
                            {{--                            <div class="row">--}}

                            {{--                                <div class="col-md-4">--}}
                            {{--                                    <div class='input-group' style="margin-top: 30px;">--}}
                            {{--                                        --}}{{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                            {{--                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">--}}
                            {{--                                            <i--}}
                            {{--                                                class="fa fa-plus-circle"></i>Search--}}
                            {{--                                        </button>--}}
                            {{--                                    </div>--}}
                            {{--                                </div>--}}

                            {{--                            </div>--}}
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>




{{--                       --}}

{{--            </div>--}}

{{--        </div>--}}
{{--    </div>--}}
{{--    </div>--}}
{{--    </div>--}}


    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"></h4>
                    {{--                                <h6 class="card-subtitle" style="color: #9a0c02;">This page is used to change the Teacher's Completed Result Sheet again to Pending Status.<br>--}}
                    {{--                                    You are going to change the status because teacher already completed the sheet and now want to do some modification in the sheet on his/her request.<br>--}}
                    {{--                                    If the Completed Result Sheet is already received in Examination Department then discard it and demand for another signed completed result sheet.<br>--}}
                    {{--                                    You can't change status if the result is already posted.</h6>--}}
                    <div class="table-responsive m-t-40">
                        {{--                                    <h3>Teacher Classes Schedule</h3>--}}
                        <hr>
                        <form action="{{url('save_std_attendance')}}" method="POST">
                            @csrf
                            {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
                            {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                            <div class="form-group">
                                <input type="submit" name="submit" style="margin-left: 40.5rem;color: white;background: #FB9678;" class="btn " value="Apply  Changes">
                            </div>
                            <table id="example25"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>

                                <tr>
                                    {{--                                <th>S.No.</th>--}}
                                    <th>Exam</th>
                                    <th>Activity</th>
                                    <th>Total Marks</th>
                                    <th>Obtained Marks</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach($posted_exam_list as $key => $result_sheets)
                                    <tr>
                                        {{--                                    <td>{{$result_sheets->}}</td>--}}
                                        <td>{{$result_sheets->exam}}</td>
                                        <td>{{$result_sheets->sub_activity}}</td>
                                        <td>{{$result_sheets->total_marks}}</td>
                                        <td>{{$result_sheets->obtained_marks}}</td>
                                    </tr>
                                @endforeach
                                {{--@endif--}}


                                </tbody>


                            </table>
                            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                        </form>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Posted Exams</h4>
                    {{--                                <h6 class="card-subtitle" style="color: #9a0c02;">This page is used to change the Teacher's Completed Result Sheet again to Pending Status.<br>--}}
                    {{--                                    You are going to change the status because teacher already completed the sheet and now want to do some modification in the sheet on his/her request.<br>--}}
                    {{--                                    If the Completed Result Sheet is already received in Examination Department then discard it and demand for another signed completed result sheet.<br>--}}
                    {{--                                    You can't change status if the result is already posted.</h6>--}}
                    <div class="table-responsive m-t-40">
                        {{--                                    <h3>Teacher Classes Schedule</h3>--}}
                        <hr>
                        <form action="{{url('save_std_attendance')}}" method="POST">
                            @csrf
                            {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
                            {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}

                            <table id=""
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="60%">
                                                    <thead>

                                                    <tr>
{{--                                                                                        <th>S.No.</th>--}}
{{--                                                        <th>Exam</th>--}}
                                                        <th>Offer No</th>
                                                        <th>Test</th>
                                                        <th>Obtained Marks</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    @foreach($posted as $key => $result_sheets)
                                                        <tr>
{{--                                                            <td>{{$result_sheets->}}</td>--}}
{{--                                                            <td>{{$result_sheets->exam}}</td>--}}
                                                            <td>{{$result_sheets->offer_no}}</td>
                                                            <td>{{$result_sheets->written_Test}}</td>
                                                            <td>{{$result_sheets->written_Test_obt}}</td>
                                                        </tr>
                                                    @endforeach
{{--                                                    @endif--}}


                                                    </tbody>


                            </table>
                            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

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
        window.onload = function() {
            var selItem = sessionStorage.getItem("SelItem");
            $('#searchofferno').val(selItem);
            var selItem1 = sessionStorage.getItem("SelItem1");
            $('#searchstdid').val(selItem1);
        }
        $('#searchofferno').change(function() {
            var selVal = $(this).val();
            sessionStorage.setItem("SelItem", selVal);
        });
        $('#searchstdid').change(function() {
            var selVal = $(this).val();
            sessionStorage.setItem("SelItem1", selVal);
        });
    </script>
    <script>$(document).ready(function () {
            // responsive table

            $('#example25').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });</script>

@endsection
