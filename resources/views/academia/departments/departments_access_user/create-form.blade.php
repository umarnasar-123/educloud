@extends('layout.main')
@section('title','Assign Departments to users Form')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles d-none">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Assign Departments to users Create</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('departments.access_to_users-list')}}">Assign Departments to users</a>
                    </li>
                    <li class="breadcrumb-item active">Assign Departments to users Create</li>
                </ol>
            </div>
        </div>
    </div>
    <!-- // Basic multiple Column Form section start -->
    <section id="multiple-column-form">

        <div class="col-12">
            <div class="row">
                <div class="col-lg-12 ">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <table width="100%">
                                            <tbody>
                                            <tr>
                                                <td style="width:10%;" class="mr-1">
                                                    <img
                                                        style="border: 4px solid #CCC; border-radius: 44px !important;"
                                                        src="{{ @getimagesize (url('/public/profile_images/'.$employee->emp_id.'.jpg')) ? (url('/public/profile_images/'.$employee->emp_id.'.jpg')) : (asset('/public/profile_images/avatar.png'))}}"
                                                        height="85" width="85" alt="Employee picture is missing"
                                                        title="Pic" id="emp_picture">
                                                </td>
                                                <td>
                                                    <table>

                                                        <tbody>
                                                        <tr>
                                                            <td>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div align="left"
                                                                     style="color:#2370c2; font-size:25px;"><b
                                                                        id="emp_name">
                                                                        {{(  isset($employee->emp_id) ) ? $employee->emp_name .' S/O ': ''}}  {{( isset($employee->emp_id) ) ? $employee->father_name : ''}}</b>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr style="
                                                            font-weight: 400;
                                                            ">
                                                            <td style="color:maroon;padding:0px;">
                                                                <div align="left"><b
                                                                        id="emp_designation">{{( isset($employee->emp_id) ) ? $employee->designation->designation . ' ('.$employee->emp_status.')': ''}}
                                                                    </b>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr style="font-weight: 400;">
                                                            <td style="color:maroon;padding:0px;">
                                                                <div align="left"><b
                                                                        id="emp_department">{{ ( isset($employee->emp_id) ) ? '('.$employee->project->project.')-'.$employee->department->department_name: '' }}
                                                                    </b></div>
                                                            </td>
                                                        </tr>


                                                        </tbody>
                                                    </table>

                                                </td>
                                            </tr>


                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-3" style="display: grid;">
                                        <form method="GET"
                                              action="{{route('departments.access_to_users.create')}}"
                                              id="permission_form">
                                            @csrf
                                            <label class="form-check-label">Searh Employee</label>
                                            <input type="number" name="permission_emp_id" id="permission_emp_id"
                                                   class="form-control" onchange="jvascript:void(0);  "
                                                   value="{{request()->permission_emp_id}}">
                                            <button class="form-control btn btn-outline-success" id="search_employee">
                                                Search
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card" style="background-color: #dcdedf">

            <div class="card-body">

                <h4 class="heading-blue" style="margin-top:-10px; font-weight: bold ;color:#2370c2;">
                    <i class="ti-key" style="margin-top: 6px; font-size: 1em;"></i>
                    Departments Accessible to User
                </h4>
                <h6 style="text-align:justify;color:maroon;margin-top:-5px;">
                    Each employee belong to certain faculty and can access the information related to that Departments by default.
                    </br>This page is used to assign a user access rights on different Departments.
                    <br><br>
                </h6>
                <div class="col-12">
                    <div class="row">

                        <div class="col-lg-6 ">
                            <div class="card">
                                <div class="card-content">
                                    <div class="card-header">
                                        <span class="t-Region-headerIcon"><span class="t-Icon "
                                                                                aria-hidden="true"></span></span>
                                        <h4 style="font-weight: bolder">Department not yet assigned to user</h4>
                                    </div>
                                    <div class="card-body">

                                        <div class="col-sm-12">
                                            <table class="table table-bordered ">
                                                <thead class="thead-dark">
                                                <tr>
                                                    <th style="width:100% auto">Add Department</th>
                                                    <th style="width:100% auto">Department</th>
                                                </tr>
                                                </thead>
                                                <tbody id="ACLTable">
                                                @foreach ($departments as $key => $department)

                                                    @if(in_array($department->department_id,$employee_department))

                                                    @else
                                                        <tr>
                                                            <td style='text-align: center;'><a
                                                                    class='btn btn-outline-success pl-5 pr-5 btn-xs'
                                                                    href='javascript:void(0)' data-id='{{$department->department_id}}'
                                                                    onclick='assignPermissionsToUser(this)'><i class="ti-plus mt-5"></i>Add</a></td>
                                                            <td>{{$department->department_name}}</td>
                                                        </tr>
                                                    @endif
                                                @endforeach

                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-content">
                                    <div class="card-content">
                                        <div class="card-header">
                                        <span class="t-Region-headerIcon"><span class="t-Icon "
                                                                                aria-hidden="true"></span></span>
                                            <h4 style="font-weight: bolder">Department already assigned to user</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="col-lg-12">
                                                <form method="POST" action="{{route('assign.departments.to.user.store')}}">
                                                    @csrf
                                                    <input type="hidden" name="emp_id_permission" id="emp_id_permission"
                                                           value="{{request()->permission_emp_id}}">
                                                    <table class="table table-bordered " style="width: 100%;">
                                                        <thead class="thead-dark">
                                                        <tr>
                                                            <th><input type="checkbox" id="checkAllPermissions"
                                                                       onclick="checkAllPerm()"></th>
                                                            <th>Department</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody id="SetUserPermission">
                                                            <?php echo $permissions_html;?>
                                                        </tbody>
                                                    </table>
                                                    <button class="btn-xs btn btn-success pull-right" type="submit">
                                                        Apply Changes
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>


                </div>
            </div>
        </div>


    </section>
    <!-- // Basic Floating Label Form section end -->
