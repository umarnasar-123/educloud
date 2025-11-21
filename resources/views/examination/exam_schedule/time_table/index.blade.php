@extends('layout.main')
@section('title', 'Time Table Generation')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .offerBadge {
        float: left !important;
        color: #fff !important;
        background: #f5821e !important;
        padding: 4px 20px 4px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
        font-size: 14px;
    }

    .offerBadge:after {
        content: '';
        width: 0;
        height: 0;
        top: 0;
        position: absolute;
        right: 0;
        border-right: 13px solid #fff;
        border-top: 13px solid transparent;
        border-bottom: 13px solid transparent;
    }

    .modal-card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }
</style>

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b>@yield('title')</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal For Print Reports -->
    <div class="modal fade" id="PrintReports" tabindex="-1" role="dialog" aria-labelledby="PrintReportsLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-card">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold font-20" id="PrintReportsLabel">
                        Print Exam Schedule & Attendance Sheet
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>
                        <strong class="card-title">Exam ID:</strong>
                        <span id="examId" class="badge badge-cyan" style="font-size: 12px;">
                        </span>
                    </p>

                    <input type="hidden" id="exam_id" name="exam_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="font-weight-bold" for="sessionSelect">Sessions</label>
                                <select id="sessionSelect" name="session_no" class="select2" required>
                                    <option value="" selected>Select Session</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <form method="post" enctype="multipart/form-data" target="_blank"
                            action="{{ route('exam-attendance-sheet-with-picture') }}">
                            @CSRF
                            <input type="hidden" id="project_id" name="project_id" value="{{ $searchProjectTerm }}">
                            <input type="hidden" id="faculty_id" name="faculty_id" value="{{ $searchFacultyTerm }}">
                            <input type="hidden" id="offer_type" name="offer_type" value="{{ $searchOfferType }}">
                            <input type="hidden" id="exam_id" class="exam_id" name="exam_id"
                                value="{{ request('exam_id') }}">
                            <input type="hidden" class="session_no" name="session_no" value="">
                        </form>
                    </div>

                    <div class="form-group">
                        <form method="post" enctype="multipart/form-data" target="_blank"
                            action="{{ route('exam-attendance-sheet-without-picture') }}">
                            @CSRF
                            <input type="hidden" id="project_id" name="project_id" value="{{ request('project') }}">
                            <input type="hidden" id="faculty_id" name="faculty_id" value="{{ request('faculty') }}">
                            <input type="hidden" id="offer_type" name="offer_type" value="{{ request('offer') }}">
                            <input type="hidden" id="exam_id" class="exam_id" name="exam_id"
                                value="{{ request('exam_id') }}">
                            <input type="hidden" class="session_no" name="session_no" value="">
                        </form>

                        <a target="_blank" id="printWithPicture" href="/examattendancesheet/pdf/" class="btn btn-clrs">
                            Print Exam Attendance Sheet With Picture
                        </a>

                        <a target="_blank" id="printWithoutPicture" name="printWithoutPicture" value="2"
                            href="/examattendancesheet/pdf/" class="btn btn-clrs">
                            Print Exam Attendance Sheet Without Picture
                        </a>

                    </div>

                    {{-- <div class="form-group">
                        <a target="_blank" id="printWithoutPicture" name="printWithoutPicture" value="2"
                            href="/examattendancesheet/pdf/" class="btn btn-clrs">
                            Print Exam Attendance Sheet Without Picture
                        </a>
                    </div> --}}

                    <div class="mt-2 text-right">
                        <button type="button" class="btn btn-dangers" data-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: white;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{ route('time-table-result') }}" id=""
                        class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Offering Type</label>
                                    <select class="custom-select select2 form-control" required id="offer_btn"
                                        name="offer">

                                        <option value="">--- Select Offering Type ---</option>
                                        @foreach ($offer_type as $offer)
                                            <option value="{{ $offer->type1 }}"
                                                @if ($searchOfferType == $offer->type1) selected @endif>{{ $offer->type1 }}
                                            </option>
                                        @endforeach

                                    </select>
                                    {{-- <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Project </label>
                                    <select class="custom-select select2 form-control" required name="project"
                                        id="project_id">
                                        <option value="">--- Select Project ---</option>
                                        @foreach ($project as $projects)
                                            <option value="{{ $projects->project_id }}"
                                                @if ($searchProjectTerm == $projects->project_id) selected @endif>{{ $projects->project }}
                                            </option>
                                        @endforeach

                                    </select>
                                    {{-- <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Faculty</label>
                                    <select class="custom-select select2 form-control" required name="faculty"
                                        id="faculty_id">
                                        <option value="">--- Select Faculty ---</option>
                                        @foreach ($faculty as $faculty)
                                            <option value="{{ $faculty->faculty_id }}"
                                                @if ($searchFacultyTerm == $faculty->faculty_id) selected @endif>{{ $faculty->faculty }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2" style="margin-top: 1.5rem;">
                                <input type="submit" value="Search" name="submit" class="btn btn-success">
                            </div>

                        </div>
                    </form>
                </div>

                <div class="card-body" style="background: white;">
                    <h2 class="card-title"><span class="badge badge-cyan">For Lab</span></h2>
                    <div class="table-responsive">

                        <table id="courseReportTheory"
                            class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                            width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th class="text-nowrap">S.No</th>
                                    <th class="text-nowrap">Emp ID</th>
                                    <th class="text-nowrap">Emp Name</th>
                                    <th class="text-nowrap">Offer No.</th>
                                    <th class="text-nowrap">Course ID</th>
                                    <th class="text-nowrap">Course Code</th>
                                    <th class="text-nowrap">Course Title</th>
                                    <th class="text-nowrap">Course</th>
                                    <th class="text-nowrap">Section</th>
                                    <th class="text-nowrap">Download</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($timetablereports_lab as $key => $reports_lab)
                                    <tr>
                                        <td class="text-nowrap">{{ ++$key }}</td>
                                        <td class="text-nowrap">{{ $reports_lab->emp_id }}</td>
                                        <td class="text-nowrap">{{ $reports_lab->emp_name }}</td>
                                        <td class="text-nowrap">
                                            <span class="badge badge-dark">{{ $reports_lab->offer_no }}</span>
                                        </td>
                                        <td class="text-nowrap">{{ $reports_lab->course_id }}</td>
                                        <td class="text-nowrap"><span
                                                class="offerBadge">{{ $reports_lab->course_code }}</span>
                                        </td>
                                        <td class="text-nowrap">{{ $reports_lab->course_title }}</td>
                                        <td class="text-nowrap">{{ $reports_lab->thy_or_lab }}</td>
                                        <td class="text-nowrap">{{ $reports_lab->section }}</td>
                                        <td class="text-nowrap">
                                            <a class="btn btn-clr" target="_blank"
                                                href="{{ route('exam-time-table-lab-report', [$reports_lab->emp_id, $reports_lab->course_id, $reports_lab->offer_no]) }}">{{ $reports_lab->download }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-body" style="background: white;">
                    <h2 class="card-title"><span class="badge badge-cyan">For Theory</span></h2>
                    <div class="table-responsive">

                        <table id="courseReportLab" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th class="text-nowrap">S.No</th>
                                    <th class="text-nowrap">Emp ID</th>
                                    <th class="text-nowrap">Emp Name</th>
                                    <th class="text-nowrap">Offer No.</th>
                                    <th class="text-nowrap">Course ID</th>
                                    <th class="text-nowrap">Course Code</th>
                                    <th class="text-nowrap">Course Title</th>
                                    <th class="text-nowrap">Course</th>
                                    <th class="text-nowrap">Section</th>
                                    <th class="text-nowrap">Download</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($timetablereports_theory as $key => $reports_theory)
                                    <tr>
                                        <td class="text-nowrap">{{ ++$key }}</td>
                                        <td class="text-nowrap">{{ $reports_theory->emp_id }}</td>
                                        <td class="text-nowrap">{{ $reports_theory->emp_name }}</td>
                                        <td class="text-nowrap">
                                            <span class="badge badge-dark">{{ $reports_theory->offer_no }}</span>
                                        </td>
                                        <td class="text-nowrap">{{ $reports_theory->course_id }}</td>
                                        <td class="text-nowrap"><span
                                                class="offerBadge">{{ $reports_theory->course_code }}</span>
                                        </td>
                                        <td class="text-nowrap">{{ $reports_theory->course_title }}</td>
                                        <td class="text-nowrap">{{ $reports_theory->thy_or_lab }}</td>
                                        <td class="text-nowrap">{{ $reports_theory->section }}</td>
                                        <td class="text-nowrap">
                                            <a class="btn btn-clr btn-sm" target="_blank"
                                                href="{{ route('exam-time-table-theory-report', [$reports_theory->emp_id, $reports_theory->course_id, $reports_theory->offer_no]) }}">{{ $reports_theory->download }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive">
                                    <h3 class="card-title">Exam Time Table Schedule</h3>
                                    <hr>
                                    @csrf
                                    {{-- <input type="hidden" name="searchpatient" value="{{$searchpatient}}"> --}}
                                    <div class="col-md-2 float-right">
                                        {{-- <a href="{{route('new-time-table-generate')}}" class="btn btn-success  d-lg-block m-l-15"> --}}
                                        {{-- <i class="fa fa-plus-circle"></i> Add New</a> --}}
                                        <td>
                                            <form action="{{ url('new/timetable/generate') }}" mehod="GET">
                                                <input type="hidden" name="offer_type_id" class="btn btn-primary btn-sm"
                                                    value="{{ $searchOfferType }}">
                                                <input type="hidden" name="project_d" class="btn btn-primary btn-sm"
                                                    value="{{ $searchProjectTerm }}">
                                                <input type="hidden" name="faculty_id" class="btn btn-primary btn-sm"
                                                    value="{{ $searchFacultyTerm }}">
                                                <input type="submit" name="edit"
                                                    class="btn btn-clrs d-lg-block m-l-15" value="Add New">
                                            </form>
                                        </td>
                                    </div>
                                    {{-- <input type="hidden" name="searchedclass" value="{{$searchedclass}}"> --}}
                                    <table id="example23"
                                        class="display nowrap table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">
                                        <thead class="bg-success text-white">

                                            @if ($errors->first('leave_start'))
                                                <div class="text-danger">
                                                    {{ $errors->first('leave_start') }}
                                                </div>
                                            @endif

                                            <tr>
                                                <th class="text-nowrap">S.No</th>
                                                <th class="text-nowrap">Exam Id</th>
                                                <th class="text-nowrap">Exam Type</th>
                                                <th class="text-nowrap">Offer Ids</th>
                                                <th class="text-nowrap">Lab Courses</th>
                                                <th class="text-nowrap">Sessions</th>
                                                <th class="text-nowrap">Seats</th>
                                                <th class="text-nowrap">Status</th>
                                                <th class="text-nowrap">Edit</th>
                                                <th class="text-nowrap">Delete</th>
                                                <th class="text-nowrap">Print Exam Timetable</th>
                                                <th class="text-nowrap">Exam Date</th>
                                                <th class="text-nowrap">Adjust</th>
                                                <th class="text-nowrap">Room Plan</th>
                                                <th class="text-nowrap">Reports</th>
                                                <th class="text-nowrap">Schedule By</th>
                                                <th class="text-nowrap">Entry Date</th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            @foreach ($offers as $key => $row)
                                                <tr>
                                                    <td class="text-nowrap">{{ ++$key }}</td>
                                                    <td class="text-nowrap">
                                                        <a href="{{ route('time-table-inner', $row->exam_id) }}"
                                                            target="_blank">
                                                            <span class="badge badge-success">{{ $row->exam_id }}
                                                            </span>
                                                        </a>
                                                    </td>
                                                    <td class="text-nowrap"><span
                                                            class="offerBadge">{{ $row->exam_type }}</span></td>
                                                    <td class="text-nowrap">{{ $row->offer_ids }}</td>
                                                    <td class="text-nowrap">{{ $row->include_lab_courses }}</td>
                                                    <td class="text-nowrap">{{ $row->no_of_sessions }}</td>
                                                    <td class="text-nowrap">{{ $row->total_seats }}</td>
                                                    {{-- <td class="text-nowrap">
                                                        {{ $row->status_for_student ?? '' }}
                                                    </td> --}}
                                                    <td class="text-nowrap">
                                                        @if ($row->status_for_student == 'Show')
                                                            <span class="badge bg-success text-white">Show</span>
                                                        @elseif($row->status_for_student == 'Hide')
                                                            <span class="badge bg-danger text-white">Hide</span>
                                                        @else
                                                            <span
                                                                class="badge bg-secondary">{{ $row->status_for_student ?? '' }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <form action="{{ url('edit/timetable/header') }}" mehod="GET">
                                                            <input type="hidden" name="exam_id"
                                                                class="btn btn-primary btn-sm"
                                                                value="{{ $row->exam_id }}">
                                                            <input type="submit" name="edit"
                                                                class="btn btn-primary btn-clr btn-sm" value="Edit">
                                                        </form>
                                                    </td>
                                                    <td>
                                                        <a class="btn btn-sm btn-danger delete-exam" href="#"
                                                            data-id="{{ $row->exam_id }}">Delete
                                                        </a>
                                                    </td>
                                                    <td class="u-tL" headers="REPORTS">
                                                        <a class="btn btn-sm btn-linkedin" href="javascript:void(0);"
                                                            onclick="openPrintModal('{{ $row->exam_id }}');">
                                                            Print Exam Timetable & Attendance
                                                        </a>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <a class="btn btn-clrs btn-sm" target="_blank"
                                                            href="{{ route('time-table-exam-date-report', $row->exam_id) }}">{{ $row->exam_date }}
                                                        </a>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <a class="btn btn-clrs btn-sm" target="_blank"
                                                            href="{{ route('time-table-exam-adjust-report', $row->exam_id) }}">{{ $row->adjust }}
                                                        </a>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <a class="btn btn-clrs btn-sm" target="_blank"
                                                            href="{{ route('time-table-exam-room-plan-report', $row->exam_id) }}">{{ $row->room_plan }}
                                                        </a>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        {{-- <a class="btn btn-clrs btn-sm" target="_blank"
                                                            href="{{ url('/exam/batch/report') }}/{{ $searchProjectTerm }}/{{ $searchFacultyTerm }}/{{ $searchOfferType }}/{{ $row->exam_id }}/{{ $row->offer_ids }}">{{ $row->reports }}
                                                        </a> --}}
                                                        <form method="post" enctype="multipart/form-data"
                                                            target="_blank"
                                                            action="{{ route('print-exam-timetable-date-wise') }}">
                                                            @CSRF
                                                            <input type="hidden" id="project_id" name="project_id"
                                                                value="{{ $searchProjectTerm }}">
                                                            <input type="hidden" id="faculty_id" name="faculty_id"
                                                                value="{{ $searchFacultyTerm }}">
                                                            <input type="hidden" id="offer_type" name="offer_type"
                                                                value="{{ $searchOfferType }}">
                                                            <input type="hidden" id="exam_id" name="exam_id"
                                                                value="{{ $row->exam_id }}">
                                                            <input type="hidden" class="session_no" name="session_no"
                                                                value="">

                                                            <button type="submit" id="print_exam_timetable_date_wise"
                                                                class="btn waves-effect waves-light btn-sm btn-dark">
                                                                Print
                                                            </button>
                                                        </form>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <span class="label label-success">
                                                            {{ !empty($row->schedule_by) ? $row->schedule_by : '' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        {{ !empty($row->entry_date) ? date('Y-m-d', strtotime($row->entry_date)) : 'N/A' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{-- <input type="submit" class="form-group btn btn-primary" value="Save Attendance"> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title"></h4>
                            <h6 class="card-subtitle"></h6>
                            <div class="table-responsive">
                                <h3 class="card-title">Find Offer IDs For Exam Timetable</h3>
                                <hr>
                                <form action="{{ url('save_std_attendance') }}" method="POST">
                                    @csrf
                                    {{-- <input type="hidden" name="searchpatient" value="{{$searchpatient}}"> --}}
                                    {{-- <div class="col-md-2 float-right"> --}}
                                    {{-- <a href="{{route('enter-egrade-exam')}}" class="btn btn-success  d-lg-block m-l-15"> --}}
                                    {{-- <i class="fa fa-plus-circle"></i> Add New</a> --}}
                                    {{-- </div> --}}
                                    {{-- <input type="hidden" name="searchedclass" value="{{$searchedclass}}"> --}}
                                    <table id="example24"
                                        class="display nowrap table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">
                                        <thead class="bg-success text-white">

                                            @if ($errors->first('leave_start'))
                                                <div class="text-danger">
                                                    {{ $errors->first('leave_start') }}
                                                </div>
                                            @endif
                                            <tr>
                                                {{-- Offer ID	Program	Offer Type	Reg Start Date	Reg End Date	Evaluation Date	Activity End Date --}}

                                                <th>Offer ID</th>
                                                <th>Program</th>
                                                <th>Offer Type</th>
                                                <th>Reg Start Date</th>
                                                <th>Reg End Date</th>
                                                <th>Evaluation Date</th>
                                                <th>Activity End Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($table as $key => $row)
                                                <tr>
                                                    <td><span class="badge badge-cyan">{{ $row->offer_id }}</span></td>
                                                    <td>{{ $row->program }}</td>
                                                    <td><span class="offerBadge">{{ $row->offer_type }}</span></td>
                                                    <td>{{ date('Y-M-d', strtotime($row->reg_start_date)) }}</td>
                                                    <td>{{ date('Y-M-d', strtotime($row->reg_end_date)) }}</td>
                                                    <td>{{ date('Y-M-d', strtotime($row->evaluation_date)) }}</td>
                                                    <td>{{ date('Y-M-d', strtotime($row->activity_end_date)) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance"> --}}
                                </form>
                            </div>

                            {{--                        *******************************Partials Payments****************************************************** --}}

                            {{--                       ************************************************************************ --}}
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
        $(document).ready(function() {

            $("#sessionSelect").on("change", function() {
                var selectedSession = $(this).val();
                var selectedExamId = $('#exam_id').val();
                var baseUrl = "/examattendancesheet/pdf/";

                if (selectedExamId && selectedSession) {
                    $("#printWithPicture").attr("href", baseUrl + selectedExamId + '/' + selectedSession +
                        "?with_picture=1");
                    $("#printWithoutPicture").attr("href", baseUrl + selectedExamId + '/' +
                        selectedSession + "?with_picture=0");
                } else {
                    $("#printWithPicture").attr("href", baseUrl);
                    $("#printWithoutPicture").attr("href", baseUrl);
                }
            });

            // Prevent link opening if session_no is not selected
            $("#printWithPicture, #printWithoutPicture").on("click", function(e) {
                var selectedSession = $("#sessionSelect").val();
                if (!selectedSession) {
                    e.preventDefault(); // Prevent the link from opening
                    Swal.fire({
                        icon: "warning",
                        title: "Session Not Selected",
                        text: "Please select a session before proceeding!",
                    });
                }
            });

            // responsive table
            $('#sessionSelect').select2({
                width: '100%' // You can also set a specific value like '300px'
            });

        });


        // $(document).on('click', '.delete-exam', function(e) {
        //     e.preventDefault();

        //     let examId = $(this).data('id'); // Get exam_id from button
        //     let url = "{{ route('delete-time-table-header') }}"; // Route ka URL

        //     if (confirm('Are you sure you want to delete this Exam?')) {
        //         $.ajax({
        //             url: url,
        //             type: "POST",
        //             data: {
        //                 exam_id: examId,
        //                 _token: "{{ csrf_token() }}"
        //             },
        //             success: function(response) {
        //                 if (response.success) {
        //                     alert(response.message);
        //                     location.reload(); // Page reload karein ya row delete karein
        //                 } else {
        //                     alert('Failed to delete exam');
        //                 }
        //             },
        //             error: function() {
        //                 alert('Error occurred. Try again!');
        //             }
        //         });
        //     }
        // });



        $(document).on('click', '.delete-exam', function(e) {
            e.preventDefault();

            let examId = $(this).data('id'); // Get exam_id from button
            let url = "{{ route('delete-time-table-header') }}"; // Route ka URL

            Swal.fire({
                title: 'Are you sure?',
                html: `You want to delete this Exam ID: <span class="badge badge-success">${examId}</span>?`, // Badge style ke saath examId ko display kiya
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, Delete It!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: {
                            exam_id: examId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire(
                                    'Deleted!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    location.reload(); // Ya specific row ko remove karo
                                });
                            } else {
                                Swal.fire(
                                    'Failed!',
                                    'Failed to delete exam.',
                                    'error'
                                );
                            }
                        },
                        error: function() {
                            Swal.fire(
                                'Error!',
                                'Error occurred. Try again!',
                                'error'
                            );
                        }
                    });
                }
            });
        });



        function openPrintModal(exam_id) {
            $("#exam_id").val(exam_id);
            $('#examId').text(exam_id);

            $(".exam_id").val(exam_id);

            console.log('Opening Modal For Exam ID:', exam_id);

            $.ajax({
                type: "GET",
                url: "{{ route('paper-print-get-session-data') }}",
                data: {
                    exam_id: exam_id
                },
                success: function(response) {
                    // console.log('Session data received:', response); // Debugging line

                    $('#sessionSelect').empty().append('<option value="" selected>Select Session</option>');
                    if (response.sessions && response.sessions.length > 0) {
                        $.each(response.sessions, function(index, session) {
                            $('#sessionSelect').append(
                                `<option value="${session.session_no}">${session.date_time}</option>`
                            );
                        });
                    } else {
                        alert("No Sessions Found For This Exam.");
                    }
                },
                error: function() {
                    alert("Error Fetching Session Data.");
                }
            });

            $('#PrintReports').modal('show');
        }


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
            $('#example23').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {
            $('#courseReportTheory').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {
            $('#courseReportLab').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });


        $(document).ready(function() {
            $('#example24').DataTable({
                responsive: false,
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

            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('d-m-Y') ?>'); --}}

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
            }).find('input').change(function() {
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
