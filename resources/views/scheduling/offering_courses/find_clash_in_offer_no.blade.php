@extends('layout.main')
@section('title','Find Clash In Offer No(s)')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Find Clash In Offer No(s)</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Find Clash In Offer No(s)</li>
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
{{--                    <h4 class="card-title">Leave Apply Form</h4>--}}
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form" method="post" enctype="multipart/form-data" action="">
                                @CSRF
                                <div class="row">
                                    <code>
                                        <p>This page is used to find the free slot for teacher to take recovery class.</p>
                                        <p>This page also used to find the clashes if you want to change the timetable of specific course (Offer No).</p>
                                    </code>
                                </div>
                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Offer No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" id="offer_no" class="form-control" name="offer_no" required placeholder="Find Course" @if(!empty($offer_no)) value="{{$offer_no}}" @endif>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Course Title</label>
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 600">@if(!empty($course_title)) {{$course_title}} @endif</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Teacher</label>
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 600">@if(!empty($teacher)) {{$teacher}} @endif</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Reg Stds</label>
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 600">@if(!empty($reg_std)) {{$reg_std}} @endif</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Search</button>
                            </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>


            <div class="card">
                <div class="card-body">
                    <h3>Clash Found with Respect to Offer No Entered</h3>
                    <div class="table-responsive">
                        <table class="table color-table warning-table">

                            @if(!empty($record))

                            @php
                                $lastSemesterAndClassCode = null;

                                foreach ($record as $offering) {
                                    $semesterAndClassCode = $offering->day;

                                    // Check if the current value is different from the last value
                                    if ($semesterAndClassCode !== $lastSemesterAndClassCode) {
                                        echo '<thead>
                            <tr>
                                <th>Time</th>
                                <th>Course Title</th>
                                <th>Offer No</th>
                                <th>Teacher</th>
                                <th>Room</th>
                                <th>Clash Stds</th>
                            </tr>
                            </thead>
                                        <tr>
                                                <td colspan="6" style="font-weight:700">'.$semesterAndClassCode.'</td>
                                            </tr>';

                                        foreach ($record as $row) {
                                            if($row->day == $semesterAndClassCode) {
                                                echo '<tr>
                                                            <td>'.$row->time.'</td>
                                                            <td >'.$row->course_title.'</td>
                                                            <td >'.$row->offer_no.'</td>
                                                            <td >'.$row->teacher.'</td>
                                                            <td>'.$row->room.'</td>
                                                            <td >'.$row->clash_stds.'</td>
                                                        </tr>';
                                            }
                                        }

                                    }

                                    // Update the last displayed value
                                    $lastSemesterAndClassCode = $semesterAndClassCode;
                                }
                            @endphp
                            @endif
                        </table>
                    </div>
                </div>
            </div>


        </div>

    </div>


@endsection


@section('script')

    <script>
        $("#submitBtn").on('click', function () {
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var find_course = $("#find_course").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('search-offered-courses') }}",
                type: "POST",
                data: {_token:_token,
                    offer_type:offer_type,
                    project:project,
                    faculty:faculty,
                    find_course:find_course},
                success: function (data) {
                    $("#content").append(data);
                }
            });
        });


    </script>
@endsection