@endsection


@section('script')
    <script>

        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $(document).on('change','#permission_emp_id',function (e) {
            e.preventDefault();
            var emp_id = $('#permission_emp_id').val();
            $('#emp_id').val(emp_id);
            $.ajax({
                type: 'POST',
                url: '/employee/getEmployee',
                data: {_token: CSRF_TOKEN, emp_id: emp_id},
                success: function (json) {
                    var $emp_data = JSON.parse(json);
                    $("#emp_id_permission").val(emp_id);
                    $("#emp_name").text($emp_data.data.emp_name + ' So ' + $emp_data.data.father_name);
                    $("#emp_designation").html($emp_data.data.department.department_name);
                    $("#emp_department").html($emp_data.data.designation.designation);
                    if ($emp_data.data.emp_id != "") {
                        $("#emp_picture").attr('src', 'http://ums.hamdard.edu.pk/public/profile_images/' + $emp_data.data.emp_id + '.jpg');
                    } else {
                        $("#emp_picture").attr('src', 'http://ums.hamdard.edu.pk/public/profile_images/avatar.png');
                    }
                }
            });
        })

   /*     document.getElementById("permission_emp_id").addEventListener("change", function(event){
            event.preventDefault()
            var emp_id = $('#permission_emp_id').val();
            $('#emp_id').val(emp_id);
            alert(emp_id);
        });*/

        $(document).on('click', '#search_employee', function () {
            var emp_id = $('#permission_emp_id').val();
            $('#emp_id').val(emp_id);

            alert(emp_id)
            //$('#permission_form').submit();
            /*$.ajax({
                type: 'POST',
                url: '/employee/getEmployee',
                data: {_token: CSRF_TOKEN, emp_id: emp_id},
                success: function (json) {
                    var $emp_data = JSON.parse(json);
                    $("#emp_id_permission").val(emp_id);
                    $("#emp_name").text($emp_data.data.emp_name + ' So ' + $emp_data.data.father_name);
                    $("#emp_designation").html($emp_data.data.department.department_name);
                    $("#emp_department").html($emp_data.data.designation.designation);
                    if ($emp_data.data.emp_id != "") {
                        $("#emp_picture").attr('src', 'http://ums.hamdard.edu.pk/public/profile_images/' + $emp_data.data.emp_id + '.jpg');
                    } else {
                        $("#emp_picture").attr('src', 'http://ums.hamdard.edu.pk/public/profile_images/avatar.png');
                    }
                }
            });*/
        });

        function assignPermissionsToUser($obj) {
            var permission_emp_id = $('#permission_emp_id').val();
            var module_data = $obj.dataset.id;
            $.ajax({
                type: 'POST',
                url: '/departments/access_to_users/assignPermissionsToUser',
                data: {
                    _token: CSRF_TOKEN,
                    permission_emp_id: permission_emp_id,
                    module_data: module_data
                },
                success: function (data) {
                    alert(data.MSG)
                    window.location = '/departments/access_to_users/create?permission_emp_id=' + data.emp_id;
                }
            });
        }


        function checkAllPerm() {
            var checkBox = document.getElementById("checkAllPermissions");
            if (checkBox.checked == true) {
                $('.all_check').attr('checked', true);
            } else {
                $('.all_check').attr('checked', false);
            }
        }

    </script>
@endsection
