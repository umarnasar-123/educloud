@extends('layout.main')
@section('title','Auto Exam Timetable Sessions Dates')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Auto Exam Timetable Sessions Dates</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Auto Exam Timetable Sessions Dates</li>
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


<div class="col-lg-12">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Change Exam Dates</h4>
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
                            <td>{{$ged->session_no}}</td>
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


<div class="col-lg-12">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Students having More than one Paper in a Day</h4>
            <div class="table-responsive">
                <table class="table color-table warning-table" >
                    <thead>
                    <tr>
                        <th>Exam Date</th>
                        <th>Total Stds</th>
                        <th>Two Papers In Day</th>
                    </tr>
                    </thead>
                    <tbody id="content2">
                    @foreach( $moreThanOne as $mto )
                        <tr>
                            <td>
                                @if($mto->exam_date != null)
                                    {{date('d-M-y', strtotime($mto->exam_date))}}
                                @endif
                            </td>
                            <td>{{$mto->total_stds}}</td>
                            <td>{{$mto->two_papers_in_day}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<div class="col-lg-12">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Best Suit Date Combination for Two Sessions</h4>
            <div class="table-responsive">
                <table class="table color-table muted-table" >
                    <thead>
                    <tr>
                        <th>Offer ID</th>
                        <th>Program</th>
                        <th>Offer Type</th>
                    </tr>
                    </thead>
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
