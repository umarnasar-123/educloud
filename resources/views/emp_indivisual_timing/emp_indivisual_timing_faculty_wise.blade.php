@extends('layout.main')

@section('title', 'Employee Individual Timings')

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
    <div class="row page-titles">

        <div class="col-md-6 align-self-center">

            <h4 class="text-themecolor">Employee Individual Timings</h4>

        </div>

        <div class="col-md-6 align-self-center text-right">

            <div class="d-flex justify-content-end align-items-center">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{ route('emp-timing-faculty-wise') }}">Employee Individual Timings</a>

                    </li>

                </ol>

            </div>

        </div>

    </div>



    <div class="row">

        <div class="col-12">

            @if (session()->has('success'))

                <div class="alert alert-success">

                    {{ session()->get('success') }}

                </div>

            @endif



            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif



        </div>

    </div>



    <div class="card">

        <div class="card-body p-b-0">

            <div class="tab-content">

                <div class="tab-pane active" id="home7" role="tabpanel">

                    {{-- <div class="p-20"> --}}

                    <form id="searchEmpForm" class="mt-4" method="get" action="{{ route('search-emp-timing-faculty-wise') }}">
                        @csrf

                        <div class="row">

                            <div class="col-md-8" style="margin-top: -28px;margin-bottom: 14px">

{{--                                @if (isset($employee))--}}

{{--                                    <div style="width: 100%;">--}}

{{--                                        <div style="width: 12%; float: left; margin-right: 1%;">--}}

{{--                                            <img style="border: 2px solid #CCC; border-radius: 8px;"--}}

{{--                                                 src="{{ @getimagesize(url('/public/profile_images/' . $employee->emp_id . '.jpg')) ? url('/public/profile_images/' . $employee->emp_id . '.jpg') : asset('/public/profile_images/avatar.png') }}"--}}

{{--                                                 class="img-fluid">--}}

{{--                                        </div>--}}

{{--                                        <div style="overflow: hidden;">--}}

{{--                                            <div class="d-flex align-items-center">--}}

{{--                                                <div style="color: rgb(0 128 0); font-size: 25px; font-weight: 600;">--}}

{{--                                                    {{ $employee->emp_name ? $employee->emp_name . ' S/O ' : '' }}{{ $employee->father_name }}--}}

{{--                                                </div>--}}

{{--                                            </div>--}}

{{--                                            <div style="color: rgb(0 128 0);font-weight: 400;">--}}

{{--                                                <b style="font-size: 16px;">{{ '(' . $employee->emp_id . ')' }}</b>--}}

{{--                                            </div>--}}

{{--                                            <div style="font-weight: 400; color: black;">--}}

{{--                                                <b style="font-size: 15px;">--}}

{{--                                                    {{ $employee->designation ? $employee->designation->designation . ' (' . $employee->emp_status . ')' : '' }}--}}

{{--                                                </b>--}}

{{--                                            </div>--}}

{{--                                            <div style="font-weight: 400; color: black; padding: 0px;">--}}

{{--                                                <b style="font-size: 15px;">--}}

{{--                                                    {{ $employee->project ? $employee->project->project . ' (' . $employee->faculty->faculty_short_name . ')-' . $employee->department->department_name : '' }}--}}

{{--                                                </b>--}}

{{--                                            </div>--}}

{{--                                        </div>--}}

