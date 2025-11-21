@extends('layout.main')
@section('title', 'Auto Exam Timetable Reports')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>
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
                            <div class="p-20">
                                <h3 class="card-title">Search Criteria</h3>
                                <span class="badge badge-secondary">Offer Id(s): {{ request('offer_id') }}</span>

                                <form class="form pt-3" method="post" enctype="multipart/form-data">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label">Attend. %age</label>
                                                <input type="text" class="form-control " id="attend_percent"
                                                    name="attend_percent">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Offer ID</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control " id="offer_id"
                                                        name="offer_id">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Session No</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control " id="session_no"
                                                        name="session_no">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Batch ID</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control " id="batch_id"
                                                        name="batch_id">
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label">Student ID</label>
                                                <input type="text" class="form-control " id="student_id"
                                                    name="student_id">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Balance Less then</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control " id="bal_less_then"
                                                        name="bal_less_then">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Balance Greater then</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control " id="bal_grt_then"
                                                        name="bal_grt_then">
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <button id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                                </form>

                                <br>

                                <form method="post" enctype="multipart/form-data" target="_blank"
                                    action="{{ route('exam-attendance-sheet-with-picture') }}">
                                    @CSRF
                                    <input type="hidden" id="project_id" name="project_id"
                                        value="{{ request('project') }}">
                                    <input type="hidden" id="faculty_id" name="faculty_id"
                                        value="{{ request('faculty') }}">
                                    <input type="hidden" id="offer_type" name="offer_type"
                                        value="{{ request('offer_type') }}">
                                    <input type="hidden" id="exam_id" name="exam_id"
                                        value="{{ request('exam_id') }}">
                                    <input type="hidden" class="session_no" name="session_no" value="">

                                    <button type="submit" id="exam_as_with_picture"
                                        class="btn waves-effect waves-light btn-sm btn-dark mt-2">Exam Attendance Sheet
                                        With Picture</button>
                                </form>

                                <form method="post" enctype="multipart/form-data" target="_blank"
                                    action="{{ route('exam-attendance-sheet-without-picture') }}">
                                    @CSRF
                                    <input type="hidden" id="project_id" name="project_id"
                                        value="{{ request('project') }}">
                                    <input type="hidden" id="faculty_id" name="faculty_id"
                                        value="{{ request('faculty') }}">
                                    <input type="hidden" id="offer_type" name="offer_type"
                                        value="{{ request('offer_type') }}">
                                    <input type="hidden" id="exam_id" name="exam_id"
                                        value="{{ request('exam_id') }}">
                                    <input type="hidden" class="session_no" name="session_no" value="">

                                    <button type="submit" id="exam_as_without_picture"
                                        class="btn waves-effect waves-light btn-sm btn-dark mt-2">Exam Attendance Sheet
                                        Without Picture</button>
                                </form>

                                <form method="post" enctype="multipart/form-data" target="_blank"
                                    action="{{ route('exam-seating-plan-single-page') }}">
                                    @CSRF
                                    <input type="hidden" id="project_id" name="project_id"
                                        value="{{ request('project') }}">
                                    <input type="hidden" id="faculty_id" name="faculty_id"
                                        value="{{ request('faculty') }}">
                                    <input type="hidden" id="offer_type" name="offer_type"
                                        value="{{ request('offer_type') }}">
                                    <input type="hidden" id="exam_id" name="exam_id"
                                        value="{{ request('exam_id') }}">
                                    <input type="hidden" class="session_no" name="session_no" value="">

                                    <button type="submit" id="exam_seating_plan_single_page"
                                        class="btn waves-effect waves-light btn-sm btn-dark mt-2">Exam Seating Plan Single
                                        Page</button>
                                </form>

                                <form method="post" enctype="multipart/form-data" target="_blank"
                                    action="{{ route('exam-seating-plan-continue-pages-hcmd') }}">
                                    @CSRF
                                    <input type="hidden" id="project_id" name="project_id"
                                        value="{{ request('project') }}">
                                    <input type="hidden" id="faculty_id" name="faculty_id"
                                        value="{{ request('faculty') }}">
                                    <input type="hidden" id="offer_type" name="offer_type"
                                        value="{{ request('offer_type') }}">
                                    <input type="hidden" id="exam_id" name="exam_id"
                                        value="{{ request('exam_id') }}">
                                    <input type="hidden" class="session_no" name="session_no" value="">

                                    <button type="submit" id="exam_seating_plan_continue_pages_hcmd"
                                        class="btn waves-effect waves-light btn-sm btn-dark mt-2">Exam Seating Plan
                                        Continue Pages (HCMD)</button>
                                </form>

                                <form method="post" enctype="multipart/form-data" target="_blank"
                                    action="{{ route('print-exam-timetable-date-wise') }}">
                                    @CSRF
                                    <input type="hidden" id="project_id" name="project_id"
                                        value="{{ request('project') }}">
                                    <input type="hidden" id="faculty_id" name="faculty_id"
                                        value="{{ request('faculty') }}">
                                    <input type="hidden" id="offer_type" name="offer_type"
                                        value="{{ request('offer_type') }}">
                                    <input type="hidden" id="exam_id" name="exam_id"
                                        value="{{ request('exam_id') }}">
                                    <input type="hidden" class="session_no" name="session_no" value="">

                                    <button type="submit" id="print_exam_timetable_date_wise"
                                        class="btn waves-effect waves-light btn-sm btn-dark mt-2">Print Exam Timetable Date
                                        Wise</button>
                                </form>

                                <form method="post" enctype="multipart/form-data" target="_blank"
                                    action="{{ route('print-exam-timetable-teacher-wise') }}">
                                    @CSRF
                                    <input type="hidden" id="project_id" name="project_id"
                                        value="{{ request('project') }}">
                                    <input type="hidden" id="faculty_id" name="faculty_id"
                                        value="{{ request('faculty') }}">
                                    <input type="hidden" id="offer_type" name="offer_type"
                                        value="{{ request('offer_type') }}">
                                    <input type="hidden" id="exam_id" name="exam_id"
                                        value="{{ request('exam_id') }}">
                                    <input type="hidden" class="session_no" name="session_no" value="">

                                    <button type="submit" id="print_exam_timetable_teacher_wise"
                                        class="btn waves-effect waves-light btn-sm btn-dark mt-2">Print Exam Timetable
                                        Teacher Wise</button>
                                </form>

                                {{--                                <button type="button" id="exam_seating_plan_continue_pages" class="btn waves-effect waves-light btn-sm btn-dark mt-2">Exam Seating Plan Continue Pages</button> --}}

                                {{--                                <button type="button" id="print_exam_timetable_room_wise" class="btn waves-effect waves-light btn-sm btn-dark mt-2">Print Exam Timetable Room Wise</button> --}}
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Batches</h4>
                    <div class="table-responsive">
                        <table class="table color-table primary-table" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th>Batch ID</th>
                                    <th>Batch Name</th>
                                    <th>Reg Stds</th>
                                </tr>
                            </thead>
                            <tbody id="content">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection


@section('script')

    <script>
        $("#submitBtn").on('click', function() {
            var attend_percent = $("#attend_percent").val();
            var offer_id = $("#offer_id").val();
            var session_no = $("#session_no").val();
            var batch_id = $("#batch_id").val();
            var student_id = $("#student_id").val();
            var bal_less_then = $("#bal_less_then").val();
            var bal_grt_then = $("#bal_grt_then").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#content").html(
                '<tr><td colspan="5" align="center"><img src="{{ asset('/public/loading_icon//public/loading_icon.gif') }}" width="50%"></td></tr>'
            );

            $.ajax({
                url: "{{ route('exam-batches-ajax') }}",
                type: "POST",
                data: {
                    _token: _token,
                    offer_id: offer_id
                },
                success: function(data) {
                    $("#content").html(data);
                }
            });
        });


        $("#exam_as_with_picture").on('click', function() {
            var session_no = $("#session_no").val();

            if (session_no == '') {
                alert('Please enter session no');
                $("#session_no").focus();
                return false;
            }

            $(".session_no").val(session_no);
        });
    </script>
@endsection
