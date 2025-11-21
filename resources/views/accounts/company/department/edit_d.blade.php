@extends('layout.finance_main')
@section('title','Edit DEPARTMENT / COST Group')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit DEPARTMENT / COST Group</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('dept-group-list')}}">DEPARTMENT / COST Group List</a></li>

                    <li class="breadcrumb-item active">Edit DEPARTMENT / COST Group</li>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('dept-edit-post')}}">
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
                                                    <input type="text" class="form-control" readonly name="dg_code" required id="dg_code" value="{{$country_edit->dept_group_code}}" disabled>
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


                                        {{--<div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Operating Unit Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="ou_code" required id="ou_code" placeholder="Operating Unit Code">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Operating Unit Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="ou_name" required id="ou_name" placeholder="Operating Unit Name">
                                                </div>
                                            </div>
                                        </div>--}}


                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Department Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="dept_code" required id="dept_code" placeholder="Department Code"  value="{{$country_edit->department_code}}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Department Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="dept_name" required id="dept_name" placeholder="Department Name" value="{{$country_edit->department_name}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                @php
                                                // where enable_flag='Y'
                                                    $old_departments=DB::select("select * from departments");
                                                @endphp
                                                <select class="custom-select form-control select2" id="old_departments_id1" name="old_departments_id1">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}" @if($country_edit->old_departments_id1 == $val->department_id) selected @endif>{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                <select class="custom-select form-control select2" id="old_departments_id2" name="old_departments_id2">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}" @if($country_edit->old_departments_id2 == $val->department_id) selected @endif>{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                <select class="custom-select form-control select2" id="old_departments_id3" name="old_departments_id3">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}" @if($country_edit->old_departments_id3 == $val->department_id) selected @endif>{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                <select class="custom-select form-control select2" id="old_departments_id4" name="old_departments_id4">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}" @if($country_edit->old_departments_id4 == $val->department_id) selected @endif>{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                <select class="custom-select form-control select2" id="old_departments_id5" name="old_departments_id5">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}" @if($country_edit->old_departments_id5 == $val->department_id) selected @endif>{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>


                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                <select class="custom-select form-control select2" id="old_departments_id6" name="old_departments_id6">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}" @if($country_edit->old_departments_id6 == $val->department_id) selected @endif>{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                <select class="custom-select form-control select2" id="old_departments_id7" name="old_departments_id7">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}" @if($country_edit->old_departments_id7 == $val->department_id) selected @endif>{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                <select class="custom-select form-control select2" id="old_departments_id8" name="old_departments_id8">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}" @if($country_edit->old_departments_id8 == $val->department_id) selected @endif>{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                <select class="custom-select form-control select2" id="old_departments_id9" name="old_departments_id9">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}" @if($country_edit->old_departments_id9 == $val->department_id) selected @endif>{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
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


                }
            });

        });
    </script>
@endsection
