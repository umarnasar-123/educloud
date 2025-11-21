@extends('layout.main')
@section('title','Teacher Load')

@section('main')

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Teacher Load</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Teacher Load</li>
                    </ol>
                </div>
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
        </div>
    </div>
<br>
    <div class="row">
    <div class="col-md-12">
        <div class="card">

            <div class="card-body p-b-0">
                {{--                    <h4 class="card-title">Leave Apply Form</h4>--}}
                <div class="tab-content">
                    <div class="tab-pane active" id="home7" role="tabpanel">
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tbody>
                            <tr style="border-bottom: 1px solid #CCC;">
                                <td>
                                    <h4 class="ca   rd-title heading-blue">Teacher Load

                                    </h4>
                                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to view all teacher load.</span>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="p-20">
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="">
                                @CSRF
                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Offer Type</label>
                                            <div class="input-group mb-3">
                                                <select id="offer_type" name="offer_type" class="form-control custom-select" required>
                                                    <option value="">Choose an Offer type</option>
                                                    @foreach ( $offer_type as $ot )
                                                        <option value="{{ $ot->a }}">{{ $ot->a }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Project</label>
                                            <select id="project" name="project" class="form-control custom-select" required>
                                                <option value="">Choose a Project</option>
                                                @foreach ( $projects as $pro )
                                                    <option value="{{ $pro->project_id }}">{{ $pro->project }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label class="control-label">Faculty</label>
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

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Dept</label>
                                            <div class="input-group mb-3">
                                                <select id="dept" name="dept" class="form-control custom-select">
                                                    <option value="">Choose a Dept</option>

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
                <h4 class="card-title">Teacher Schedule</h4>
                <div class="table-responsive">
                    <table id="content" class="table color-table primary-table">

                    </table>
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


        $("#submitBtn").on('click', function () {
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var dept = $("#dept").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('show-teacher-load') }}",
                type: "POST",
                data: {_token:_token,
                    offer_type:offer_type,
                    project:project,
                    faculty:faculty,
                    dept:dept},
                success: function (data) {
                    $("#content").html(data);
                }
            });
        });

    </script>
@endsection
