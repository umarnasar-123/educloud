@extends('layout.main')
@section('title','Student Result WithHeld')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->


        <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Student Result WithHeld</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
{{--                        <li class="breadcrumb-item"><a href="{{ route('show-temp-data') }}">List Of Temporary not showing result for</a></li>--}}
                        <li class="breadcrumb-item active">Student Result WithHeld</li>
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
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">


                            <div class="card-body">
                                <h4 class="card-title">Student Result Withheld</h4>
                                <h6 style="text-align: justify;color: maroon;margin-top: -5px;" class="card-subtitle">This page is used to Withheld Student exam for specific semester.</h6>
                                <div class="table-responsive m-t-40">
{{--                                    <h1>Student Result WithHeld</h1>--}}
                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
                                        {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
                                        <div class="col-md-2 float-right">
                                            <a href="{{route('add-withheld-studnets')}}" class="btn btn-success  d-lg-block m-l-15">
                                                <i class="fa fa-plus-circle"></i> Add New</a>
                                        </div>
                                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                    </form>
                                    <table id="example23"
                                               class="display nowrap table table-hover table-striped table-bordered"
                                               cellspacing="0" width="100%">
                                            <thead>

{{--                                            @if( $errors->first('leave_start') )--}}
{{--                                                <div class="text-danger">--}}
{{--                                                    {{ $errors->first('leave_start') }}--}}
{{--                                                </div>--}}
{{--                                    @endif--}}
                                 <tr>
                                <th></th>
                                <th>Student Id</th>
                                <th style="width: 200px;">Offer Type</th>
                                <th style="width: 300px;">Reason</th>
                                <th>Student Name</th>
                                <th>Offer No</th>
                                <th>Update</th>
                                <th>Delete</th>
                                <th>Project</th>
                                <th>Program</th>
                                <th>Entry By</th>
                                <th>Entry Date</th>

                                 </tr>
                            </thead>

                            <tbody>
                            @foreach($offer as $key => $row)
                                <tr>

                                    <td></td>
                                    <form action="{{url('update/withheld/students')}}" method="POST">
                                        @csrf
                                            <td><input style="width: 105px;" name="student_id" type="text" class="form-control" value="{{$row->student_id}}"></td>
                                            <td style="width: 200px;">
                                                <select style="width: 135px;" class="custom-select form-control " required id="offer_types_1" name="offer_types">
                                                    <option value="" selected="selected"></option>
                                                    {{--                                                    <option>select</option>--}}
                                                    @foreach($offer_type as $key => $data)
                                                        {{--                                                <option value="{{$accounts->qualification_id}}">{{$accounts->qualification}}</option>--}}
                                                        <option value="{{$data->type1}}" {{($data->type1 == $row->offer_type) ? 'Selected' : ''}}>{{$data->type1}}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td style="width: 300px;"><input style="width: 220px;" name="reason" type="text" class="form-control" value="{{$row->reason}}"></td>
                                            <td>{{$row->student_name}}</td>
                                            <td>{{$row->offer_no}}</td>
                                        <td>
{{--                                            <form action="{{route('delete-withheld-students')}}" method="GET" enctype="multipart/form-data">--}}
{{--                                                @csrf--}}
                                                {{--                                            <input type="hidden"  name="offer_type" value="{{$qualification->offer_type}}">--}}
                                            <input type="hidden"  name="reason1" value="{{$row->reason}}">
                                                <input type="hidden" name="offer_type1" value="{{$row->offer_type}}">
                                                <input type="hidden"  name="student_id1" value="{{$row->student_id}}">
                                                <button style="margin-left: 3rem; background-color: #fb9678;border-color: white;color: white;
                                height: 37px;width:154px;border-radius: 6px;" type="submit" >
                                                    Update
                                                </button>
{{--                                            </form>--}}
                                    </form>

                                    </td>

                                    <td>
                                        <form action="{{route('delete-withheld-students')}}" method="GET" enctype="multipart/form-data">
                                            @csrf
{{--                                            <input type="hidden"  name="offer_type" value="{{$qualification->offer_type}}">--}}
                                            <input type="hidden" name="offer_type" value="{{$row->offer_type}}">
                                            <input type="hidden"  name="student_id" value="{{$row->student_id}}">
                                            <button style="margin-left: 3rem; background-color: #fb9678;border-color: white;color: white;
                                height: 37px;width:154px;border-radius: 6px;" type="submit" >
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                    <td>{{$row->project}}</td>
                                            <td>{{$row->program}}</td>
                                            <td>{{$row->enter_by}}</td>
                                        <td>{{\Carbon\Carbon::parse($row->entry_date)->format('d/m/y')}}</td>

                                </tr>
                            @endforeach
                            {{--          Semester	Course ID	CCode	Course Title	CrHrs	Obt Marks	Total Marks	Grade	GPA	Edit	Occurrence                  --}}
                            {{--  +"semester_id": null
                                +"semester": null
                                +"course_id": null
                                +"course_code": null
                                +"course_title": null
                                +"credit_hrs": null
                                +"obtained_marks": null
                                +"total_marks": null
                                +"grade": "E"
                                +"gpa": null
                                +"grade_point": null
                                +"edit": "Edit"
                                +"occurrence": "0"--}}
                            {{--                            @foreach( $transport as $key => $row )--}}
                            {{--                                <tr>--}}
                            {{--                                    <td>{{\Carbon\Carbon::parse($row->transaction_date)->format('j F, Y')}}</td>--}}
                            {{--                                    <td>{{ $row->transaction_id }}</td>--}}
                            {{--                                    <td>{{ $row->class }}</td>--}}
                            {{--                                    <td>{{ $row->account }}</td>--}}
                            {{--                                    <td>{{ $row->narration }}</td>--}}
                            {{--                                    <td>{{ $row->dr }}</td>--}}
                            {{--                                    <td>{{ $row->cr }}</td>--}}
                            {{--                                    <td>{{ $row->balance }}</td>--}}
                            {{--                                </tr>--}}
                            {{--                            @endforeach--}}
                            {{--@endif--}}


                            </tbody>


                            </table>
                            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                                </div>
                            </div>
                        </div>



                        {{--                        *******************************Partials Payments******************************************************--}}




                        {{--                       ************************************************************************--}}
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
                paging: false,
                filter:false,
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

@endsection
