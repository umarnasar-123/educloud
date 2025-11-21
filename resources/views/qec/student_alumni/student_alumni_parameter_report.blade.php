@extends('layout.main')
@section('title','Student Alumni Parameters Report')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Student Alumni Parameters Report</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Student Alumni Parameters Report</li>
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

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="">
                                @CSRF
                                <div class="row">

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">Project</label>
                                        <select id="project" name="project" class="form-control custom-select" required>
                                        <option value="">Choose a Project</option>
                                            @foreach ( $projects as $pro )
                                            <option value="{{ $pro->project_id }}">{{ $pro->project }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Faculty</label>
                                        <div class="input-group mb-3">
                                            <select id="faculty" name="faculty" class="form-control custom-select" required>
                                                <option value="">Choose a Faculty</option>
                                                @foreach ( $faculties as $fac )
                                                    <option value="{{ $fac->faculty_id }}">{{ $fac->faculty }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Dept</label>
                                        <div class="input-group mb-3">
                                            <select id="dept" name="dept" class="form-control custom-select">
                                                <option value="">Choose a Dept</option>

                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Program</label>
                                        <div class="input-group mb-3">
                                            <select id="program" name="program" class="form-control custom-select" required>
                                                <option value="">Choose a Program</option>

                                            </select>
                                        </div>
                                    </div>
                                </div>

                                </div>

                                <button id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                            </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>


            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#home" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Current Semester Courses</span></a> </li>
                        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Upcoming Semester Courses</span></a> </li>
                    </ul>
                    <div class="tab-content tabcontent-border">
                        <div class="tab-pane active" id="home" role="tabpanel">
                            <div class="p-20">
                                <h3>Students List</h3>
                                <div class="table-responsive">
                                    <table id="resultList" class="table color-table primary-table">

                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-20" id="profile" role="tabpanel">
                            <h3>Students Alumni Experience Detail</h3>
                            <div class="table-responsive">
                                <table id="resultAlumni" class="table color-table primary-table">

                                </table>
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
        $("#faculty").on('change', function () {
            var id = this.value;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('offering-courses-dept') }}",
                type: "POST",
                data: {_token:_token,
                    id:id},
                success: function (data) {
                    $("#dept").html(data);
                }
            });
        });


        $("#dept").on('change', function () {
            var id = $("#faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('upcoming-courses-program') }}",
                type: "POST",
                data: {_token:_token,
                    id:id},
                success: function (data) {
                    $("#program").html(data);
                }
            });
        });


        $("#submitBtn").on('click', function () {
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var dept = $("#dept").val();
            var program = $("#program").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('student-alumni-parameters-report-ajax') }}",
                type: "POST",
                data: {_token:_token,
                    project:project,
                    faculty:faculty,
                    dept:dept,
                    program:program},
                success: function (data) {
                    $("#resultList").html(data.resultList);
                    $("#resultAlumni").html(data.resultAlumni);
                }
            });
        });

    </script>
@endsection
