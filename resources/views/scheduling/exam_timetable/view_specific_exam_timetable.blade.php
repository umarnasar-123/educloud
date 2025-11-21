@extends('layout.main')
@section('title','Form on EXAMTIMETABLE')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Form on EXAMTIMETABLE</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Form on EXAMTIMETABLE</li>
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

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('update-specific-exam')}}">
                                @CSRF
                                <div class="row">

                                    <div class="col-md-2" >
                                        <div class="form-group">
                                            <label class="control-label">Session No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control " id="" name="session_no" value="{{$viewSpecificExam->session_no}}">
                                                <input type="hidden" name="row_id" value="{{$viewSpecificExam->id}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Offer No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control " id="" name="offer_no" value="{{$viewSpecificExam->offer_no}}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4" >
                                        <div class="form-group" id="">
                                            <label>Course Id</label>
                                            <div class="input-group mb-3 ">
                                                <input type="text" class="form-control " id="" name="course_id" value="{{$viewSpecificExam->course_id}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group">
                                            <label class="control-label">Course Title</label>
                                            <input type="text" class="form-control " id="" name="course_title" value="{{$viewSpecificExam->course_title}}">
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Exam Date</label>
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control " id="" name="exam_date" @if($viewSpecificExam->exam_date != null) value="{{date('Y-m-d', strtotime($viewSpecificExam->exam_date))}}" @endif>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Exam Time</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control " id="" name="exam_time" value="{{$viewSpecificExam->exam_time}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Program Id</label>
                                            <div class="input-group mb-3">
                                                <strong style="font-weight: 700">{{$viewSpecificExam->program_id}}</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Emp Id</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control " id="" name="emp_id" value="{{$viewSpecificExam->emp_id}}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Room No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control " id="" name="room_no" value="{{$viewSpecificExam->room_no}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Result</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control " id="" name="" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button id="" type="submit" class="btn btn-success mr-2">Update</button>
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