{{--                                    </div>--}}





                                @if (isset($employee))
                                    <div style="width: 100%;">
                                        <div style="width: 12%; float: left; margin-right: 1%;">
                                            <img style="border: 2px solid #CCC; border-radius: 8px;"


                                                 src="{{ (url('/public/profile_images/' . $employee->emp_id . '.jpg')) ? url('/public/profile_images/' . $employee->emp_id . '.jpg') : asset('/public/profile_images/avatar.png') }}"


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

                            <div class="col-md-4" style="margin-top: -11px">

                                <div class="form-group">

                                    <div class="input-group-prepend">

                                <span class="input-group-text" id="basic-addon33"><i class="ti-user"></i></span>

                                        {{--                                <input type="text" class="form-control" id="search" name="search" placeholder="Search Employee ID " required>--}}
                                        
                                        <select id="search" name="searchemp" required class="form-control custom-select select2">
                                            <option value="" selected disabled>Choose Employee</option>
                                            @foreach ($employees as $row)
                                                <option value="{{ $row->emp_id }}" 
                                                        data-designation="{{ $row->designation }}" 
                                                        data-department="{{ $row->department_name }}">
                                                    {{ $row->emp_name }} - ({{ $row->emp_id }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="searchError" class="alert-danger"></div>
                                        <button id="searchBtn" type="submit" class="btn btn-dark">Search</button>
                                    </div>

                                    <small id="emailHelp" class="form-text text-muted">Search Employee by ID</small>

                                </div>

                            </div>

                        </div>

                    </form>

    </div>

    </div>

    {{-- </div> --}}



    </div>

    </div>



    <div class="card" style="background: #dee2e6;">

        <div class="card-body">

            <div class="tab-content">

                <div class="table-responsive m-t-40">

                    <form action="{{ url('empindindvtiming_update/faculty/wise/' . request('searchemp')) }}" id="empForm"

                          class="wizard-circle" method="post" enctype="multipart/form-data">

                        @csrf()

                        <button id="setDefaultTimingsBtn" class="btn btn-primary">Set Default Timming</button>

                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"

                               cellspacing="0" width="100%">

                            <thead>

                            @php

                                function formatMinutes($minutes)

                                {

                                    $now = \Carbon\Carbon::now();

                                    $then = $now->copy()->addMinutes($minutes);

                                    $hours = $now->diffInHours($then);

                                    $minutes = $now->diffInMinutes($then) - $hours * 60;

                                    return \sprintf('%d:%02d', $hours, $minutes);

                                }

                                $totalMinutes = 0;

                                $minutesToday = 0;

                            @endphp

                            <tr>

                                <th>S:No</th>

                                <th>Days</th>

                                <th>Time In</th>

                                <th>Time Out</th>

                                <th>Hours</th>

                            </tr>

                            </thead>

                            <tbody>

                            @if (count($posts))

                                {{-- @php $sno = 1; @endphp --}}

                                @foreach ($posts as $key => $val)

                                    @php

                                        $start = new \Carbon\Carbon($val->time_in);

                                        $end = new \Carbon\Carbon($val->time_out);

                                        $minutesToday = $start->diffInMinutes($end);

                                        $totalMinutes += $minutesToday;

                                    @endphp

                                    <tr>

                                        <td>{{++ $key  }}</td>

                                        <td>

                                            {{-- <input type="text" class="form-control col-md-6 "

                                                value="{{ $val->day_name }}" name="day_name[]"readonly> --}}

                                            <input type="text" id="dayName_{{ $key }}" name="day_name[]" class="form-control col-md-6" value="{{ $val->day_name }}" readonly>

                                        </td>

                                        <td>

                                            {{-- <input type="text" class="form-control col-md-6 "

                                                value="{{ $val->time_in }}" name="time_in[]" required> --}}

                                            <input type="text" id="timeIn_{{ $key }}" class="form-control col-md-6" value="{{ $val->time_in }}" name="time_in[]" required>

                                        </td>

                                        <td>

                                            {{-- <input type="text" class="form-control col-md-6"

                                                value="{{ $val->time_out }}" name="time_out[]" required> --}}

                                            <input type="text" id="timeOut_{{ $key }}" class="form-control col-md-6" value="{{ $val->time_out }}" name="time_out[]" required>

                                        </td>

                                        <td>{{ formatMinutes($minutesToday) }}</td>

                                    </tr>

                                    {{-- @php $sno++; @endphp --}}

                                @endforeach

                            @else

                                <div>

                                    <b style="font-size: 21px;font-weight: 500;" >No Employee data found</b>
                                </div>

                            @endif

                            </tbody>

                        </table>

                        <div class="col-md-3">

                            <input type="submit" style="width: 140px;height: 50px;font-size: 17px;" class="btn btn-success"

                                   name="submit" value="Update">

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>



@endsection



@section('script')



{{--    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>--}}





    <script>

        $(document).ready(function() {

            $('#search').select2({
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
        if (!employee.id) { return employee.text; } 
        return employee.text;
    }


            $('#setDefaultTimingsBtn').hide();



            if ($('table#example23 tbody tr').length === 0) {

                $('#setDefaultTimingsBtn').show();

            }



            $('#setDefaultTimingsBtn').click(function() {

                var defaultTimeIn = '08:00';

                var defaultTimeOut = '16:00';



                var dayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];



                $('table#example23 tbody').empty();



                $.each(dayNames, function(index, dayName) {

                    var timeIn = defaultTimeIn;

                    var timeOut = defaultTimeOut;



                    if (dayName === 'Saturday' || dayName === 'Sunday') {

                        timeIn = '00:00';

                        timeOut = '00:00';

                    }

                    var newRow = `

            <tr>

                <td>${++index}</td>

                <td><input type="text" class="form-control col-md-6" name="day_name[]" value="${dayName}" readonly></td>

                <td><input type="text" class="form-control col-md-6" name="time_in[]" value="${timeIn}" required></td>

                <td><input type="text" class="form-control col-md-6" name="time_out[]" value="${timeOut}" required></td>

                <td class="hours-cell"></td>

            </tr>

        `;

                    $('table#example23 tbody').append(newRow);

                });

                $('#setDefaultTimingsBtn').hide();

            });



            function calculateAndFillHours(row) {

                var timeIn = row.find('input[name="time_in[]"]').val();

                var timeOut = row.find('input[name="time_out[]"]').val();



                var startTime = moment(timeIn, 'HH:mm');

                var endTime = moment(timeOut, 'HH:mm');



                var duration = moment.duration(endTime.diff(startTime));

                var hours = Math.floor(duration.asHours());

                var minutes = Math.floor(duration.asMinutes()) - hours * 60;



                row.find('.hours-cell').text(hours + ':' + (minutes < 10 ? '0' : '') + minutes);

            }



            $(document).on('change', 'input[name="time_in[]"], input[name="time_out[]"]', function() {

                var row = $(this).closest('tr');

                calculateAndFillHours(row);

            });



            $('input[name="time_in[]"], input[name="time_out[]"]').each(function() {

                var row = $(this).closest('tr');

                calculateAndFillHours(row);

            });

        });



    </script>





@endsection
