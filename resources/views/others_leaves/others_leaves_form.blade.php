@extends('layout.main')

@section('title', 'Apply Leave')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .leave-card label {
        font-weight: 600;
    }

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

@section('main')

    <?php
    $userinfo = Session::get('userinfo');
    $userid = $userinfo->emp_id;
    $user_name = $userinfo->emp_name;
    $gender = $userinfo->gender;

    $age = new DateTime($userinfo->initial_joining_date);
    $now = new DateTime();
    $interval = $now->diff($age);
    $sysdate = Carbon\Carbon::now();
    $current_date = $sysdate->format('d/m/Y');
    ?>

    <div class="row page-titles">

        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>

        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('leave-listing') }}">Leaves Listing</a></li>
                    <li class="breadcrumb-item active">Leave Form</li>
                </ol>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-md-12">

            @if (session()->has('status'))
                <div class="alert alert-success">

                    {{ session()->get('status') }}

                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            {{-- <div class="p-20"> --}}
                            <form class="form pt-3" method="post" action="">
                                @CSRF
                                <div class="row">

                                    <div class="col-md-8" style="margin-top: -24px;margin-bottom: 14px">
                                        @if (isset($employee))
                                            <div style="width: 100%;">
                                                <div style="width: 12%; float: left; margin-right: 1%;">
                                                    <img style="border: 2px solid #CCC; border-radius: 8px;"
                                                        src="{{ @getimagesize(url('/public/profile_images/' . $employee->emp_id . '.jpg')) ? url('/public/profile_images/' . $employee->emp_id . '.jpg') : asset('/public/profile_images/avatar.png') }}"
                                                        class="img-fluid">
                                                </div>
                                                <div style="overflow: hidden;">
                                                    <div class="d-flex align-items-center">
                                                        <div
                                                            style="color: rgb(0 128 0); font-size: 25px; font-weight: 600;">
                                                            {{ $employee->emp_name ? $employee->emp_name . ' ' : '' }}
                                                            {{ $e_status }}

                                                            {{ isset($employee->father_name)
                                                                ? str_replace(['w/o', 'W/o', 'wife of', 'W/O', 'S/O', 'D/O', 'D/o'], '', $employee->father_name)
                                                                : '' }}
                                                        </div>
                                                    </div>
                                                    <div style="color: rgb(0 128 0);font-weight: 400;">
                                                        <b style="font-size: 16px;">{{ '(' . $employee->emp_id . ')' }}</b>
                                                    </div>
                                                    <div style="font-weight: 400; color: black;">
                                                        <b style="font-size: 15px;">
                                                            {{ isset($employee->designation->designation) ? $employee->designation->designation : '' }}
                                                            {{ isset($employee->designation) ? '-' : '' }}
                                                            @if (isset($employee->emp_status))
                                                                {{ (isset($employee->emp_status) ? '(' : '') . $employee->emp_status . (isset($employee->emp_status) ? ')' : '') }}
                                                            @endif
                                                        </b>
                                                    </div>
                                                    <div style="font-weight: 400; color: black; padding: 0px;">
                                                        <b style="font-size: 15px;">
                                                            {{ $employee->project ? $employee->project->project . (isset($employee->faculty->faculty_short_name) ? ' -' : '') . (isset($employee->faculty->faculty_short_name) ? '(' : '') . (isset($employee->faculty->faculty_short_name) ? $employee->faculty->faculty_short_name : '') . (isset($employee->faculty->faculty_short_name) ? ')' : '') . (isset($employee->department->department_name) ? '-' : '') : '' }}
                                                            @if (isset($employee->department->department_name))
                                                                {{ $employee->department->department_name }}
                                                            @endif
                                                        </b>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-md-4" style="margin-top: -7px">
                                        <h4 class="card-title">Search Employee's ID :</h4>
                                        <div class="form-group" id="">
                                            {{-- <label>Search Employee's ID</label> --}}
                                            <div class="input-group mb-3">
                                                {{-- <input type="text" class="form-control" name="emp_id" placeholder="Emp ID"  @if (request('emp_id') != null) ? value="{{request('emp_id')}}" @endif  aria-describedby="basic-addon11" required> --}}
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon33">
                                                        <i class="ti-user"></i>
                                                    </span>
                                                </div>

                                                <select name="emp_id" id="emp_id" class="form-control custom-select select2" required>
                                                    <option value="">Choose Employee</option>
                                                    @foreach ($eemp as $row)
                                                        <option value="{{ $row->emp_id }}"
                                                                @if (request('emp_id') == $row->emp_id) selected @endif
                                                                data-designation="{{ $row->designation }}"
                                                                data-department="{{ $row->department_name }}">
                                                            {{ $row->emp_name }} - ({{ $row->emp_id }})
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <input type="hidden" name="submitForm" value="submit">
                                                <button id="submitBtn" type="submit" class="btn btn-clr mr-2"
                                                    style="margin-left: -2px;">
                                                    Search
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    {{-- </div> --}}
                </div>
            </div>


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Leaves</h4>
                    <h6 class="card-subtitle">Available Leaves</h6>
                    <div class="table-responsive">
                        <table class="table color-bordered-table success-bordered-table">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Total</th>
                                    <th>Avail</th>
                                    <th>Balance</th>
                                    <th style="background: #ff0033">Pending Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Casual</td>
                                    <td>{{ $total_casual_leaves }}</td>
                                    <td>{{ $emp_casual_leaves }}</td>
                                    <td>{{ $total_casual_leaves - $emp_casual_leaves }}</td>
                                    <td>{{ $emp_pending_casual_leaves }}</td>
                                </tr>
                                <tr>
                                    <td>Earned</td>
                                    <td>{{ $total_earned_leaves }}</td>
                                    <td>{{ $emp_earned_leaves }}</td>
                                    <td>{{ $total_earned_leaves - $emp_earned_leaves }}</td>
                                    <td>{{ $emp_pending_earned_leaves }}</td>
                                </tr>
                                <tr>
                                    <td>Duty</td>
                                    <td>{{ $total_duty_leaves }}</td>
                                    <td>{{ $emp_duty_leaves }}</td>
                                    <td>{{ $total_duty_leaves - $emp_duty_leaves }}</td>
                                    <td>{{ $emp_pending_duty_leaves }}</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card leave-card">
                <div class="card-body p-b-0">
                    <h4 class="card-title">Leave Apply Form</h4>
                    <!-- <h6 class="card-subtitle">Use default tab with class <code>customtab</code></h6> -->
                    <!-- Nav tabs -->
                    <!-- <ul class="nav nav-tabs customtab2" role="tablist">
                                                                        <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#home7" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Single Leave Date</span></a> </li>
                                                                        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile7" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Multiple Leave Dates</span></a> </li>
                                                                    </ul> -->
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" action="{{ route('save-others-leave') }}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <!-- <label>Leave Type</label> -->
                                                <div class="input-group mb-3">

                                                    <div class="btn-group mt-3" data-toggle="buttons" role="group">
                                                        <label class="btn btn-outline btn-info btn-dark">
                                                            <div class="custom-control custom-radio">
                                                                <input type="radio" id="customRadio1" name="leave_type"
                                                                    value="Normal" class="custom-control-input" checked>
                                                                <label class="custom-control-label" for="customRadio1"> <i
                                                                        class="ti-check text-active"
                                                                        aria-hidden="true"></i> Normal Leave</label>
                                                            </div>
                                                        </label>
                                                        {{--<label class="btn btn-outline btn-info btn-dark">
                                                            <div class="custom-control custom-radio">
                                                                <input type="radio" id="customRadio2" name="leave_type"
                                                                    value="Short" class="custom-control-input">
                                                                <label class="custom-control-label" for="customRadio2"> <i
                                                                        class="ti-check text-active"
                                                                        aria-hidden="true"></i> Short Leave</label>
                                                            </div>
                                                        </label>--}}
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label">Leave Category</label>
                                                <select id="leave_category" name="leave_category"
                                                    class="form-control custom-select" required>
                                                    <option value="">Choose a Category</option>
                                                    @foreach ($leave_category as $cat)
                                                        <option value="{{ $cat->leave_id }}">{{ $cat->leave_name }}
                                                        </option>
                                                    @endforeach
                                                    <option value="2">Maternity Leave</option>

                                                    <option value="3">Hajj Leave(With Pay)</option>

                                                    <option value="12">Study Leave PHD (With Pay)</option>

                                                    <option value="11">Study Leave Master's (With Pay)</option>

                                                    <option value="1">Study Leave (Without Pay)</option>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <label>Reason</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" class="form-control" name="reason"
                                                        placeholder="Reason" aria-label="Reason"
                                                        aria-describedby="basic-addon11" required maxlength="100">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Username</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="username"
                                                        placeholder="Username" aria-label="Username"
                                                        value="{{ $getSearchedUser->emp_name }}"
                                                        aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label>User ID</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" class="form-control" name="user_id"
                                                        placeholder="User ID" aria-label="User ID"
                                                        value="{{ $getSearchedUser->emp_id }}"
                                                        aria-describedby="basic-addon33" readonly>
                                                </div>
                                            </div>

                                            {{-- <div class="form-group">
                                    <label>Time IN</label>
                                    <div class="input-group mb-3">
                                        <input type="time" class="form-control" name="time_in" placeholder="Time IN" aria-label="Time IN" value="" aria-describedby="basic-addon33" readonly>
                                    </div>
                                </div> --}}
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Department</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" class="form-control" name="department"
                                                        placeholder="Department" aria-label="Department"
                                                        value="{{ $department->department_name }}"
                                                        aria-describedby="basic-addon22" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group" id="">
                                                <label>Days</label>
                                                <div class="input-group mb-3">

                                                    <input type="text" id="days" class="form-control"
                                                        name="days" placeholder="Days" aria-label="Days"
                                                        aria-describedby="basic-addon11" readonly>
                                                </div>
                                            </div>

                                            {{-- <div class="form-group">
                                        <label>Time OUT</label>
                                        <div class="input-group mb-3">
                                            <input type="time" class="form-control" name="time_out" placeholder="Time OUT" aria-label="Time OUT" aria-describedby="basic-addon33" readonly>
                                        </div>
                                    </div> --}}
                                        </div>

                                        <div class="col-md-4">
                                            {{-- <div class="form-group" id="">
                                        <label>Reason</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="reason" placeholder="Reason" aria-label="Reason" aria-describedby="basic-addon11" required>
                                        </div>
                                    </div> --}}

                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Start Date</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" id="startDate" class="form-control"
                                                        name="start_date" placeholder="Start Date"
                                                        aria-label="Start Date" aria-describedby="basic-addon22" required>
                                                </div>
                                            </div>

                                            <div class="form-group" id="eDate">
                                                <label for="exampleInputEmail1">End Date</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" id="endDate" class="form-control"
                                                        name="end_date" placeholder="End Date" aria-label="End Date"
                                                        aria-describedby="basic-addon22">
                                                </div>
                                            </div>
                                        </div>

                                    </div> <!-- Row -->
                                    <!-- <textarea id="mymce" name="area"></textarea> -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                    <button type="submit" class="btn btn-dark">Cancel</button>
                                </form>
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
        /*$(document).ready(function() {

                                                            //Disable previous days
                                                            var dtToday = new Date();

                                                            var month = dtToday.getMonth() + 1;
                                                            var day = dtToday.getDate() -3;
                                                            var year = dtToday.getFullYear();
                                                            if(month < 10)
                                                                month = '0' + month.toString();
                                                            if(day < 10)
                                                                day = '0' + day.toString();

                                                            var maxDate = year + '-' + month + '-' + day;

                                                            //alert(maxDate);
                                                            $('#startDate').attr('min', maxDate);
                                                            $('#endDate').attr('min', maxDate);

                                                        });*/
        $(document).ready(function() {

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
        });



        $("#endDate").on('change', function() {

            var fromdate = $("#startDate").val();
            var todate = $("#endDate").val();

            if ((fromdate == "")) {
                alert("Please enter start date");
                $('#endDate').val('');
                return false
            }

            var dt1 = new Date(fromdate);
            var dt2 = new Date(todate);

            var time_difference = dt2.getTime() - dt1.getTime();
            var result = time_difference / (1000 * 60 * 60 * 24) + 1;

            if (result <= 0) {
                alert('Please select proper dates.');
                $("#startDate").val('');
                $("#endDate").val('');
                $("#days").val('');

                return false;
            }

            $("#days").val(result);
        });

        $("#startDate").on('change', function() {

            var fromdate = $("#startDate").val();
            var todate = $("#endDate").val();

            if (todate != "") {
                if ((fromdate == "")) {
                    alert("Please enter start date");
                    $('#endDate').val('');
                    return false
                }

                var dt1 = new Date(fromdate);
                var dt2 = new Date(todate);

                var time_difference = dt2.getTime() - dt1.getTime();
                var result = time_difference / (1000 * 60 * 60 * 24) + 1;

                if (result <= 0) {
                    alert('Please select proper dates.');
                    $("#startDate").val('');
                    $("#endDate").val('');
                    $("#days").val('');

                    return false;
                }

                $("#days").val(result);
            }
        });

        $('input:radio[name="leave_type"]').on('change', function() {
            if ($(this).is(':checked') && $(this).val() == 'Normal') {
                $("#eDate").show();
                $('#leave_category').prop('selectedIndex', 0);
            } else {
                $("#eDate").hide();
                $('#leave_category' + ' option[value="8"]').prop('selected', true);
            }
        });
    </script>
@endsection
