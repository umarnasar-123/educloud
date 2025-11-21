@extends('layout.main')
@section('title','Faculty Course Review Reports')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Faculty Course Review Reports</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Faculty Course Review Reports</li>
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
                                        <label class="control-label">Offer Type</label>
                                        <select id="offer_type" name="offer_type" class="form-control custom-select" required>
                                            <option value="">Choose an Offer Type</option>
                                            @foreach ( $offer_type as $row )
                                                <option value="{{ $row->type1 }}">{{ $row->type1 }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>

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
                    <div class="p-20">
{{--                        <h3>Students List</h3>--}}
                        <div class="table-responsive">
                            <table id="resultList" class="table color-table primary-table">

                            </table>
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
            var faculty = $("#faculty").val();
            var project = $("#project").val();
            var offer_type = $("#offer_type").val();
            var dept = $("#dept").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('faculty-course-review-program') }}",
                type: "POST",
                data: {_token:_token,
                    faculty:faculty,
                    project:project,
                    offer_type:offer_type,
                    dept:dept},
                success: function (data) {
                    $("#program").html(data);
                }
            });
        });


        $("#submitBtn").on('click', function () {
            var project = $("#project").val();
            var offer_type = $("#offer_type").val();
            var faculty = $("#faculty").val();
            var dept = $("#dept").val();
            var program = $("#program").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#resultList").html('<p style="text-align: center"><img src="{{asset('/public/loading_icon/Loading_2.gif')}}" width="50" ></p>');

            $.ajax({
                url: "{{ route('faculty-course-review-report-ajax') }}",
                type: "POST",
                data: {_token:_token,
                    project:project,
                    faculty:faculty,
                    dept:dept,
                    program:program,
                    offer_type:offer_type},
                success: function (data) {
                    $("#resultList").html(data.resultList);
                }
            });
        });

    </script>
@endsection
