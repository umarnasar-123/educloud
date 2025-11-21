@extends('layout.main')
@section('title', 'Printing Exam Schedule and Attendance Sheet')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->



    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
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

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #f4f6f9;">
                    <!-- <h4 class="card-title">Search Student</h4> -->

                    <form action="{{ route('paper-print-result') }}" id="searchForm" class="validation-wizard wizard-circle"
                        method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="container mt-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="offer_btn">Offering Type</label>
                                        <select class="custom-select select2" required id="offer_btn" name="offer">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($offer_type as $offer)
                                                <option value="{{ $offer->type1 }}">{{ $offer->type1 }}</option>
                                            @endforeach
                                        </select>
                                        <div id="searchError" class="alert alert-danger mt-2 d-none"></div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="project_id">Project</label>
                                        <select class="custom-select select2" required name="project" id="project_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($project as $projects)
                                                <option value="{{ $projects->project_id }}">{{ $projects->project }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="searchError" class="alert alert-danger mt-2 d-none"></div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="faculty_id">Faculty</label>
                                        <select class="custom-select select2" required name="faculty" id="faculty_id">
                                            <option value="">- Select -</option>
                                            @foreach ($faculty as $faculty)
                                                <option value="{{ $faculty->faculty_id }}">{{ $faculty->faculty }}</option>
                                            @endforeach
                                        </select>
                                        <div id="facultyError" class="alert alert-danger mt-2 d-none"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <input type="submit" value="Search" class="btn btn-success">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



    <!-- Modal for Print Reports -->
    <div class="modal fade" id="PrintReports" tabindex="-1" role="dialog" aria-labelledby="PrintReportsLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="PrintReportsLabel">Print Exam Schedule and Attendance Sheet</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p><strong>Exam ID:</strong> <span id="examId" class="badge badge-cyan"
                            style="font-size: 12px;"></span></p>

                    {{--                    <form id="printSheetForm"> --}}
                    <input type="hidden" id="exam_id" name="exam_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="sessionSelect">Select Session</label>
                                <select id="sessionSelect" name="session_no" class="select2" required>
                                    <option value="" selected>Select Session</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3">

                        {{--                            <label><a class="text-primary"> Print Exam Attendance Sheet With Picture </a></label> --}}
                        <form method="post" enctype="multipart/form-data" target="_blank"
                            action="{{ route('exam-attendance-sheet-with-picture') }}">
                            @CSRF
                            <input type="hidden" id="project_id" name="project_id" value="{{ request('project') }}">
                            <input type="hidden" id="faculty_id" name="faculty_id" value="{{ request('faculty') }}">
                            <input type="hidden" id="offer_type" name="offer_type" value="{{ request('offer') }}">
                            <input type="hidden" id="exam_id" class="exam_id" name="exam_id"
                                value="{{ request('exam_id') }}">
                            <input type="hidden" class="session_no" name="session_no" value="">

                        </form>
                    </div>
                    <div class="form-group">
                        {{--                            <label><a class="text-primary"> Print Exam Attendance Sheet Without Picture </a></label> --}}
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
                        <label>
                            <a target="_blank" id="printWithPicture" href="/examattendancesheet/pdf/"
                                class="text-primary">
                                Print Exam Attendance Sheet With Picture
                            </a>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            <a target="_blank" id="printWithoutPicture" name="printWithoutPicture" value="2"
                                href="/examattendancesheet/pdf/" class="text-primary">
                                Print Exam Attendance Sheet Without Picture
                            </a>
                        </label>
                    </div>
                    <div class="mt-4 text-right">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                    {{--                    </form> --}}
                </div>
            </div>
        </div>
    </div>


    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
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

                        <div class="card-body">
                            <h4 class="card-title"></h4>
                            <h6 class="card-subtitle"></h6>
                            <div class="table-responsive m-t-40">
                                <h1>Exam Time Table Schedule</h1>
                                <form action="{{ url('save_std_attendance') }}" method="POST">
                                    @csrf
                                    <table id="example23"
                                        class="display nowrap table table-hover table-responsive table-striped table-bordered"
                                        cellspacing="0" width="100%">
                                        <thead>

                                            @if ($errors->first('leave_start'))
                                                <div class="text-danger">
                                                    {{ $errors->first('leave_start') }}
                                                </div>
                                            @endif
                            </div>
                        </div>
                        <tr>
                            <th>S.No</th>
                            <th>Exam Id</th>
                            <th>Exam Type</th>
                            <th>Offer Ids</th>
                            <th>Lab Courses</th>
                            <th>Sessions</th>
                            <th>Seats</th>
                            <th>Status</th>
                            <th>Reports</th>
                            <th>Exam Date</th>
                            <th>Adjust</th>
                            <th>Room Plan</th>
                            <th>Reports</th>
                            <th>Schedule By</th>
                            <th>Entry Date</th>
                        </tr>
                        </thead>

                        <tbody>
                            @foreach ($offers as $key => $row)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $row->exam_id }}</td>
                                    <td>{{ $row->exam_type }}</td>
                                    <td>{{ $row->offer_ids }}</td>
                                    <td>{{ $row->include_lab_courses }}</td>
                                    <td>{{ $row->no_of_sessions }}</td>
                                    <td>{{ $row->total_seats }}</td>
                                    <td>{{ $row->status_for_student }}</td>
                                    <td class="u-tL" headers="REPORTS">
                                        <a class="btn btn-clr" href="javascript:void(0);"
                                            onclick="openPrintModal('{{ $row->exam_id }}');">
                                            Print Sheets
                                        </a>
                                    </td>
                                    <td>{{ $row->exam_date }}</td>
                                    <td>{{ $row->adjust }}</td>
                                    <td>{{ $row->room_plan }}</td>
                                    <td>{{ $row->reports }}</td>
                                    <td>{{ $row->schedule_by }}</td>
                                    <td>-</td>
                                </tr>
                            @endforeach

                        </tbody>
                        </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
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

                        <div class="card-body">
                            <h4 class="card-title"></h4>
                            <h6 class="card-subtitle"></h6>
                            <div class="table-responsive m-t-40">
                                <h1>Find Offer IDs For Exam Timetable</h1>
                                {{-- <form action="{{ url('save_std_attendance') }}" method="POST">
                                            @csrf --}}
                                {{-- <div class="col-md-2 float-right">
                                                <a href="{{ route('enter-egrade-exam') }}"
                                                    class="btn btn-success  d-lg-block m-l-15">
                                                    <i class="fa fa-plus-circle"></i> Add New</a>
                                            </div> --}}
                                <table id="example23"
                                    class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                                    width="100%">
                                    <thead>

                                        @if ($errors->first('leave_start'))
                                            <div class="text-danger">
                                                {{ $errors->first('leave_start') }}
                                            </div>
                                        @endif
                            </div>
                        </div>
                        <tr>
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
                                    <td>{{ $row->offer_id }}</td>
                                    <td>{{ $row->program }}</td>
                                    <td>{{ $row->offer_type }}</td>
                                    <td>{{ date('d-M-y', strtotime($row->reg_start_date)) }}</td>
                                    <td>{{ date('d-M-y', strtotime($row->reg_end_date)) }}</td>
                                    <td>{{ date('d-M-y', strtotime($row->evaluation_date)) }}</td>
                                    <td>{{ date('d-M-y', strtotime($row->activity_end_date)) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        </table>
                        {{--                                </form> --}}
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
        function openPrintModal(exam_id) {
            $("#exam_id").val(exam_id);
            $('#examId').text(exam_id);

            $(".exam_id").val(exam_id);

            // console.log('Opening modal for exam_id:', exam_id);

            $.ajax({
                type: "GET",
                url: "/paperprint/generatess/getSessionData",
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
                        alert("No sessions found for this exam.");
                    }
                },
                error: function() {
                    alert("Error fetching session data.");
                }
            });

            $('#PrintReports').modal('show');
        }





        $("#sessionSelect").on('change', function() {
            $(".session_no").val($(this).val());
        })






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
            $('#example23').DataTable({
                // responsive: true,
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
                // console.log(this.value);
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
