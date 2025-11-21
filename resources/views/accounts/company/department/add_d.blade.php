@extends('layout.finance_main')
@section('title','Create DEPARTMENT / COST')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create DEPARTMENT / COST</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{route('dept-list')}}">DEPARTMENT / COST List</a></li>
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

            @if(session()->has('errors_show2'))
            <div class="alert alert-danger">
                {{ session()->get('errors_show2') }}
            </div>
        @endif

        @if(session()->has('errors_show'))
        <div class="alert alert-danger">
            {{ session()->get('errors_show') }}
        </div>
        @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active"  role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('dept-post')}}">
                                    @CSRF
                                    <div class="row">
                                        <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Code</label>
                                            <select class="custom-select form-control select2" id="comp_code" required id="" name="comp_code">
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
                                                <label>Faculty Code</label>
                                                <div class="input-group mb-3">
                                                    <select class="custom-select form-control select2" name="faculty_code" id="faculty_code" required>
                                                <option value="">Select Faculty</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Faculty Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" name="faculty_name" id="faculty_name" required class="form-control" placeholder="Faculty Name" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Department Group Code</label>
                                                <div class="input-group mb-3">
                                                    <select class="custom-select form-control select2" name="dg_code" id="dg_code" required>
                                                <option value="">Department Group Code</option>
                                                    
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
                                                    <input type="text" class="form-control"  name="dept_code" required id="dept_code" placeholder="Department Code Auto Creation" readonly>
                                                </div>
                                            </div>
                                            <div class="text-danger" id="dept_code_error" ></div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Department Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="dept_name" required id="dept_name" placeholder="Department Name">
                                                </div>
                                            </div>
                                            <div class="text-danger" id="dept_name_error" ></div>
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
                                                        <option value="{{$val->department_id}}">{{$val->department_name}}--{{$val->department_id}}</option>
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
                                                        <option value="{{$val->department_id}}">{{$val->department_name}}--{{$val->department_id}}</option>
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
                                                        <option value="{{$val->department_id}}">{{$val->department_name}}--{{$val->department_id}}</option>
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
                                                        <option value="{{$val->department_id}}">{{$val->department_name}}--{{$val->department_id}}</option>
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
                                                        <option value="{{$val->department_id}}">{{$val->department_name}}--{{$val->department_id}}</option>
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
                                                        <option value="{{$val->department_id}}">{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Old Department Code/Name</label>
                                                <select class="custom-select form-control select2" id="old_departments_id7" name="old_departments_id7">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach($old_departments as $key => $val)
                                                        <option value="{{$val->department_id}}">{{$val->department_name}}--{{$val->department_id}}</option>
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
                                                        <option value="{{$val->department_id}}">{{$val->department_name}}--{{$val->department_id}}</option>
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
                                                        <option value="{{$val->department_id}}">{{$val->department_name}}--{{$val->department_id}}</option>
                                                    @endforeach
                
                                                </select>
                                            </div>
                                        </div>


                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Create</button>
                                </form>
                            </div>
                            <table id="example23"
                            class="display nowrap table table-hover table-striped table-bordered table-responsive"
                            cellspacing="0" width="100%">
                         <thead>
                         <tr>
                             <th>SNO</th>
                             <th>Company Code</th>
                             <th>Company Name</th>
                             <th>Faculty Code</th>
                             <th>Faculty Name</th>
                             <th>Department Group Code</th>
                             <th>Department Group Name</th>
                            {{-- <th>Operating Unit Code</th>
                             <th>Operating Unit Name</th>--}}
                             <th>Department Code</th>
                             <th>Department Name</th>
                             <th>Created at</th>

                         </tr>
                         </thead>
                         <tbody>

                         @foreach ( $d_list as $key => $row )
                             <tr>
                                 <td>{{++$key}}</td>
                                 <td>{{$row->company_code}}</td>
                                 <td>{{$row->company_name}}</td>
                                 <td>{{$row->faculty_code}}</td>
                                 <td>{{$row->faculty_name}}</td>
                                 <td>{{$row->dept_group_code}}</td>
                                 <td>{{$row->dept_group_name}}</td>
                                 <td>{{$row->department_code}}</td>
                                 <td>{{$row->department_name}}</td>
                                 <td>{{ date('Y-m-d',strtotime($row->created_at)) }}</td>
                                 {{--<td>@if($row->status == 'd') Default @endif</td>--}}
                                 {{-- <td><a href="{{route('dept-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
                             </tr>
                         @endforeach

                         </tbody>
                     </table>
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

            $('#dept_code').val('');
            $('#dept_name').val('');
            $('#dg_name').val('');
            $('#faculty_name').val('');
            $('#dept_name').prop('readonly', false);
            $('#dept_code_error').html('');
            $('#dept_name_error').html('');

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
                url: "{{url('/acc/dg/name')}}",
                method: "POST",
                data: {'companyAccId': companyAccId},
                success: function (data) {

                    $("#c_name").val(data.response.data.company_name);
                    $("#faculty_code").html(data.response.faculty);
                    // $("#dg_code").html(data.response.dept_group);

                }
            });

        });


        //Department Group Code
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


        //FACULTY
        $('#faculty_code').change(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var facultyCode = $(this).val();
            // alert(facultyCode);
            $.ajax({
                url: "{{url('/acc/institute/faculty/check-code')}}",
                method: "POST",
                data: {'facultyCode': facultyCode
                },
                success: function (data) {
                    $("#faculty_name").val(data.response.data.faculty_name);
                    $("#dg_code").html(data.response.faculty_groupdeptcode_dropdown);
                }
            });

        });


        //Check Dept Code
        $("#dept_code").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var dept_code = $('#dept_code').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/dept/check-code')}}",
                method: "POST",
                data: {'dept_code': dept_code,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#dept_code_error').html('Duplicate data');
                        $('#dept_name').prop('readonly', true);
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#dept_code_error').html('');
                        $('#submitBtn').attr('disabled',false);
                        $('#dept_name').prop('readonly', false);

                    }

                }
            });
        })

        //Check Dept Name
        $("#dept_name").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var dept_name = $('#dept_name').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/dept/check-name')}}",
                method: "POST",
                data: {'dept_name': dept_name,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#dept_name_error').html('Duplicate data');

                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#dept_name_error').html('');
                        $('#submitBtn').attr('disabled',false);


                    }

                }
            });
        })
    </script>
@endsection
