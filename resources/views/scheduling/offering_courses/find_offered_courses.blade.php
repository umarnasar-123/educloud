@extends('layout.main')
@section('title','Find Offered Courses')

@section('main')
        <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Find Offered Courses</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Find Offered Courses</li>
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
                                            <h4 class="ca   rd-title heading-blue">Find Offered Courses

                                            </h4>
                                            <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to quickly search the offering statistics for a specific course.</span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="p-20">

                                    <form class="form pt-3" enctype="multipart/form-data">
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

                                            <div class="col-md-3" >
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

                                            <div class="col-md-3" >
                                                <div class="form-group" id="">
                                                    <label>Find Course</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" id="find_course" class="form-control" name="find_course" placeholder="Find Course">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <button id="submitBtn" type="button" class="btn btn-success mr-2">Search</button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>


                        <div class="table-responsive">
                            <table id="content" class="table color-table primary-table">

                            </table>
                        </div>
            </div>
        </div>



            <div class="modal bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Registered Student(s)</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        </div>
                        <div class="modal-body"></div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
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


        $(document).on('click', '.reg_stds', function() {
            var offer_no = $(this).attr('data-offer-no');
            var _token = $('meta[name="csrf-token"]').attr('content');

            $(".modal-body").html('<p style="text-align: center"><img src="{{asset('/public/loading_icon/Loading_2.gif')}}" width="50" ></p>');
            let $html = '';
            $.ajax({
                url: "{{ route('std-in-courses') }}",
                type: "POST",
                data: {_token:_token,
                    offer_no:offer_no},
                success: function (data) {
                    // console.log()

                    $(".modal-body").html('');



                    $html += '<table class="table">';
                    $html += '<thead class="thead-dark">';
                    $html += '<tr>';
                    $html += '<th scope="col">#</th>';
                    $html += '<th scope="col">Student ID</th>';
                    $html += '<th scope="col">Student Name</th>';
                    $html += '<th scope="col">Class Code</th>';
                    $html += '<th scope="col">Program</th>';
                    $html += '</tr>';
                    $html += '</thead>';
                    $html += ' <tbody>';

                    $.each(data.result_data , function(index, val) {
                        console.log(val)

                        $html += '<tr>';
                        $html += '<th scope="row">'+val.sno+'</th>';
                        $html += '<td>'+val.student_id+'</td>';
                        $html += '<td>'+val.student_name+'</td>';
                        $html += '<td>'+val.class_code+'</td>';
                        $html += '<td>'+val.program+'</td>';
                        $html += '</tr>';

                    });


                    $html += '</tbody>';
                    $html += ' </table>';


                    $(".modal-body").append($html);
                }
            });
        });

    </script>
@endsection
