@extends('layout.finance_main')
@section('title','Create Program')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Program</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{route('program-list')}}">Program List</a></li>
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
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active"  role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('program-post')}}">
                                    @CSRF
                                    <div class="row">
                                        <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Code</label>
                                            <select class="custom-select form-control " id="comp_code" required id="" name="comp_code">
                                                <option value="">--- Choose ---</option>
                                                @foreach($company_code as $key => $val)
                                                    <option value="{{$val->company_code}}">{{$val->company_code}}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="c_name" name="comp_name" placeholder="Company Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Operating Unit Code</label>
                                                <div class="input-group mb-3">
                                                    <select class="custom-select form-control "name="ou_code" id="project_code" required>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Operating Unit Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="ou_name" required id="ou_name" placeholder="Operating Unit Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Faculty Code</label>
                                                <div class="input-group mb-3">
                                                    <select class="custom-select form-control " name="faculty_code" id="faculty_code" required>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Faculty Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="faculty_name" required id="faculty_name" placeholder="Faculty Name">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Institute Code</label>
                                                <div class="input-group mb-3">
                                                    <select class="custom-select form-control "name="i_code" id="i_code" required>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Institute Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="i_name" required id="i_name" placeholder="Institute Name">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Department Group Code</label>
                                                <div class="input-group mb-3">
                                                    <select class="custom-select form-control "name="dg_code" id="dg_code" required>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Department Group Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="dg_name" required id="dg_name" placeholder="Department Group Name">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Department Code</label>
                                                <div class="input-group mb-3">
                                                    <select class="custom-select form-control "name="dept_code" id="dept_code" required>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Department Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="dept_name" required id="dept_name" placeholder="Department Name">
                                                </div>
                                            </div>
                                        </div>






                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Program Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="program_code" required id="program_code" placeholder="Program Code">
                                                </div>
                                                <div class="text-danger" id="program_code_error" >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Program Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="program_name" required id="program_name" placeholder="Program Name">
                                                </div>
                                                <div class="text-danger" id="program_name_error" >
                                                </div>
                                            </div>
                                        </div>


                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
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

        //var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $('#comp_code').change(function () {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var companyAccId = $(this).val();
            if(companyAccId==''){
                $("#c_name").val('');
            }
            $.ajax({
                url: "{{url('/acc/company/name')}}",
                method: "POST",
                data: {'companyAccId': companyAccId},
                success: function (data) {

                    $("#c_name").val(data.html.company_name);
                    $("#project_code").html(data.oUnit);
                    $("#faculty_code").html(data.faculty);
                    $("#dg_code").html(data.dept_group);
                    $("#i_code").html(data.institute);
                    $("#dept_code").html(data.dept);
                }
            });

        });

        //OPERATING UNIT
        $('#project_code').change(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var projectCode = $(this).val();

            $.ajax({
                url: "{{url('/acc/institute/project/check-code')}}",
                method: "POST",
                data: {'projectCode': projectCode
                },
                success: function (data) {
                    $("#ou_name").val(data.response.data.project_name);
                }
            });

        });


        //FACULTY
        $('#faculty_code').change(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var facultyCode = $(this).val();

            $.ajax({
                url: "{{url('/acc/institute/faculty/check-code')}}",
                method: "POST",
                data: {'facultyCode': facultyCode
                },
                success: function (data) {
                    $("#faculty_name").val(data.response.data.faculty_name);
                }
            });

        });

        //Department Group
        $('#dg_code').change(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var dgCode = $(this).val();

            $.ajax({
                url: "{{url('/acc/dept-group/check-code')}}",
                method: "POST",
                data: {'dgCode': dgCode
                },
                success: function (data) {
                    $("#dg_name").val(data.response.data.dept_group_name);
                }
            });

        });


        //Institute
        $('#i_code').change(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var iCode = $(this).val();
            var comp_code = $("#comp_code").val();

            $.ajax({
                url: "{{url('/acc/institute/check-code')}}",
                method: "POST",
                data: {'institute_code': iCode, 'comp_code' : comp_code
                },
                success: function (data) {
                    $("#i_name").val(data.response.data.institute_name);
                }
            });

        });


        //Department
        $('#dept_code').change(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var deptCode = $(this).val();
            var comp_code = $("#comp_code").val();

            $.ajax({
                url: "{{url('/acc/dept/check-code')}}",
                method: "POST",
                data: {'dept_code': deptCode, 'comp_code' : comp_code
                },
                success: function (data) {
                    $("#dept_name").val(data.response.data.department_name);
                }
            });

        });


        //Check Program Code
        $("#program_code").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var program_code = $('#program_code').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/program/check-code')}}",
                method: "POST",
                data: {'program_code': program_code,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#program_code_error').html('Duplicate data');
                        $('#program_name').prop('readonly', true);
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#program_code_error').html('');
                        $('#submitBtn').attr('disabled',false);
                        $('#program_name').prop('readonly', false);

                    }

                }
            });
        });


        //Check Dept Name
        $("#program_name").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var program_name = $('#program_name').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/program/check-name')}}",
                method: "POST",
                data: {'program_name': program_name,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#program_name_error').html('Duplicate data');

                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#program_name_error').html('');
                        $('#submitBtn').attr('disabled',false);


                    }

                }
            });
        });
    </script>
@endsection
