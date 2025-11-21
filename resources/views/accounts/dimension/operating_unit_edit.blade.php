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

                    <form class="form pt-3" method="POST" action="{{route('operating-units-update')}}">
                        @CSRF
<input type="hidden" name="id" value="{{request('id')}}">
                        <div class="form-group">
                            <label>Company Code</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" name="company_code"  minlength="1" maxlength="10" required class="form-control" placeholder="Company Code" value="{{$project->company_code}}">
                                <span class="validity"></span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label>Company Name</label>
                            <div class="input-group mb-3">
                                <input type="text" name="company_name" id="c_name"  required class="form-control" placeholder="Company Name" value="{{$project->company_name}}">
                                <span class="validity"></span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label>New Unit Name</label>
                            <div class="input-group mb-3">
                                <input type="text" name="unit_name"  minlength="1" maxlength="50" required class="form-control" placeholder="New Unit Name" value="{{$project->project}}">
                                <span class="validity"></span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label>New Unit Short Name</label>
                            <div class="input-group mb-3">
                                <input type="text" name="project_short_name"  required class="form-control" placeholder="New Unit Short Name" value="{{$project->project_short_name}}">
                                <span class="validity"></span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label>Phone</label>
                            <div class="input-group mb-3">
                                <input type="number" name="phone_no"  required class="form-control" placeholder="Phone" value="{{$project->phone_no}}">
                                <span class="validity"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Fax</label>
                            <div class="input-group mb-3">
                                <input type="number" name="fax"  required class="form-control" placeholder="Fax" value="{{$project->fax_no}}">
                                <span class="validity"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Website</label>
                            <div class="input-group mb-3">
                                <input type="text" name="web"  required class="form-control" placeholder="Website" value="{{$project->web}}">
                                <span class="validity"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <div class="input-group mb-3">
                                <input type="email" name="email" required class="form-control" placeholder="Email" value="{{$project->email}}">
                                <span class="validity"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <div class="input-group mb-3">
                                <input type="text" name="address" required class="form-control" placeholder="Address" value="{{$project->address}}">
                                <span class="validity"></span>
                            </div>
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

