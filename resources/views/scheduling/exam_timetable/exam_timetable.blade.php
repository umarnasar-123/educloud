@extends('layout.main')
@section('title','Generating Auto Exam Timetable')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Generating Auto Exam Timetable</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Generating Auto Exam Timetable</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

        @if(session()->has('status'))
            <div class="alert alert-success">
                {{ session()->get('status') }}
            </div>
        @endif

        @if(session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="get" enctype="multipart/form-data" action="{{route('save-exam-timetable')}}">
                                @CSRF
                                <div class="row">

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">Project</label>
                                        <select id="project" name="project" class="form-control custom-select" required>
                                            <option value="">Choose a Project</option>
                                            @if(!empty(request('project')))
                                                @foreach ( $projects as $pro )
                                                    <option value="{{ $pro->project_id }}" {{ ( $pro->project_id == request('project') )? 'selected' : '' }}>{{ $pro->project }}</option>
                                                @endforeach
                                            @else
                                                @foreach ( $projects as $pro )
                                                    <option value="{{ $pro->project_id }}">{{ $pro->project }}</option>
                                                @endforeach
                                            @endif


                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Faculty</label>
                                        <div class="input-group mb-3">
                                            <select id="faculty" name="faculty" class="form-control custom-select" required>
                                                <option value="">Choose a Faculty</option>
                                                @if(!empty(request('faculty')))
                                                    @foreach ( $faculties as $fac )
                                                        <option value="{{ $fac->faculty_id }}" {{ ( $fac->faculty_id == request('faculty') )? 'selected' : '' }}>{{ $fac->faculty }}</option>
                                                    @endforeach
                                                @else
                                                    @foreach ( $faculties as $fac )
                                                        <option value="{{ $fac->faculty_id }}">{{ $fac->faculty }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Offer Type</label>
                                        <div class="input-group mb-3">
                                            <select id="offer_type" name="offer_type" class="form-control custom-select" required>
                                                <option value="">Choose an Offer type</option>
                                                @if(!empty(request('offer_type')))
                                                    @foreach ( $offer_type as $ot )
                                                        <option value="{{ $ot->type1 }}" {{ ( $ot->type1 == request('offer_type') )? 'selected' : '' }}>{{ $ot->type1 }}</option>
                                                    @endforeach
                                                @else
                                                    @foreach ( $offer_type as $ot )
                                                        <option value="{{ $ot->type1 }}">{{ $ot->type1 }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                </div>

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                            </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            @if(!empty(request('project')))

            <div class="card">
                <div class="card-body">

                    <form class="form pt-3" method="get" target="_blank" action="{{route('lab-attendance')}}">
                        <input type="hidden" name="project_id" value="{{request('project')}}">
                        <input type="hidden" name="faculty_id" value="{{request('faculty')}}">
                        <input type="hidden" name="offer_types" value="{{request('offer_type')}}">
                        <input type="submit" class="btn btn-success btn-md mr-2" value="View Report">
                    </form>
                    <br>


                    <div class="table-responsive">
                        <table class="table color-table primary-table" style="font-size: 12px;">
                            <thead>
                            <tr>
                                <th>Emp Id</th>
                                <th>Offer No</th>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th>Course Id</th>
                                <th>Emp Name</th>
                                <th>Thy Or Lab</th>
                                <th>Section</th>
                                <th>Download</th>
                            </tr>
                            </thead>
                            <tbody id="content">
                            @foreach ($labAttendance as $su)
                           <tr>
                                <td>{{$su->emp_id}}</td>
                                <td>{{$su->offer_no}}</td>
                                <td>{{$su->course_code}}</td>
                                <td>{{$su->course_title}}</td>
                                <td>{{$su->course_id}}</td>
                                <td>{{$su->emp_name}}</td>
                                <td>{{$su->thy_or_lab}}</td>
                                <td>{{$su->section}}</td>
                                <td><a target="_blank" href="{{url('/lab/student/attendance/'.$su->emp_id.'/'.$su->offer_no.'/'.$su->course_id)}}" class="btn btn-success btn-xs mr-2">Download</a></td>
                            </tr>
                            @endforeach
                            <tr>
                                <td colspan="3"></td>
                                <td colspan="2">{{ $labAttendance->appends(request()->query())->links() }}</td>
                                <td colspan="3"></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Exam Time Table Schedule</h4>
                    <div class="table-responsive">
                        <table class="table color-table warning-table" style="font-size: 12px;">
                            <thead>
                            <tr>
                                <th>Exam Id</th>
                                <th>Exam Type</th>
                                <th>Offer Ids</th>
                                <th>LabCourses</th>
                                <th>Sessions</th>
                                <th>Seats</th>
                                <th>Status</th>
                                <th>Exam Date</th>
                                <th>Adjust</th>
                                <th>Room Plan</th>
                                <th>Reports</th>
                                <th>Schedule By</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody id="content2">
                            @foreach($examTimetable as $et)
                            <tr>
                                <td><a target="_blank" href="/edit/specific/exam/{{$et->exam_id}}" class="btn btn-primary btn-xs mr-2">{{$et->exam_id}}</a></td>
                                <td>{{$et->exam_type}}</td>
                                <td>{{$et->offer_ids}}</td>
                                <td>{{$et->include_lab_courses}}</td>
                                <td>{{$et->no_of_sessions}}</td>
                                <td>{{$et->total_seats}}</td>
                                <td>{{$et->status_for_student}}</td>
                                <td><a target="_blank" href="/edit/exam/date/{{$et->exam_id}}" class="btn btn-danger btn-xs mr-2">{{$et->exam_date}}</a></td>
                                <td><a target="_blank" href="/edit/specific/exam/{{$et->exam_id}}" class="btn btn-info btn-xs mr-2">{{$et->adjust}}</a></td>
                                <td><a target="_blank" href="/exam/room/plan/{{$et->exam_id}}" class="btn btn-warning btn-xs mr-2">{{$et->room_plan}}</a></td>
                                <td><a target="_blank" href="/exam/batch/report/{{$project}}/{{$faculty}}/{{$offer_types}}/{{$et->exam_id}}/{{$et->offer_ids}}" class="btn btn-dark btn-xs mr-2">{{$et->reports}}</a></td>
                                <td>{{$et->schedule_by}}</td>
                                <td><a target="_blank" href="/edit/{{$et->exam_id}}" class="btn btn-success btn-xs mr-2">Edit</a></td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Find Offer IDs for Exam Timetable</h4>
                    <div class="table-responsive">
                        <table class="table color-table muted-table" style="font-size: 12px;">
                            <thead>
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
                            <tbody id="content3">
                            @foreach($offerIds as $oi)
                                <tr>
                                    <td>{{$oi->offer_id}}</td>
                                    <td>{{$oi->program}}</td>
                                    <td>{{$oi->offer_type}}</td>
                                    <td>{{date('d-M-y', strtotime($oi->reg_start_date))}}</td>
                                    <td>{{date('d-M-y', strtotime($oi->reg_end_date))}}</td>
                                    <td>{{date('d-M-y', strtotime($oi->evaluation_date))}}</td>
                                    <td>{{date('d-M-y', strtotime($oi->activity_end_date))}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @endif


        </div>

    </div>


@endsection


@section('script')

    <script>

        /*$("#submitBtn").on('click', function () {
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                {{--url: "{{ route('save-exam-timetable') }}",--}}
                type: "POST",
                data: {_token:_token,
                    offer_type:offer_type,
                    project:project,
                    faculty:faculty},
                success: function (data) {
                    $("#content").html(data);
                }
            });
        });*/

    </script>
@endsection
