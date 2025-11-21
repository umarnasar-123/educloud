@extends('layout.main')
@section('title','Edit Auto Exam Timetable')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Auto Exam Timetable</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Edit Auto Exam Timetable</li>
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

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('update-exam-time-table')}}">
                                @CSRF
                                <div class="row">

                                    <div class="col-md-2" >
                                        <div class="form-group">
                                            <label class="control-label">Exam ID</label>
                                            <div class="input-group mb-3">
                                                <strong style="font-weight: 700">{{$getExam->exam_id}}</strong>
                                                <input type="hidden" name="exam_id" value="{{$getExam->exam_id}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Exam Type/Name</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control " id="" name="exam_type" value="{{$getExam->exam_type}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4" >
                                        <div class="form-group" id="">
                                            <label>Offer Ids</label>
                                            <div class="input-group mb-3 ">
                                                <strong style="font-weight: 700">{{$getExam->offer_ids}}</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group">
                                            <label class="control-label">No of Sessions</label>
                                            <input type="text" class="form-control " id="" name="no_of_sessions" value="{{$getExam->no_of_sessions}}">
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Total Seats</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control " id="" name="total_seats" value="{{$getExam->total_seats}}">
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Include Lab Courses</label>
                                            <div class="input-group mb-3">
                                                <strong style="font-weight: 700">{{$getExam->include_lab_courses}}</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Status For Student</label>
                                            <div class="input-group mb-3">
                                                <select id="" name="status_for_student" class="form-control custom-select">
                                                    @if($getExam->status_for_student == 'hide')
                                                        <option value="hide" selected>Hide</option>
                                                        <option value="show">Show</option>
                                                    @else
                                                        <option value="hide">Hide</option>
                                                        <option value="show" selected>Show</option>
                                                    @endif
                                                </select>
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
