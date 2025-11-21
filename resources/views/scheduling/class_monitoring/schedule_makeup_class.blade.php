@extends('layout.main')
@section('title','Schedule Makeup Class')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Schedule Makeup Class</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Schedule Makeup Class</li>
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
                                        <p>This page is used to Enter Makeup class Schedule and Print Makeup class Attendance Sheet.</p>
                                        <p>You can not Schedule greather than 3 Hours in Single Day.</p>
                                    </code>
                                </div>
                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Offer No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" id="offer_no" class="form-control" name="offer_no" required @if(!empty($offer_no)) value="{{$offer_no}}" @endif>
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


            <div class="row">
                <div class="col-lg-9">
                    <div class="card">
                        <div class="card-body">
                            <h3>Already Schedule Makeup Classes</h3>
                            <div class="table-responsive">
                                <table class="table color-table warning-table">
                                    @if(!empty($data))
                                    @php
                                        $lastSemesterAndClassCode = null;


                                        foreach ($data as $offering) {
                                            $semesterAndClassCode = $offering->offer_type;

                                            // Check if the current value is different from the last value
                                            if ($semesterAndClassCode !== $lastSemesterAndClassCode) {
                                                echo '<thead>
                                    <tr>
                                        <th>Class Date</th>
                                        <th>Day</th>
                                        <th>Offer No</th>
                                        <th>Course Title</th>
                                        <th>Teacher</th>
                                        <th>Time</th>
                                        <th>Room</th>
                                        <th>Posted</th>
                                        <th>SessionID</th>
                                        <th>Sheet</th>
                                        <th>Remove</th>
                                    </tr>
                                    </thead>
                                                <tr>
                                                        <td colspan="11" style="font-weight:700">'.$semesterAndClassCode.'</td>
                                                    </tr>';

                                                foreach ($data as $row) {
                                                    if($row->offer_type == $semesterAndClassCode) {
                                                        echo '<tr>
                                                                    <td>'.$row->class_date.'</td>
                                                                    <td >'.$row->day.'</td>
                                                                    <td >'.$row->offer_no.'</td>
                                                                    <td >'.$row->course_title.'</td>
                                                                    <td>'.$row->teacher.'</td>
                                                                    <td >'.$row->time.'</td>
                                                                    <td>'.$row->room.'</td>
                                                                    <td>'.$row->posted.'</td>
                                                                    <td >'.$row->session_id.'</td>
                                                                    <td>'.$row->print_sheet.'</td>
                                                                    <td >'.$row->remove.'</td>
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

                <div class="col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <form class="form" method="post" enctype="multipart/form-data" action="{{route('add-makeup-class')}}">
                                @CSRF
                                <h3>Add Makeup Class</h3>

                                    <div class="form-group row">
                                        <label for="example-text-input" class="col-4 col-form-label">Date</label>
                                        <div class="col-8">
                                            <input class="form-control" type="date" name="class_date" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="example-text-input" class="col-4 col-form-label">Time</label>
                                        <div class="col-8">
                                            <input class="form-control" type="text" name="class_time" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="example-text-input" class="col-4 col-form-label">Room</label>
                                        <div class="col-8">
                                            <input class="form-control" type="text" name="class_room" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="example-text-input" class="col-4 col-form-label">Sess.IDs</label>
                                        <div class="col-8">
                                            <select id="section" name="class_session" class="form-control" required>
                                                <option value="1">Makeup 1</option>
                                                <option value="2">Makeup 2</option>
                                            </select>
                                        </div>
                                    </div>

                                <input type="hidden" name="class_offer_no"  @if(!empty($offer_no)) value="{{$offer_no}}" @endif>

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Add Makeup Class Now</button>
                            </form>
                        </div>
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
