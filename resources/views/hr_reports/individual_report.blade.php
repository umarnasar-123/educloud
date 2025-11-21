    @extends('layout.main')
    @section('title','Attendance Sheet')

    @section('main')

    <style>
        .employee-item {
                font-size: 14px;
                padding: 5px;
                color: #333;
            }

            .employee-item strong {
                font-weight: bold;
            }

            .employee-item span {
                color: #555;
            }
    </style>
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Individual Employee Attendance Detail</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Attendance Sheet</li>

                    </ol>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-b-0" >
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <form method="get" action="{{route('individual-report')}}">
                                @CSRF
                                <div class="row">
                                    <div class="col-md-8" style="margin-top: -5px;margin-bottom: 14px">

                                        @if (isset($employee))
                                            <div style="width: 100%;">
                                                <div style="width: 12%; float: left; margin-right: 1%;">
                                                    <img style="border: 2px solid #CCC; border-radius: 8px;"
                                                    src="{{ file_exists(public_path('profile_images/' . $employee->emp_id . '.jpg')) ? url('public/profile_images/' . $employee->emp_id . '.jpg') : url('public/profile_images/dummy.jpg') }}"
                                                    class="img-fluid">
                                                </div>
                                                <div style="overflow: hidden;">
                                                    <div class="d-flex align-items-center">
                                                        <div style="color: rgb(0 128 0); font-size: 25px; font-weight: 600;">
                                                            {{ $employee->emp_name ? $employee->emp_name . ' ' : '' }}
                                                            {{ $e_status }}

                                                            {{   (isset($employee->father_name) ?
                                                                str_replace(['w/o', 'W/o', 'wife of', 'W/O', 'S/O', 'D/O', 'D/o'], '', $employee->father_name) : '')}}
                                                        </div>
                                                    </div>
                                                    <div style="color: rgb(0 128 0);font-weight: 400;">
                                                        <b style="font-size: 16px;">{{ '(' . $employee->emp_id . ')' }}</b>
                                                    </div>
                                                    <div style="font-weight: 400; color: black;">
                                                        <b style="font-size: 15px;">
                                                            {{ isset($employee->designation->designation) ? $employee->designation->designation : '' }} {{(isset($employee->designation) ? '-' : '' )}}
                                                            @if (isset($employee->emp_status))
                                                                {{ (isset($employee->emp_status) ? '(' :'' ) . $employee->emp_status . (isset($employee->emp_status) ? ')' :'' ) }}
                                                            @endif
                                                        </b>
                                                    </div>
                                                    <div style="font-weight: 400; color: black; padding: 0px;">
                                                        <b style="font-size: 15px;">
                                                            {{ $employee->project ? $employee->project->project . (isset($employee->faculty->faculty_short_name) ? ' -' :'' ) .(isset($employee->faculty->faculty_short_name) ? '(' :'' ) . (isset($employee->faculty->faculty_short_name) ? $employee->faculty->faculty_short_name :'' ) . (isset($employee->faculty->faculty_short_name) ? ')' :'' ).(isset($employee->department->department_name) ? '-' : '' ) : '' }}
                                                            @if (isset($employee->department->department_name))
                                                                {{ $employee->department->department_name }}
                                                            @endif
                                                        </b>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                    </div>
                                    <div class="col-md-4" >
                                        <div class="form-group">
        
                                            <div class="input-group-prepend">
        
                                        <span class="input-group-text" id="basic-addon33"><i class="ti-user"></i></span>
        
                                                {{--                                <input type="text" class="form-control" id="search" name="search" placeholder="Search Employee ID " required>--}}
                                                <select name="searchemp" id="emp"
                                                        class="select2 form-control custom-select "
                                                        required>
                                                    <option value="" selected disabled>Choose Employee</option>
                                                    @foreach ($employees as $emp)
                                                    <option value="{{ $emp->emp_id }}"
                                                        @if (request('emp_id') == $emp->emp_id) selected @endif
                                                        data-designation="{{ $emp->designation }}"
                                                        data-department="{{ $emp->department_name }}">
                                                        {{ $emp->emp_name }} - ({{ $emp->emp_id }})
                                                    </option>
                                                @endforeach
                                                </select>
                                                <div id="searchError" class="alert-danger"></div>
                                                <button id="submitBtn" type="submit" class="btn btn-dark">Search</button>
                                            </div>
        
                                            <small id="emailHelp" class="form-text text-muted">Search Employee by ID</small>
        
                                        </div>
        
                                    </div>
                                
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="card-title">Search Attendance</h4>
                            <h6 class="card-subtitle">Search Month</h6>
                            <form method="POST" target="_blank" action="{{ url('/individual/attendance/search/' . request('searchemp')) }}">
                                {{--                            <form method="POST" action="{{route('search-attendance-post')}}">--}}
                                @csrf
                                {{--                            <input type="hidden" name="id" value="{{$id}}">--}}
                                <div class="row">
                                    {{-- <label>Choose Employee:</label>
                                    <div class='input-group mb-3'>
                                        <select id="emp" name="emp_id" class="form-control custom-select select2" required>
                                            <option value="">Choose Employee</option>
                                            @foreach ( $employees as $emp )
                                                <option value="{{ $emp->emp_id }}">{{ $emp->emp_name }} - ({{$emp->emp_id}})</option>
                                            @endforeach
                                        </select>
                                    </div> --}}
                                    <div class="col-md-3">
                                        <label>Start Date:</label>
                                        <div class='input-group mb-3'>
                                            <input type='text' class="form-control singledate1" name="start_date"/>
                                            <div class="input-group-append">
                                            <span class="input-group-text">
                                                <span class="ti-calendar"></span>
                                            </span>
                                            </div>
                                            @if( $errors->first('leave_start') )
                                                <div class="text-danger">
                                                    {{ $errors->first('leave_start') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label>End Date:</label>
                                        <div class='input-group mb-3'>
                                            <input type='text' class="form-control singledate2" name="end_date"/>
                                            <div class="input-group-append">
                                            <span class="input-group-text">
                                                <span class="ti-calendar"></span>
                                            </span>
                                            </div>
                                            @if( $errors->first('leave_end') )
                                                <div class="text-danger">
                                                    {{ $errors->first('leave_end') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class='input-group' style="margin-top: 30px;">
                                            <button type="submit" target="_blank" class="btn btn-primary mb-2 d-lg-block m-l-15">Print
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                        {{--<div class="col-md-4">

                            <a  href="{{route('attendance-Sheet-Last-Month')}}" target="_blank" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i>Last Month Attendance Sheet</a>


                        </div>--}}


                    </div>

                </div>
            </div>
        </div>
    @endsection
    {{--@section('script')--}}

    {{--    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>--}}
    {{--    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>--}}
    {{--    <script> $('#myTable').DataTable({--}}
    {{--            responsive: true,--}}
    {{--            //scrollX: true--}}
    {{--        });</script>--}}

    {{--@endsection--}}

    <?php
    $startdate= date('Y/m/d', strtotime('-20 days'));
    $prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
    $end= date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';



    $todate=date("dd-mm-yy");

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
        <script>

            // MAterial Date picker
            $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
            $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
            $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});




            $(document).ready(function () {


                $('#emp').select2({
                    width: '100%',
                    templateResult: formatEmployee,
                    templateSelection: formatEmployeeSelection
                });

                function formatEmployee(employee) {
        if (!employee.id) {
            return employee.text;
        }

        var designation = $(employee.element).data('designation') || '';  
        var department = $(employee.element).data('department') || '';

        var designationText = designation ? designation + ' - ' : '';  
        var departmentText = department ? department : '';  

        var $employee = $( 
            '<div class="employee-item">' +
            '<strong>' + employee.text + '</strong><br>' +
            '<span>' + designationText + departmentText + '</span>' +  
            '</div>'
        );

        return $employee;
    }


                function formatEmployeeSelection(employee) {
                    if (!employee.id) {
                        return employee.text;
                    }
                    return employee.text;
                }



                {{--$(".singledate1").datepicker({--}}
                {{--    dateFormat: 'dd-mm-yy',--}}


                {{--}).datepicker("setDate", '<?=$prevous?>');--}}

                {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("m-d-Y")?>');--}}

                $('.singledate1').daterangepicker({

                    singleDatePicker: true,
                    showDropdowns: true,
                    dateFormat: 'dd-mm-yy'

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





        </script>


    @endsection
