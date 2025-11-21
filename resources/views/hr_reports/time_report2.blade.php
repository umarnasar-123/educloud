@extends('layout.main')
@section('title','Time Report')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Time Report</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Time Report</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="card-title">Employee Time Detail</h4>
                            <h6 class="card-subtitle">Search Month</h6>
                            <form method="POST" action="{{ url('/individual/attendance/time/search') }}">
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
                                    <div class="col-md-2">
                                        <label>Start Date:</label>
                                        <div class='input-group mb-3'>
                                            <input type='text' class="form-control singledate1" name="start_date" @if(request('start_date')) value="{{request('start_date')}}" @endif/>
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
                                    <div class="col-md-2">
                                        <label>End Date:</label>
                                        <div class='input-group mb-3'>
                                            <input type='text' class="form-control singledate2" name="end_date" @if(request('end_date')) value="{{request('end_date')}}" @endif/>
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

                                    <div class="col-md-2">
                                        <label>Project:</label>
                                        <div class='input-group mb-3'>
                                            <select id="project" name="project" class="form-control custom-select select2">
                                                <option value="">Choose Project</option>
                                                @foreach ( $project as $p )
                                                    <option value="{{ $p->project_id }}" @if($p->project_id == request('project')) selected @endif >{{ $p->project }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <label>Faculty:</label>
                                        <div class='input-group mb-3'>
                                            <select id="faculty" name="faculty" class="form-control custom-select select2">
                                                <option value="">Choose Faculty</option>
                                                @foreach ( $faculty as $f )
                                                    <option value="{{ $f->faculty_id }}" @if($f->faculty_id == request('faculty')) selected @endif >{{ $f->faculty }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <label>Institute:</label>
                                        <div class='input-group mb-3'>
                                            <select id="institute" name="institute" class="form-control custom-select select2">
                                                <option value="">Choose Institute</option>
                                                @foreach ( $institute as $i )
                                                    <option value="{{ $i->institute_code }}" @if($i->institute_code == request('institute')) selected @endif >{{ $i->institute_code }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <label>Department:</label>
                                        <div class='input-group mb-3'>
                                            <select id="department" name="department" class="form-control custom-select select2">
                                                <option value="">Choose Department</option>
                                                @foreach ( $departments as $d )
                                                    <option value="{{ $d->department_id }}" @if($d->department_id == request('department')) selected @endif >{{ $d->department_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <div class='input-group' style="margin-top: 30px;">
                                            <button type="submit" target="_blank" class="btn btn-primary mb-2 d-lg-block m-l-15">Search</button>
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

        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th rowspan="3">Sr. No.</th>
                                <th rowspan="3">Employee No.</th>
                                <th rowspan="3">Employee Name</th>
                                @foreach($header as $attendanceRecord)
                                    <th colspan="2">{{date('d-M-y',strtotime($attendanceRecord->attend_date))}}</th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($header as $attendanceRecord2)
                                    <th colspan="2">{{date('l',strtotime($attendanceRecord2->attend_date))}}</th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($header as $attendanceRecord)
                                    <th>Time-In</th>
                                    <th>Time-Out</th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $sr_no = 1;
                                //$dates = ['2024-07-21', '2024-07-22', '2024-07-23', '2024-07-24', '2024-07-25', '2024-07-26'];
                            @endphp
                            @foreach($attendanceData as $empId => $info)
                                @php //dd($info) @endphp
                                <tr>
                                    <td>{{ $sr_no++ }}</td>
                                    <td>{{ $empId }}</td>
                                    <td>{{ $info['name'] }}</td>
                                    @foreach($dates as $date)
                                        @php
                                            $record = $info['dates'][$date] ?? null;
                                        @endphp
                                        <td>{{ $record['in_time'] ?? '' }}</td>
                                        <td>{{ $record['out_time'] ?? '' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>




        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
