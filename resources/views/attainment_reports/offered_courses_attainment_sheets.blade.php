@extends('layout.main')
@section('title','Offered Courses Attainment')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Offered Courses Attainment</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Offered Courses Attainment</li>
                    </ol>
                    {{-- <a href="{{ route('offer-new-program') }}" class="btn btn-success  d-lg-block m-l-15">
                        <i class="fa fa-plus-circle"></i> Offer New Program</a> --}}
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
    <div id="loadingIcon" style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{asset('/public/loading_icon/grey_style.gif')}}" width="10%" style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>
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
                                        <h4 class="card-title ">Offered Courses Attainment Sheets
                                        </h4>
                                        <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to view and print course CLO and PLO Attainment Sheets.</span>
                                    </td>
{{--                                    <td>  <form action="{{route('offer-new-program')}}"  class="form pt-3" method="get" enctype="multipart/form-data" >--}}
{{--                                            @CSRF--}}

{{--                                            <input type="hidden" name="faculty_id" value="{{$r_faculty}}">--}}
{{--                                            <input type="hidden" name="project_id" value="{{$r_project_id}}">--}}
{{--                                            <input type="hidden" name="offer_id" value="{{$r_offer_type}}">--}}
{{--                                            <input  type="submit" class="btn btn-success mr-2" value="Offer New Program">--}}
{{--                                        </form>--}}
{{--                                    </td>--}}
                                </tr>
                                </tbody>
                            </table>
                            <div class="p-20">

{{--                                //<form action="{{url('get/offered/courses')}}"  class="form pt-3" method="get" enctype="multipart/form-data" action="">--}}
                                    {{--                                @CSRF--}}
                                    <div class="row">

                                        <div class="col-md-2" >
                                            <div class="form-group" id="">
                                                <label>Offer Type</label>
                                                <select id="offer_type" name="offer_type" class="form-control custom-select" required>
                                                    <option value="">Offer type</option>
                                                    @foreach ( $offer_type as $ot )
                                                        <option value="{{ $ot->a }}" @if(isset($r_offer_type)) @if($r_offer_type==$ot->a) selected @endif @endif>{{ $ot->a }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label class="control-label">Project</label>
                                                <select id="project" name="project" class="form-control custom-select" required>
                                                    <option value="">Choose a Project</option>
                                                    @foreach ( $projects as $pro )
                                                        <option value="{{ $pro->project_id }}" @if(isset($r_project_id)) @if($r_project_id==$pro->project_id) selected @endif @endif>{{ $pro->project }}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Faculty</label>
                                                <div class="input-group mb-3">
                                                    <select id="faculty" name="faculty" class="form-control custom-select" required>
                                                        <option value="">Choose a Faculty</option>
                                                        @foreach ( $faculties as $fac )
                                                            <option value="{{ $fac->faculty_id }}" @if(isset($r_faculty)) @if($r_faculty==$fac->faculty_id) selected @endif @endif>{{ $fac->faculty }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Dept</label>
                                                <div class="input-group mb-3">
                                                    <select id="dept" name="dept" class="form-control custom-select" >
                                                        <option value="">Choose a Dept</option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Program</label>
                                                <div class="input-group mb-3">
                                                    <select id="prog" name="prog" class="form-control custom-select" >
                                                        <option value="">Choose a program</option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Attainment Per</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" readonly   class="form-control" value="{{$attainment_per[0]->attainment_per}}">

                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-1">
                                            <button style="margin-top: 1.8rem;" id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                                        </div>

                                    </div>
{{--                                </form>--}}
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table-body" class="table color-table primary-table">
                            <thead>
                            <tr><th>Sno</th>
                                <th>Course Title</th>
                                <th>Teacher</th>
                                <th>CrHrs</th>
                                <th>Offer No</th>
                                <th>Result Status</th>
                                <th>Print simple</th>
                                <th>Print A4</th>
                                <th>Print legal size</th>
                                <th>Print CQI</th>

                            </tr>
                            </thead>
                            <tbody id="content">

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


            var dept_id = $("#dept").val();

            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('offered-courses-program') }}",
                type: "POST",
                data: {_token:_token,
                    dept_id:dept_id},
                success: function (data) {
                    $("#prog").html(data);
                }
            });
        });


        $("#submitBtn").on('click', function () {
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var dept = $("#dept").val();
            var prog = $("#prog").val();
            var _token = $('meta[name="csrf-token"]').attr('content');
            $("#loadingIcon").show();
            $.ajax({
                url: "{{ route('offered-courses-attainment-sheet-data') }}",
                type: "POST",
                data: {_token:_token,
                    offer_type:offer_type,
                    project:project,
                    faculty:faculty,
                    dept:dept,
                    prog:prog},
                success: function (data) {
                    $("#content").html(data);
                    $("#loadingIcon").hide();
                }
            });
        });

    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tableBody = document.getElementById("table-body");
            const totalRowCountCell = document.getElementById("total-row-count");

            // Calculate and update the total row count
            function updateTotalRowCount() {
                const totalRows = tableBody.getElementsByTagName("tr").length - 2; // Excluding the last "Total Rows" row
                totalRowCountCell.textContent = "Total Rows: " + totalRows;
            }

            // Call the function initially to set the initial total row count
            updateTotalRowCount();
        });
    </script>
@endsection
