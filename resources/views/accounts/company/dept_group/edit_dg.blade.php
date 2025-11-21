@extends('layout.finance_main')
@section('title','Edit Department Group')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Department Group</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('dept-group-list')}}">Department Group List</a></li>

                    <li class="breadcrumb-item active">Edit Department Group</li>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('dept-group-edit-post')}}">
                                    @CSRF
                                    <input value="{{$country_edit->id}}" type="hidden"  name="id">
                                    <div class="row">

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="comp_code" name="comp_code" value="{{$country_edit->company_code}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="c_name" name="comp_name" value="{{$country_edit->company_name}}">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Faculty Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="faculty_code" required id="faculty_code" value="{{$country_edit->faculty_code}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Faculty Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="faculty_name" required id="faculty_name" value="{{$country_edit->faculty_name}}">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Department Group Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="dg_code" required id="dg_code" placeholder="Department Group Code" value="{{$country_edit->dept_group_code}}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Department Group Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="dg_name" required id="dg_name" placeholder="Department Group Name" value="{{$country_edit->dept_group_name}}">
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button>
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
            //console.log($(this).val());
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
                    $("#faculty_code").val(data.html[0].faculty_code);
                    $("#faculty_name").val(data.html[0].faculty_name);


                }
            });

        });
    </script>
@endsection
