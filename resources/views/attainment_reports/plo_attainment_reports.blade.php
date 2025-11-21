@extends('layout.main')
@section('title','PLO Attainment Reports')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b> PLO Attainment Reports</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active"> PLO Attainment Reports</li>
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
                                        <h4 class="card-title "> PLO Attainment Reports
                                        </h4>
                                        <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to download different types of PLO attainment reports at cohort level.</span>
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
                                        {{-- <button style="margin-top: 1.8rem;" id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>   --}}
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
        <div class="col-md-4">
            <div class="card border-dark">
                <div class="card-header bg-dark">
                    <h4 class="m-b-0 text-white">Semester Wise PLO Attainment</h4></div>
                <div class="card-body">
                    <h3 class="report-link  card-title" data-report="Course_Wise_PLO_Attainment.rep">1-<a href="#" id="run-course-plo-report">Course Wise PLO Attainment</a></h3>
                    <h3 class="report-link  card-title" data-report="Student_Wise_PLO_Attainment.rep">2- <a href="#" id="" >Student Wise PLO Attainment</a></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-header bg-info">
                    <h4 class="m-b-0 text-white">Batch Wise PLO Attainment</h4></div>
                <div class="card-body">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Batch</label>
                            <select class="custom-select form-control " required  name="batch" id="batch_id">
                                <option value="0">- Select -</option>

                            </select>
                        </div>
                    </div>
                    {{-- <h3 class="card-title">1- Batch Wise PLO PLO Attainment In Specific Semester</h3>
                    <h3 class="card-title">2- Batch Wise PLO Attainment Overall</h3> --}}
                    <h3 class="report-link  card-title" data-report="Batch_Wise_PLO_Attainment_In_Specific_Semester.rep">1- <a href="#" > Batch Wise PLO PLO Attainment In Specific Semester</a></h3>
                    <h3 class="report-link  card-title" data-report="Batch_Wise_PLO_Attainment.rep">2- <a href="#"  > Batch Wise PLO Attainment Overall</a></h3>

                  
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-header bg-primary">
                    <h4 class="m-b-0 text-white">Specific PLO Attainment</h4></div>
                <div class="card-body">
                    <div class="card-body">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="exampleInputEmail1">PLO</label>
                                <select class="custom-select form-control " required  name="plo" id="plo">
                                    <option value="0">- Select -</option>
                          

                                </select>
                            </div>
                        </div>
                        {{-- <h3 class="card-title">1- Students List Failed to Achieve Specific PLO</h3> --}}
                    <h3 class="report-link  card-title" data-report="Student_List_Fail_To_Acheive_PLO.rep" >1- <a href="#"  >Students List Failed to Achieve Specific PLO</a></h3>



                </div>
            </div>
        </div>

        </div>

    </div>
{{--    <div class="row">--}}
{{--        <div class="col-md-12">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <div class="table-responsive">--}}
{{--                        <table id="table-body" class="table color-table primary-table">--}}
{{--                            <thead>--}}
{{--                            <tr><th>Sno</th>--}}
{{--                                <th>Course Title</th>--}}
{{--                                <th>Teacher</th>--}}
{{--                                <th>CrHrs</th>--}}
{{--                                <th>Offer No</th>--}}
{{--                                <th>Result Status</th>--}}
{{--                                <th>Print simple</th>--}}
{{--                                <th>Print A4</th>--}}
{{--                                <th>Print legal size</th>--}}
{{--                                <th>Print CQI</th>--}}

{{--                            </tr>--}}
{{--                            </thead>--}}
{{--                            <tbody id="content">--}}

{{--                            </tbody>--}}

