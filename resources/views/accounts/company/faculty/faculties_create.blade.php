@extends('layout.finance_main')
@section('title','Add New Faculty/Functional Area')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Add New Faculty/Functional Area</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('list-faculty')}}">Faculty/Functional Area List</a></li>
                    <li class="breadcrumb-item active">Add New Faculty/Functional Area</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Add New Faculty/Functional Area</h4>

                    <form class="form pt-3" method="POST" action="{{route('create-faculty-post')}}">
                        @CSRF
                        {{--<div class="form-group">
                            <label>New Faculty ID</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_id" value="{{$id}}" readonly required class="form-control" placeholder="New Blood Group ID" >
                            </div>
                        </div>--}}

                        <div class="form-group">
                            <label>Company Code</label>
                            <select class="custom-select form-control select2" id="comp_code" required name="company_code">
                                <option value="">--- Choose ---</option>
                                @foreach($company_code as $key => $val)
                                    <option value="{{$val->company_code}}">{{$val->company_name}}--{{$val->company_code}}</option>
                                @endforeach

                            </select>
                        </div>


                        <div class="form-group">
                            <label>Company Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="company_name" id="c_name" readonly required class="form-control" placeholder="Company Name">
                                <span class="validity"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Faculty Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_code" id="check-faculty-code"  required class="form-control" placeholder="Faculty Code">

                            </div>
                            <div class="text-danger" id="faculty_code_error" ></div>
                        </div>

                        <div class="form-group">
                            <label>Faculty/Functional Area Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="faculty_name" id="check-faculty-name" required class="form-control" placeholder="Faculty Name">

                            </div>
                        </div>


                            <div class="form-group">
                                <label>Old Faculty Code/Name</label>
                                <select class="custom-select form-control select2" id="comp_code" name="old_faculty_id1">
                                    <option value="">--- Choose ---</option>
                                    @foreach($old_faculty as $key => $val)
                                        <option value="{{$val->faculty_id}}">{{$val->faculty}}--{{$val->faculty_id}}</option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="form-group">
                                <label>Old Faculty Code/Name 2</label>
                                <select class="custom-select form-control select2" id="comp_code" name="old_faculty_id2">
                                    <option value="">--- Choose ---</option>
                                    @foreach($old_faculty as $key => $val)
                                        <option value="{{$val->faculty_id}}">{{$val->faculty}}--{{$val->faculty_id}}</option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="form-group">
                                <label>Old Faculty Code/Name 3</label>
                                <select class="custom-select form-control select2" id="comp_code" name="old_faculty_id3">
                                    <option value="">--- Choose ---</option>
                                    @foreach($old_faculty as $key => $val)
                                        <option value="{{$val->faculty_id}}">{{$val->faculty}}--{{$val->faculty_id}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Old Faculty Code/Name 4</label>
                                <select class="custom-select form-control select2" id="comp_code" name="old_faculty_id4">
                                    <option value="">--- Choose ---</option>
                                    @foreach($old_faculty as $key => $val)
                                        <option value="{{$val->faculty_id}}">{{$val->faculty}}--{{$val->faculty_id}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Old Faculty Code/Name 5</label>
                                <select class="custom-select form-control select2" id="comp_code" name="old_faculty_id5">
                                    <option value="">--- Choose ---</option>
                                    @foreach($old_faculty as $key => $val)
                                        <option value="{{$val->faculty_id}}">{{$val->faculty}}--{{$val->faculty_id}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Old Faculty Code/Name 6</label>
                                <select class="custom-select form-control select2" id="comp_code" name="old_faculty_id6">
                                    <option value="">--- Choose ---</option>
                                    @foreach($old_faculty as $key => $val)
                                        <option value="{{$val->faculty_id}}">{{$val->faculty}}--{{$val->faculty_id}}</option>
                                    @endforeach
                                </select>
                            </div>

                        <div class="text-danger" id="faculty_name_error" ></div>

                        <button type="submit" id="submitBtn" class="btn btn-success mr-2">Create</button>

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


                }
            });

        });




        //Check Faculty Code
        $("#check-faculty-code").on("keyup",function (){


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var faculty = $('#check-faculty-code').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/faculty/check/code')}}",
                method: "POST",
                data: {'facultyId': faculty,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#faculty_code_error').html('Duplicate data');
                        $('#check-faculty-name').prop('readonly', true);
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#faculty_code_error').html('');
                        $('#submitBtn').attr('disabled',false);
                        $('#check-faculty-name').prop('readonly', false);

                    }

                }
            });
        })



        //Check Faculty Name
        $("#check-faculty-name").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var facultyName = $('#check-faculty-name').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/faculty/check/name')}}",
                method: "POST",
                data: {'facultyName': facultyName,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#faculty_name_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#faculty_name_error').html('');
                        $('#submitBtn').attr('disabled',false);


                    }

                }
            });
        })

    </script>
@endsection
