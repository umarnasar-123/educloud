@extends('layout.main')
@section('title','Timetable')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Timetable</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Timetable</li>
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
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table color-table primary-table" style="font-size: 12px;">
                            <thead>
                            <tr>
                                <th>Exam Id</th>
                                <th>Session No</th>
                                <th>Offer No</th>
                                <th>Course Id</th>
                                <th>Offer Batch</th>
                                <th>Course Title</th>
                                <th>Section</th>
                                <th>Exam Date</th>
                                <th>Entry User</th>
                                <th>Exam Time</th>
                                <th>Program Id</th>
                                <th>Emp Id</th>
                                <th>Room No</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody id="content">
                            @foreach ($specificExam as $se)
                           <tr>
                                <td>{{$se->exam_id}}</td>
                                <td>{{$se->session_no}}</td>
                                <td>{{$se->offer_no}}</td>
                                <td>{{$se->course_id}}</td>
                                <td>
                                    @if($se->offer_batch != null)
                                        {{$se->offer_batch}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{$se->course_title}}</td>
                                <td>
                                    @if($se->section != null)
                                        {{$se->section}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($se->exam_date != null)
                                        {{$se->exam_date}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($se->entry_user != null)
                                        {{$se->entry_user}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($se->exam_time != null)
                                        {{$se->exam_time}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($se->program_id != null)
                                        {{$se->program_id}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($se->emp_id != null)
                                        {{$se->emp_id}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($se->room_no != null)
                                        {{$se->room_no}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td><a target="_blank" href="/view/specific/exam/{{$se->id}}" class="btn btn-success btn-xs mr-2">Edit</a></td>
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
