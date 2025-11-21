@extends('layout.finance_main')
@section('title','Edit Operating Unit')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Operating Unit</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('operating-unit')}}">Operating Unit List</a></li>
                    <li class="breadcrumb-item active">Edit Operating Unit</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Edit Operating Unit</h4>

                    <form class="form pt-3" method="POST" action="{{route('operating-unit-update')}}">
                        @CSRF
                            <input type="hidden" name="id" value="{{request('id')}}">
                        <div class="form-group">
                            <label>Company Code</label>
                            <select class="custom-select form-control " id="comp_code" required name="company_code" readonly>
                                <option value="">--- Choose ---</option>
                                @foreach($company_code as $key => $val)
                                    <option value="{{$val->company_code}}" {{($project->company_code==$val->company_code) ? 'selected' : '' }}>{{$val->company_code}}</option>
                                @endforeach

                            </select>
                        </div>


                        <div class="form-group">
                            <label>Company Name</label>
                            <div class="input-group mb-3">
                                <input type="text" name="company_name" id="c_name" readonly required class="form-control" placeholder="Company Name" value="{{$project->company_name}}">
                                <span class="validity"></span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label>Unit Code</label>
                            <div class="input-group mb-3">
                                <input type="text" name="project_code"  minlength="1" maxlength="50" required class="form-control" placeholder="Unit Code" value="{{$project->project_code}}">
                                <span class="validity"></span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label>Unit Name</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="project_name"  minlength="1" maxlength="50" required class="form-control" placeholder="Unit Name" value="{{$project->project_name}}">
                                <span class="validity"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Old Unit Code</label>
                            <select class="custom-select form-control select2"   required name="old_project_id">
                                <option value="">--- Choose ---</option>
                                @foreach($old_project as $key => $val)
                                    <option value="{{$val->project_id}}" {{($project->old_project_id==$val->project_id) ? 'selected' : '' }}>{{$val->project}}--{{$val->project_id}}</option>
                                @endforeach

                            </select>
                        </div>
                        <button type="submit" class="btn btn-success mr-2">Submit</button>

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
                    $("#c_name").val(data.html[0].company_name);


                }
            });

        });


    </script>
@endsection

