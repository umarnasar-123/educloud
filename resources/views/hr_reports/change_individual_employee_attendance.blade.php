@extends('layout.main')
@section('title', 'Change Individual Employee Attendance')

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
    <?php
    $userinfo = Session::get('userinfo');
    $updated_by = $userinfo->emp_id;
    ?>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Change Individual Employee Attendance</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Change Individual Employee Attendance</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-md-7">
                        <h4 class="card-title">Change Individual Employee Attendance</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="POST" action="javascript:void(0)" id="insert">
                            @csrf
                            {{--                            <form method="POST" action="{{route('search-attendance-post')}}"> --}}
                            {{--                            <input type="hidden" name="id" value="{{$id}}"> --}}
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Start Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate1" name="start_date" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <span class="ti-calendar"></span>
                                            </span>
                                        </div>
                                        @if ($errors->first('start_date'))
                                            <div class="text-danger">
                                                {{ $errors->first('start_date') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>End Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate2" name="end_date" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <span class="ti-calendar"></span>
                                            </span>
                                        </div>
                                        @if ($errors->first('end_date'))
                                            <div class="text-danger">
                                                {{ $errors->first('end_date') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Search Employee ID:</label>
                                    <div class="form-group">

                                        <div class="input-group-prepend">

                                            <span class="input-group-text" id="basic-addon33"><i class="ti-user"></i></span>

                                            {{--                                <input type="text" class="form-control" id="search" name="search" placeholder="Search Employee ID " required> --}}
                                            <select id="emp_id" name="emp_id"
                                                class="select2 form-control custom-select " required>
                                                <option value="" selected disabled>Choose Employee</option>
                                                @foreach ($emp as $emp)
                                                    <option value="{{ $emp->emp_id }}"
                                                        @if (request('emp_id') == $emp->emp_id) selected @endif
                                                        data-designation="{{ $emp->designation }}"
                                                        data-department="{{ $emp->department_name }}">
                                                        {{ $emp->emp_name }} - ({{ $emp->emp_id }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div id="searchError" class="alert-danger"></div>
                                            <button type="submit" name="submit" id="insert-button"
                                                class="btn btn-dark">Search</button>
                                                @if ($errors->first('emp_id'))
                                                <div class="text-danger">
                                                    {{ $errors->first('emp_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        <small id="emailHelp" class="form-text text-muted">Search Employee by ID or Name</small>

                                    </div>
                                </div>


                            </div>

                        </form>
                    </div>
                    <div class="col-md-5" style="background-color: #EEEEEE;">
                        <h3 class="card-title" id="emp_name"></h3>
                        <h5 class="card-title" id="father"></h5>
                        <h5 class="card-title" id="desig"></h5>
                        <h5 class="card-title" id="campus"></h5>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-12">

        <div class="alert alert-success" id="attSuccess" style="display: none"></div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">

                        <div class="card">

                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <table id="example23"
                                        class="display wrap table table-hover table-striped table-bordered" cellspacing="0"
                                        width="100%">
                                        <thead>
                                            <tr>
                                                <th>Attend Date</th>
                                                <th>Day</th>
                                                <th>Time In</th>
                                                <th>Time Out</th>
                                                <th>Current In</th>
                                                <th>Current Out</th>
                                                <th>Duty Hrs</th>
                                                <th>Avail Hrs</th>
                                                {{--                                            <th>Duty Days</th> --}}

                                                <th>Extra Hrs</th>
                                                <th>Update By</th>
                                                <th>Update</th>

                                            </tr>
                                        </thead>
                                        <tbody id="target">

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

$todate = date('dd-mm-yy');

//dd($todate);

?>
@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>


    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>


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
        $('#mdate').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
        $('#date-format').bootstrapMaterialDatePicker({
            format: 'dddd DD MMMM YYYY - HH:mm'
        });
        $('#min-date').bootstrapMaterialDatePicker({
            format: 'DD/MM/YYYY HH:mm',
            minDate: new Date()
        });

        $(document).ready(function() {
            // responsive table

            $('#emp_id').select2({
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




            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {

           

            {{-- $(".singledate1").datepicker({ --}}
            {{--    dateFormat: 'dd-mm-yy', --}}
            {{-- }).datepicker("setDate", '<?= $prevous ?>'); --}}
            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('m-d-Y') ?>'); --}}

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


            }).find('input').change(function() {
                console.log(this.value);
            });


            $('#insert-button').click(function() {

                $('#emp_name').html('');
                $('#father').html('');
                $('#desig').html('');
                $('#campus').html('');
                $("#target").html('');

                $.ajax({
                    url: "{{ url('/change/individual/emp/attendance/post') }}",
                    method: "POST",
                    data: $('#insert').serialize(),
                    success: function(result) {
                        //console.log(result.response.data);

                        $('#emp_name').html('<b>' + result.response.data[0].name_title + result
                            .response.data[0].emp_name + '</b>');
                        $('#father').html(result.response.data[0].father_name);
                        $('#desig').html(result.response.data[0].designation + ' ' + '(' +
                            result.response.data[0].emp_status + ')');
                        $('#campus').html(result.response.data[0].project + ' ' + ' - ' + result
                            .response.data[0].faculty_short_name + ' - ' + result.response
                            .data[0].department_name);

                        var html = '';
                        var r_time_in = '';
                        var r_time_out = '';
                        var c_time_in = '';
                        var c_time_out = '';
                        var att_date = '';
                        var duty_hr = '';
                        var avail_hr = '';
                        var c_ext_hr = '';
                        var day;
                        var updated_emp_id = '';

                        $.each(result.response.data, function(i, v) {

                            att_date = new Date(v.attend_date);

                            var month = att_date.getMonth() + 1;

                            var date = ["01", "02", "03", "04", "05", "06",
                                "07", "08", "09", "10", "11", "12", "13", "14",
                                "15", "16", "17", "18",
                                "19", "20", "21", "22", "23", "24", "25", "26",
                                "27", "28", "29", "30", "31"
                            ][att_date.getDate() - 1];

                            var year = att_date.getFullYear();

                            var day = ["Sunday", "Monday", "Tuesday", "Wednesday",
                                "Thursday", "Friday", "Saturday"
                            ][att_date.getDay()];


                            if (v.time_in == null) {
                                r_time_in = '';

                            } else {
                                r_time_in = v.time_in;
                            }

                            if (v.time_out == null) {
                                r_time_out = '';

                            } else {
                                r_time_out = v.time_out;
                            }

                            if (v.current_time_out == null) {
                                c_time_out = '';

                            } else {
                                c_time_out = v.current_time_out;
                            }

                            if (v.current_time_in == null) {
                                c_time_in = '';

                            } else {
                                c_time_in = v.current_time_in;
                            }
                            if (v.extra_hrs == null) {
                                c_ext_hr = '-';

                            } else {
                                c_ext_hr = v.extra_hrs;
                            }


                            if (v.updated_by == null) {
                                updated_emp_id = '-';

                            } else {
                                updated_emp_id = v.updated_by;
                            }

                            var emp_id = v.emp_id;


                            var attend_date_row = date + '-' + month + '-' + year;
                            html += '<tr class="child"><td>' + date + '-' + month +
                                '-' + year + '</td><td>' + day +
                                '</td><td><input type="time" class="form-control" id="r_time_in_id_' +
                                i + '" value="' + r_time_in +
                                '" name="time_in"/></td><td><input type="time" class="form-control" id="r_time_out_id_' +
                                i + '" value="' + r_time_out +
                                '"  name="time_out"/></td><td><input type="time" class="form-control" value="' +
                                c_time_in + '" id="c_time_in_id_' + i +
                                '" name="current_time_in"/></td><td><input type="time" class="form-control" id="c_time_out_id_' +
                                i + '" value="' + c_time_out +
                                '" name="current_time_out"/></td><td id="dutyHR_' + i +
                                '">-</td><td id="avail_hr_' + i + '">-</td><td>' +
                                c_ext_hr + '</td><td>' + updated_emp_id +
                                '</td><td><a href="javascript:void(0)"  onclick="IndividualUpdate(\'' +
                                attend_date_row + '\', ' + v.emp_id + ',' + i +
                                ')" class="btn btn-primary">update</a></td></tr>';


                            setTimeout(function() {


                                var hours = parseInt($("#r_time_out_id_" + i)
                                    .val().split(':')[0], 10) - parseInt($(
                                    "#r_time_in_id_" + i).val().split(
                                    ':')[0], 10);
                                if (hours < 0) hours = 24 + hours;
                                duty_hr = hours;
                                $("#dutyHR_" + i).html(duty_hr);


                                var avail_hours = parseInt($("#c_time_out_id_" +
                                    i).val().split(':')[0], 10) - parseInt(
                                    $("#c_time_in_id_" + i).val().split(
                                    ':')[0], 10);
                                var avail_minutes = parseInt($(
                                    "#c_time_out_id_" + i).val().split(
                                    ':')[1], 10) - parseInt($(
                                    "#c_time_in_id_" + i).val().split(
                                    ':')[1], 10);
                                if (avail_hours < 0) avail_hours;
                                //if(avail_minutes < 0) avail_minutes = 24 + avail_minutes;
                                //if(avail_minutes < 0) avail_minutes ;
                                //avail_hr =  avail_hours+':'+avail_minutes;
                                avail_hr = avail_hours;

                                $("#avail_hr_" + i).html(avail_hr);
                            }, 2000);
                        })
                        $("#target").html(html)
                    }
                });
            });


        });

        function IndividualUpdate(attend_date, emp_id, i) {
            //alert($("#c_time_in_id_"+i).val());
            var r_time_in = $("#r_time_in_id_" + i).val();
            var r_time_out = $("#r_time_out_id_" + i).val();

            var c_time_in = $("#c_time_in_id_" + i).val();
            var c_time_out = $("#c_time_out_id_" + i).val();
            //console.log(attend_date,emp_id,i)
            var _token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({

                url: "{{ url('/change/individual/emp/attendance/update/post') }}",
                method: "POST",
                data: {
                    attend_date: attend_date,
                    emp_id: emp_id,
                    r_time_in: r_time_in,
                    r_time_out: r_time_out,
                    c_time_in: c_time_in,
                    c_time_out: c_time_out,
                    updated_by: <?php echo $updated_by; ?>,
                    _token: _token
                },
                success: function(result) {
                    //console.log(result.response.data)

                    $("#attSuccess").show();
                    $("#attSuccess").html(result);

                }
            });

        }
    </script>

@endsection
