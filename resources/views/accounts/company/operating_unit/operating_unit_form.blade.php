@extends('layout.finance_main')
@section('title','Add New Operating Unit')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Add New Operating Unit</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('operating-unit')}}">Operating Unit List</a></li>
                    <li class="breadcrumb-item active">Add New Operating Unit</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Add New Operating Unit</h4>

                    <form class="form pt-3" method="POST" action="{{route('operating-unit-save')}}">
                        @CSRF

                        <div class="form-group">
                            <label>Company Code</label>
                            <select class="custom-select form-control select2" id="comp_code"  required name="company_code">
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
                            <label>Unit Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>

{{--                                <input type="text" name="project_code" id="project_code"  minlength="1" maxlength="50" required class="form-control" placeholder="Unit Code">--}}

                                <input type="text" name="project_code"  id="check-project-code" minlength="1" maxlength="50" required class="form-control" placeholder="Unit Code">

                                <span class="validity"></span>
                                <div class="text-danger" id="project_code_error" >
                                </div>
                            </div>
                            <div class="text-danger" id="project_code_error" >
                        </div>


                        <div class="form-group">
                            <label>Unit Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>

{{--                                <input type="text" name="project_name" id="project_name"  minlength="1" maxlength="50" required class="form-control" placeholder="Unit Name">--}}

                                <input type="text" name="project_name"  id="check-project-name" minlength="1" maxlength="50" required class="form-control" placeholder="Unit Name">

                                <span class="validity"></span>
                                <div class="text-danger" id="project_name_error" >
                                </div>
                            </div>
                            <div class="text-danger" id="project_name_error" >
                        </div>

                        <div class="form-group">
                            <label>Old Unit Code</label>
                            <select class="custom-select form-control select2"   required name="old_project_id">
                                <option value="">--- Choose ---</option>
                                @foreach($old_project as $key => $val)
                                    <option value="{{$val->project_id}}">{{$val->project}}--{{$val->project_id}}</option>
                                @endforeach

                            </select>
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

            $('#project_code').val('');
            $('#project_name').val('');
            $('#project_name').prop('readonly', false);
            $('#project_code_error').html('');
            $('#project_name_error').html('');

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



        //Check PROJECT Code
        $("#check-project-code").on("keyup",function (){

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var projectCode = $('#check-project-code').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/operating/unit/check/code')}}",
                method: "POST",
                data: {'projectCode': projectCode,

                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#project_code_error').html('Duplicate data');

                        $('#check-project-name').prop('readonly', true);

                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#project_code_error').html('');
                        $('#submitBtn').attr('disabled',false);

                        $('#check-project-name').prop('readonly', false);


                    }

                }
            });
        })



        //Check Project Name
        $("#check-project-name").on("keyup",function (){

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var projectName = $('#check-project-name').val();
            var comp_code = $('#comp_code').val();

            $.ajax({
                url: "{{url('/operating/unit/check/name')}}",
                method: "POST",
                data: {'projectName': projectName,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#project_name_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#project_name_error').html('');
                        $('#submitBtn').attr('disabled',false);


                    }

                }
            });
        })

    </script>
@endsection

