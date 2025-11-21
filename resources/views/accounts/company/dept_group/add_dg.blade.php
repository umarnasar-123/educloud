@extends('layout.finance_main')
@section('title','Create Department Group')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Department Group</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{route('dept-group-list')}}">Department Group List</a></li>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('dept-group-post')}}">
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
                                                    <input type="text" class="form-control" readonly name="faculty_name" required id="faculty_name" placeholder="Faculty Name">
                                                </div>
                                            </div>
                                        </div>



                                        <div class="col-md-3" >
                                            <div class="form-group" id="">
                                                <label>Department Group Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        
                                                    @endphp
                                                    <input type="text" class="form-control"  name="dg_code" required id="dg_code" placeholder="Department Group Code Auto Creation" readonly>
                                                </div>
                                                <div class="text-danger" id="dg_code_error" >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label>Department Group Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"  name="dg_name" required id="dg_name" placeholder="Department Group Name">
                                                </div>
                                                <div class="text-danger" id="dg_name_error" >
                                                </div>
                                            </div>
                                        </div>


                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Create</button>
                                </form>
                            </div>
                            <table id="example23"
                            class="display nowrap table table-hover table-striped table-bordered"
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
                             <th>Created at</th>

                         </tr>
                         </thead>
                         <tbody>

                         @foreach ( $dg_list as $key => $row )
                             <tr>
                                 <td>{{++$key}}</td>
                                 <td>{{$row->company_code}}</td>
                                 <td>{{$row->company_name}}</td>
                                 <td>{{$row->faculty_code}}</td>
                                 <td>{{$row->faculty_name}}</td>
                                 <td>{{$row->dept_group_code}}</td>
                                 <td>{{$row->dept_group_name}}</td>
                                 <td>{{ date('Y-m-d',strtotime($row->created_at)) }}</td>
                                 {{--<td>@if($row->status == 'd') Default @endif</td>--}}
                                 {{-- <td><a href="{{route('dept-group-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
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

            $('#dg_code').val('');
            $('#dg_name').val('');
            $('#faculty_name').val('');
            $('#dg_name').prop('readonly', false);
            $('#dg_code_error').html('');
            $('#dg_name_error').html('');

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
                url: "{{url('/acc/faculty/name')}}",
                method: "POST",
                data: {'companyAccId': companyAccId},
                success: function (data) {

                    $("#c_name").val(data.response.data.company_name);
                    $("#faculty_code").html(data.response.faculty);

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


        //Check DG Code
        $("#dg_code").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var dg_code = $('#dg_code').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/dg/check-code')}}",
                method: "POST",
                data: {'dg_code': dg_code,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#dg_code_error').html('Duplicate data');
                        $('#dg_name').prop('readonly', true);
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#dg_code_error').html('');
                        $('#submitBtn').attr('disabled',false);
                        $('#dg_name').prop('readonly', false);

                    }

                }
            });
        })


        //Check DG Name
        $("#dg_name").on("keyup",function (){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var dg_name = $('#dg_name').val();
            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{url('/acc/dg/check-name')}}",
                method: "POST",
                data: {'dg_name': dg_name,
                    'comp_code':comp_code
                },
                success: function (data) {

                    if(data.response.code==200) {
                        $('#dg_name_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled',true);

                    } if(data.response.code==201){
                        $('#dg_name_error').html('');
                        $('#submitBtn').attr('disabled',false);

                    }

                }
            });
        })
    </script>
@endsection
