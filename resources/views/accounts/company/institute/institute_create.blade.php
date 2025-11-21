@extends('layout.finance_main')
@section('title','Add Institute')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Add Institute</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('institutes')}}">Institute List</a></li>
                    <li class="breadcrumb-item active">Add Institute</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Add Institute</h4>

                    <form class="form pt-3" method="POST" action="{{route('create-institute-post')}}">
                        @CSRF

                        <div class="form-group">
                            <label>Company Code</label>
                            <select class="custom-select form-control " id="comp_code" required name="company_code">
                                <option value="">--- Choose ---</option>
                                @foreach($company_code as $key => $val)
                                    <option value="{{$val->company_code}}">{{$val->company_code}}</option>
                                @endforeach

                            </select>
                        </div>


                        <div class="form-group">
                            <label>Company Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="company_name" id="c_name"  required class="form-control" placeholder="Company Name" readonly>

                            </div>
                        </div>


                        <div class="form-group">
                            <label>Operating Unit Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <select class="custom-select form-control "name="project_code" id="project_code" required>
                                </select>

                            </div>
                        </div>

                        <div class="form-group">
                            <label>Operating Unit Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="project_name" id="project_name" required class="form-control" placeholder="Project Name" readonly>

                            </div>
                        </div>


                        <div class="form-group">
                            <label>Faculty Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <select class="custom-select form-control " name="faculty_code" id="faculty_code" required>
                                </select>

                            </div>
                        </div>

                        <div class="form-group">
                            <label>Faculty Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_name" id="faculty_name" required class="form-control" placeholder="Faculty Name" readonly>

                            </div>
                        </div>


                        <div class="form-group">
                            <label>Institute Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="institute_code" id="institute_code"  required class="form-control" placeholder="Institute Code">
                                <div class="text-danger" id="institute_code_error" >
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Institute Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="institute_name" id="institute_name" required class="form-control" placeholder="Institute Name">
                                <div class="text-danger" id="institute_name_error" >
                                </div>
                            </div>
                        </div>

                        <button type="submit" id="submitBtn" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('script')

    <script>

        //var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $('#comp_code').change(function () {

            $('#institute_code').val('');
            $('#institute_name').val('');
            $('#institute_name').prop('readonly', false);
            $('#institute_code_error').html('');
            $('#institute_name_error').html('');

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
                url: "{{url('/acc/company/institute/name')}}",
                method: "POST",
                data: {'companyAccId': companyAccId},
                success: function (data) {

                    $("#c_name").val(data.response.data.company_name);
                    $("#project_code").html(data.response.ou);
                    $("#faculty_code").html(data.response.faculty);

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
                    $("#project_name").val(data.response.data.project_name);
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


        //Check Institute Code
        $("#institute_code").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var institute_code = $('#institute_code').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/institute/check-code')}}",
                method: "POST",
                data: {'institute_code': institute_code,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#institute_code_error').html('Duplicate data');
                        $('#institute_name').prop('readonly', true);
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#institute_code_error').html('');
                        $('#submitBtn').attr('disabled',false);
                        $('#institute_name').prop('readonly', false);

                    }

                }
            });
        })


        //Check Institute Name
        $("#institute_name").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var institute_name = $('#institute_name').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/institute/check-name')}}",
                method: "POST",
                data: {'institute_name': institute_name,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#institute_name_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#institute_name_error').html('');
                        $('#submitBtn').attr('disabled',false);

                    }

                }
            });
        })
    </script>
@endsection
