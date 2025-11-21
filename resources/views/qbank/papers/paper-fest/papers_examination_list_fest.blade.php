@extends('layout.main')
@section('title', 'Paper Management')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Paper List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Paper List</li>


                    {{-- {{ dd(count($getOffer_no_with_info) ) }} --}}
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            @php

                $faculties = DB::table('faculties')
                    ->whereIn('faculty_id', [2, 1, 6, 7, 3, 5])
                    ->get();

            @endphp
            {{-- <form method="GET" action="{{ route('f-questions-paper-list-fest-examination') }}">
                @csrf
                <div class="row">
                       <div class="col-md-2">
                        <div class="form-group">
                            <label>Offer No</label>
                            <input type="text" class="form-control" name="offer_no" value="{{ request('offer_no') }}">
                        </div>
                    </div>
                    <div class="col-md-2 ml-7"  >
                        <div class="form-group">
                            <label>Select Faculty</label>
                            <select class="form-control custom-select select2" name="facultyId" >
                                <option selected disabled value="">Select Faculty</option>
                                @foreach ($faculties as $item)
                                    <option value="{{ $item->faculty_id }}"
                                        {{ request('facultyId') == $item->faculty_id ? 'selected' : '' }}>
                                        {{ $item->faculty_short_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2" stylye="margin-left: 44px;">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" class="form-control" name="start_date"
                                value="{{ request('start_date') }}">
                        </div>
                    </div>





                    <div class="col-md-2 mt-4">
                        <button type="submit" class="btn btn-danger mr-2">Filter</button>
                        <a href="{{ route('f-questions-paper-list-fest-examination') }}" class="btn btn-secondary">Reset</a>
                    </div>

                </div>
                <div class="container">

                </div>


            </form> --}}
            <form method="GET" action="{{ route('f-questions-paper-list-fest-examination') }}">
                <div class="form-row align-items-end">

                    <div class="form-group col-md-2">
                        <label for="offer_no">Offer No</label>
                        <input type="text" class="form-control" id="offer_no" name="offer_no"
                            value="{{ request('offer_no') }}">
                    </div>

                    <div class="form-group col-md-3">
                        <label for="faculty_id">Select Faculty</label>
                        <select name="faculty_id" id="faculty_id" class="form-control">
                            <option value="">Select Faculty</option>
                            @foreach ($faculties as $item)
                                <option value="{{ $item->faculty_id }}"
                                    {{ request('facultyId') == $item->faculty_id ? 'selected' : '' }}>
                                    {{ $item->faculty_short_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>



                    <div class="form-group col-md-2">
                        <label for="end_date">Start Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date"
                            value="{{ request('end_date') }}">
                    </div>
                     <div class="form-group col-md-2">
                        <label for="start_date">End Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date"
                            value="{{ request('start_date') }}">
                    </div>

                    <div class="form-group col-md-3">
                        <button type="submit" class="btn btn-danger mr-2">Filter</button>
                        <a href="{{ route('f-questions-paper-list-fest-examination') }}" class="btn btn-secondary">Reset</a>
                    </div>

                </div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            {{-- <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
            {{-- <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
            {{-- <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
            {{-- </ol> --}}
            {{-- <h4 class="card-title">Courses List</h4> --}}



            <div class="table-responsive">
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead class="bg-success text-white">
                        <tr>
                            <th>S.No</th>
                            <th>Program</th>
                            <th>Faculty</th>
                            <th>Teacher</th>
                            <th>Offer No</th>
                            <th>Course Title</th>
                            <th>Offer Type</th>
                            <th>No.Questions</th>

                            <th>Paper Term</th>
                            <th>Paper Duration</th>
                            <th>Created On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($getOffer_no_with_info as $key => $item)
                            @php
                                $questionHard = DB::table('qb_paper_questions_fest')
                                    ->where('qb_fest_paper_id', $item->id)
                                    ->where('difficulty_index', 'Hard')
                                    ->count();
                                $questionModerate = DB::table('qb_paper_questions_fest')
                                    ->where('qb_fest_paper_id', $item->id)
                                    ->where('difficulty_index', 'Moderate')
                                    ->count();
                                $questionEasy = DB::table('qb_paper_questions_fest')
                                    ->where('qb_fest_paper_id', $item->id)
                                    ->where('difficulty_index', 'Easy')
                                    ->count();
                            @endphp
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $item->programs_program_short_name }}</td>
                                <td>{{ $item->faculties_faculty_short_name }}</td>
                                <td>{{ $item->teacher_name }}</td>
                                <td>{{ $item->offer_no }}</td>
                                <td>{{ $item->courses_course_title }}</td>
                                <td>{{ $item->offer_type }}</td>
                                <td>
                                    {{-- {{ 'Hard: ' . $questionHard }}
                                    {{ 'Moderate: ' . $questionModerate }}
                                    {{ 'Easy: ' . $questionEasy }} --}}
                                    Total: {{ (float) $questionEasy + (float) $questionModerate + (float) $questionHard }}
                                </td>
                                <td>{{ $item->paper_term ?? '' }}</td>

                                <td>{{ isset($item->paper_time) ? $item->paper_time . ' minutes ' : '0 minutes' }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</td>

                                <td>
                                    @php
                                        $pageNo = '10488';
                                        $viewRight = 'Y';
                                        $empId = auth()->user()->emp_id;

                                        $employeeRight = DB::table('employee_rights')
                                            ->where('page_no', $pageNo)
                                            ->where('view_right', $viewRight)
                                            ->where('emp_id', $empId)
                                            ->first();
                                    @endphp

                                    @if (isset($employeeRight))
                                     {{-- yaha --}}
                                        @php
                                            $exist = DB::table('dn_exm_pper_2f_fg_emp')
                                                ->where('emp_id', Auth::user()->emp_id)
                                                ->where('status', '1')
                                                ->first();
                                            // dd( $exist );
                                        @endphp

                                        @if ($exist)
                                            <form action="{{ route('otp.form_fg') }}" method="get" target="blank">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $item->id }}">
                                                <input type="hidden" name="program"
                                                    value="{{ $item->programs_program_short_name }}">
                                                <input type="hidden" name="faculty"
                                                    value="{{ $item->faculties_faculty_short_name }}">
                                                <input type="hidden" name="offer_no" value="{{ $item->offer_no }}">
                                                <input type="hidden" name="course_title"
                                                    value="{{ $item->courses_course_title }}">



                                                <button type="submit" class="btn btn-primary btn-sm">Generate
                                                    Paper</button>
                                            </form>
                                        @else
                                            <a href="{{ route('2fa.setup_fg') }}" class="btn btn-primary btn-sm">Go to QR
                                                Scan First</a>
                                        @endif
                                    @else
                                        <script>
                                            window.location.href = '/no/access/denied'; // Redirect to a 404 page
                                        </script>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script> --}}
    <script>
        $(document).ready(function() {

            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'asc']
                ],
                pageLength: 30,
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>


@endsection
