@extends('layout.finance_main')
@section('title','Edit Program')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Program</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('program-list')}}">Program List</a></li>

                    <li class="breadcrumb-item active">Edit Program</li>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('program-edit-post')}}">
                                    @CSRF
                                    <input value="{{$country_edit->id}}" type="hidden"  name="id">
                                    <div class="row">
                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Company Code</label>
                                                <input type="text" class="form-control" readonly id="comp_code" name="comp_code" value="{{$country_edit->company_code}}">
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
                                                <label>Operating Unit Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="ou_code" required id="ou_code" value="{{$country_edit->project_code}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Operating Unit Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="ou_name" required id="ou_name" value="{{$country_edit->project_name}}">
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
                                                <label>Institute Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="i_code" required id="i_code" value="{{$country_edit->institute_code}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Institute Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="i_name" required id="i_name" value="{{$country_edit->institute_name}}">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Department Group Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="dg_code" required id="dg_code" value="{{$country_edit->dept_group_code}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Department Group Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="dg_name" required id="dg_name" value="{{$country_edit->dept_group_name}}">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Department Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly  name="dept_code" required id="dept_code" value="{{$country_edit->department_code}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Department Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly name="dept_name" required id="dept_name" value="{{$country_edit->department_name}}">
                                                </div>
                                            </div>
                                        </div>






                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Program Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="program_code" required id="program_code" placeholder="Program Code" value="{{$country_edit->program_code}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Program Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="program_name" required id="program_name" placeholder="Program Name" value="{{$country_edit->program_name}}">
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


                }
            });

        });
    </script>
@endsection
