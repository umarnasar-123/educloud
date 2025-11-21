@extends('layout.main')
@section('title','Auto Exam Timetable Room Plan')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Auto Exam Timetable Room Plan</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Auto Exam Timetable Room Plan</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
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


<div class="col-lg-6">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Room Plan Sessions</h4>
            <div class="table-responsive">
                <table class="table color-table primary-table" >
                    <thead>
                    <tr>
                        <th>Exam ID</th>
                        <th>Session No</th>
                        <th>Exam Date</th>
                        <th>Day</th>
                        <th>Exam Time</th>
                    </tr>
                    </thead>
                    <tbody id="content">
                    @foreach( $getExamDate as $ged )
                        <tr>
                            <td>{{$ged->exam_id}}</td>
                            <td>
                                <a target="_blank" href="javascript:" data-exam-id="{{$ged->exam_id}}" data-session-no="{{$ged->session_no}}" class="btn btn-dark btn-xs mr-2 remainingOfferNo">
                                    {{$ged->session_no}}
                                </a>
                            </td>
                            <td>
                                @if($ged->exam_date != null)
                                    {{date('d-M-y', strtotime($ged->exam_date))}}
                                @endif
                            </td>
                            <td>
                                @if($ged->exam_date != null)
                                    {{date('l', strtotime($ged->exam_date))}}
                                @endif</td>
                            <td>{{$ged->exam_time}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<div class="col-lg-6">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Remaing Offer Nos</h4>

            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('update-specific-exam')}}">
                @CSRF
                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label class="control-label">Offer No</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control " id="" name="session_no" value="">
                                <input type="hidden" name="row_id" value="">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group" id="">
                            <label>Room No</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control " id="" name="offer_no" value="" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group" id="">
                            <label>No of Students</label>
                            <div class="input-group mb-3 ">
                                <input type="text" class="form-control " id="" name="course_id" value="">
                            </div>
                        </div>
                    </div>


                    <div class="col-md-3" >
                        <div class="form-group" id="">
                            <label></label>
                            <div class="input-group mb-3 ">
                                <button id="" type="submit" class="btn btn-success mt-2">Go</button>
                            </div>
                        </div>
                    </div>

                </div>


            </form>

            <div class="table-responsive">
                <table class="table color-table warning-table" >
                    <thead>
                    <tr>
                        <th>SessNo</th>
                        <th>OfferNo</th>
                        <th>Course Title</th>
                        <th>Reg Stds</th>
                        <th>Rem Stds</th>
                    </tr>
                    </thead>
                    <tbody id="content2">

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>



<div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Already Room Plan Offer Nos</h4>
                        <div class="table-responsive">
                            <table class="table color-table muted-table" >
                                <thead>
                                <tr>
                                    <th>SessNo</th>
                                    <th>OfferNo</th>
                                    <th>Course Title</th>
                                    <th>Total Stds</th>
                                    <th>Reset Room</th>
                                </tr>
                                </thead>
                                <tr>
                                    <td>Student Exam Room:</td>
                                    <td colspan="4" id="studentExamRoom"></td>
                                </tr>
                                <tbody id="content3">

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

        $(".remainingOfferNo").on('click', function (){
            var session_no = $(this).attr('data-session-no');
            var exam_id =  $(this).attr('data-exam-id');
            var _token = $('meta[name="csrf-token"]').attr('content');



            $("#content2").html('<tr><td colspan="5" align="center"><img src="{{asset('/public/loading_icon/loading_icon.gif')}}" width="50%"></td></tr>');



            $.ajax({
                url: "{{ route('remaining-offer-no') }}",
                type: "POST",
                data: {_token:_token,
                    session_no:session_no,
                    exam_id:exam_id},
                success: function (data) {
                    $("#content2").html(data.resultCurrent);
                    $("#content3").html(data.resultRoomPlan);
                    $("#studentExamRoom").html(data.studentExamRoom);
                }
            });
        })

    </script>
@endsection