{{--                        </table>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}


@endsection


@section('script')

<script>
      document.getElementById('run-course-plo-report').addEventListener('click', function (e) {
        e.preventDefault();

        const offerType = document.getElementById('offer_type').value;
        const project = document.getElementById('project').value;
        const faculty = document.getElementById('faculty').value;
        const dept = document.getElementById('dept').value;
        const prog = document.getElementById('prog').value;

        if (!offerType || !project || !faculty || !prog) {
            alert('Please select all required fields.');
            return;
        }

        const deptValue = dept || 'null';

        const url = `/course/plo/attainment/reports/${offerType}/${project}/${faculty}/${deptValue}/${prog}`;

        window.open(url, '_blank'); 
    });
    
    $(document).ready(function () {
        $('.report-link').click(function () {
            var report = $(this).data('report');
            var classCode =$("#batch_id").val() || '';
            var plo = $("#plo").val() || '';

            // Get selected values
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var dept = $("#dept").val();
            var prog = $("#prog").val();

            // Laravel route URL
            var url = '/report-viewer?report=' + encodeURIComponent(report) +
                      '&class=' + encodeURIComponent(classCode) +
                      '&plo=' + encodeURIComponent(plo) +
                      '&v_offer_type=' + encodeURIComponent(offer_type) +
                      '&v_project_id=' + encodeURIComponent(project) +
                      '&v_faculty_id=' + encodeURIComponent(faculty) +
                      '&v_department_id=' + encodeURIComponent(dept) +
                      '&v_program_id=' + encodeURIComponent(prog);

            // Open in new tab
            window.open(url, '_blank');
        });
    });
</script>

<script>
    $('#prog').on('change', function () {
        var programId = $(this).val();

        if (programId !== '') {
            $.ajax({
                url: '/get-program-data', // Route to hit Laravel controller
                type: 'GET',
                data: { id: programId },
                success: function (response) {
                   var ploSelect = $('#plo');
                    ploSelect.empty(); // clear existing options
                    ploSelect.append('<option value="0">- Select -</option>');

                    $.each(response.pos, function (index, item) {
                        ploSelect.append('<option value="' + item.po_id + '">' + item.po_id + '</option>');
                    });
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });
        }
    });
</script>

<script>
    $('#prog').on('change', function() {
        
        var programId =  $("#prog").val();
        var project = $("#project").val();
        $('#batch_id').empty().append('<option value="0">Loading...</option>');

        console.log(programId,project,'sasddsad');
        if(programId) {
            $.ajax({
                url: '{{ route("get.batches.by.program") }}',
                type: 'GET',
                data: { 
                    program_id: programId,
                    project: project;

                 },
                success: function(data) {
                    $('#batch_id').empty().append('<option value="0">- Select -</option>');
                    $.each(data, function(index, batch) {
                        $('#batch_id').append('<option value="' + batch.class_code_id + '">' + batch.class_code + '</option>');
                    });
                },
                error: function() {
                    $('#batch_id').empty().append('<option value="0">- Error Loading -</option>');
                }
            });
        } else {
            $('#batch_id').empty().append('<option value="0">- Select -</option>');
        }
    });
</script>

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
                    $("#dept").html(data.departments);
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

       

        $('#prog').on('change', function () {
            var programId = $(this).val();
            var project = $("#project").val();
            
            
            $('#batch_id').html('<option>Loading...</option>');
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: '{{ route("get.batches.by.program") }}',
                type: 'GET',
                data: {_token:_token,
                     program_id: programId,
                     project : project
                     },
                success: function (data) {
                    $('#batch_id').html(data);
                },
                error: function () {
                    $('#batch_id').html('<option>Error loading batches</option>');
                }
            });
        });

        


        $("#submitBtn").on('click', function () {

            //alert('sfssf');
            var offer_type = $("#offer_type").val();
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var dept = $("#dept").val();
            var prog = $("#prog").val();
            var _token = $('meta[name="csrf-token"]').attr('content');
            $("#loadingIcon").show();

            var course_wise = '/course/plo/attainment/reports/' + offer_type + '/' + project + '/' + faculty + '/' + dept + '/' + prog;
            var student_wise = '/student/plo/attainment/reports/' + offer_type + '/' + project + '/' + faculty + '/' + dept + '/' + prog;

            $("#course_wise_link").attr('href', course_wise);
            $("#student_wise_link").attr('href', student_wise);
            $("#loadingIcon").hide();

            {{--$.ajax({--}}
            {{--    url: "{{ route('offered-courses-attainment-sheet-data') }}",--}}
            {{--    type: "POST",--}}
            {{--    data: {_token:_token,--}}
            {{--        offer_type:offer_type,--}}
            {{--        project:project,--}}
            {{--        faculty:faculty,--}}
            {{--        dept:dept,--}}
            {{--        prog:prog},--}}
            {{--    success: function (data) {--}}
            {{--        $("#content").html(data);--}}
            {{--        $("#loadingIcon").hide();--}}
            {{--    }--}}
            {{--});--}}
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
