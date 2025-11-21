@extends('layout.main')
@section('title','Assign Rights to users Form')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles d-none">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Assign Rights to users Create</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('assign-rights-to-user')}}">Assign Rights to users</a>
                    </li>
                    <li class="breadcrumb-item active">Assign Rights to users Create</li>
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
                                                        style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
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
                                                                    {{(  isset($employee->emp_id) ) ? $employee->emp_name .' S/O ': ''}}  {{( isset($employee->emp_id) ) ? $employee->father_name : ''}}</b></div>
                                                            </td>
                                                        </tr>
                                                        <tr style="
                                                            font-weight: 400;
                                                            ">
                                                            <td style="color:maroon;padding:0px;">
                                                                <div align="left"><b id="emp_designation">{{( isset($employee->emp_id) ) ? $employee->designation->designation . ' ('.$employee->emp_status.')': ''}}
                                                                    </b>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr style="font-weight: 400;">
                                                            <td style="color:maroon;padding:0px;">
                                                                <div align="left"><b id="emp_department">{{ ( isset($employee->emp_id) ) ? '('.$employee->project->project.')-'.$employee->department->department_name: '' }}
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
                                            <form method="GET" action="{{route('assign.rights.to.user.getUserPermissions')}}" id="permission_form">
                                                @csrf
                                            <label class="form-check-label">Searh Employee</label>
                                            <input type="number" name="permission_emp_id"  id="permission_emp_id"  class="form-control" onchange="jvascript:void(0);  " value="{{request()->permission_emp_id}}">
                                            <button  class="form-control btn btn-outline-success" id="search_employee">Search</button>
                                            </form>
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <h4 class="heading-blue" style="margin-top:-10px; font-weight: bold ;color:#2370c2;">
            <i class="fa fa-legal" style="margin-top: 6px; font-size: 1em;"></i>
            Assign Rights To User
        </h4>
        <h6 style="text-align:justify;color:maroon;margin-top:-5px;">
            This page is an administrative control page where administrator can grant different types of rights to
            selected user.<br><br>
        </h6>
        <div class="col-12">
            <div class="row">

                <div class="col-lg-6 ">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-header">
                                <span class="t-Region-headerIcon"><span class="t-Icon "  aria-hidden="true"></span></span>
                                <h5 class="t-Region-title" id="R118598654846558625_heading">Rights already assigned to user</h5>
                            </div>
                            <div class="card-body">
                                    <div class="col-sm-12 ib-ACL-modules">
                                        <div class="col-6">
                                            <input type="hidden" id="emp_id" name="emp_id" value="{{request()->permission_emp_id}}">
                                            <label for="name">Module</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2" name="module_id" id="module_id" required style="width: 100% auto;">
                                                    <option value="">Select Module</option>
                                                    @foreach($modules as $key => $module)
                                                        @if(request()->has('module_id'))
                                                            <option value="{{$module->page_no}}" {{ ( $module->page_no == request()->module_id ) ? "selected='true'" : ''}}>
                                                                {{$module->responsibility}}</option>

                                                        @else
                                                            <option value="{{$module->page_no}}">{{$module->responsibility}}</option>
                                                        @endif

                                                    @endforeach
                                                </select>
                                                @if ($errors->has('module_id'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('module_id') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>
                                        <div class="col-6">
                                            <label for="name">Sub Module</label>
                                            <fieldset
                                                class="form-label-group form-group position-relative has-icon-left">
                                                <select class="form-control form-select select2"
                                                        name="sub_module_id"
                                                        id="sub_module_id" required style="width: 100% auto;">
                                                    <option value="">Select Sub Module</option>

                                                </select>
                                                @if ($errors->has('sub_module_id'))
                                                    <div class="alert alert-danger">
                                                        <h4 class="alert-heading"> {{ $errors->first('sub_module_id') }}</h4>
                                                    </div>
                                                @endif
                                            </fieldset>

                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <table class="table table-bordered ">
                                            <thead class="thead-dark">
                                            <tr>
                                                <th style="width:100% auto">Add Right</th>
                                                <th style="width:100% auto">Responsibility</th>
                                            </tr>
                                            </thead>
                                            <tbody id="ACLTable">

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
                                    <h5 class="t-Region-title">Rights not yet assigned to user</h5>
                                </div>
                                <div class="card-body">
                                    <div class="col-lg-12">
                                        <form method="POST" action="{{route('assign.rights.to.user.store')}}">
                                            @csrf
                                            <input type="hidden" name="emp_id_permission" id="emp_id_permission" value="{{request()->permission_emp_id}}">
                                            <table class="table table-bordered " style="width: 100%;">
                                                <thead class="thead-dark">
                                                <tr>
                                                    <th><input type="checkbox" id="checkAllPermissions" onclick="checkAllPerm()"></th>
                                                    <th>Right</th>
                                                    <th>List</th>
                                                    <th>Insert</th>
                                                    <th>Update</th>
                                                    <th>Delete</th>
                                                </tr>
                                                </thead>
                                                <tbody id="SetUserPermission">
                                                 <?php echo $permissions_html;?>

                                                </tbody>
                                            </table>
                                            <button class="btn-xs btn btn-success pull-right" type="submit">Apply Changes</button>
                                        </form>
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

        const urlParams = new URLSearchParams(window.location.search);
        var module_id;
        var sub_module_id;
        for (const [key, value] of urlParams) {
            if(key == "module_id"){
                module_id=value
            }
            if(key == "sub_module_id"){
                sub_module_id=value
            }
        }
        getByModuleId(module_id,sub_module_id);
        getBySubModuleId(sub_module_id);

        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $(document).on('change', '#module_id', function () {
            var moduleId = $(this).val();
            $('#permission_main_module_id').val(moduleId);

            $.ajax({
                type: 'POST',
                url: '/acl/assign-rights-to-user/getModule',
                data: {_token: CSRF_TOKEN, moduleId: moduleId},
                success: function (data) {
                    $("#sub_module_id").html(data.html);
                }
            });
        });

        $(document).on('change', '#sub_module_id', function () {
            var sub_module_id = $(this).val();
            $('#permission_sub_module_id').val(sub_module_id);

            $.ajax({
                type: 'POST',
                url: '/acl/assign-rights-to-user/getSubModule',
                data: {_token: CSRF_TOKEN, sub_module_id: sub_module_id},
                success: function (data) {
                    $("#ACLTable").html(data.html);
                }
            });
        });

        $(document).on('click', '#search_employee', function () {
            var emp_id = $('#permission_emp_id').val();
            $('#emp_id').val(emp_id);
            $('#permission_form').submit();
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
                        $("#emp_picture").attr('src', 'http://ums.hamdard.edu.pk/public/assets/public/profile_images/avatar.png');
                    }
                }
            });*/
        });

        function getByModuleId(moduleId,sub_module_id){
            if(moduleId == undefined){
                return;
            }
            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'POST',
                url: '/acl/assign-rights-to-user/getModule',
                data: {_token: CSRF_TOKEN, moduleId: moduleId, sub_module_id: sub_module_id},
                success: function (data) {
                    $("#sub_module_id").html(data.html);
                }
            });
        }

        function getBySubModuleId(sub_module_id){
            if(sub_module_id == undefined){
                return;
            }
            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'POST',
                url: '/acl/assign-rights-to-user/getSubModule',
                data: {_token: CSRF_TOKEN, sub_module_id: sub_module_id},
                success: function (data) {
                    $("#ACLTable").html(data.html);
                }
            });
        }

        function assignPermissionsToUser($obj) {
            var permission_emp_id = $('#permission_emp_id').val();
            var module_data = $obj.dataset.id;
            var module_id = $("#module_id").val();
            var sub_module_id = $("#sub_module_id").val();
            $.ajax({
                type: 'POST',
                url: '/acl/assign-rights-to-user/assignPermissionsToUser',
                data: {_token: CSRF_TOKEN,permission_emp_id:permission_emp_id,module_id:module_id,sub_module_id:sub_module_id, module_data: module_data},
                success: function (data) {
                    alert(data.MSG)
                    window.location = '/acl/assign-rights-to-user/create?permission_emp_id=' + data.emp_id+'&module_id='+data.main_module_id+'&sub_module_id='+data.sub_module_id;
                }
            });
        }

        function check_row($row_id) {
            // Get the checkbox
            var checkBox = document.getElementById("module_array_"+$row_id);
            // Get the output text

            // If the checkbox is checked, display the output text
            if (checkBox.checked == true){
                $('#module_array_list_'+$row_id).attr('checked',true);
                $('#module_array_insert_'+$row_id).attr('checked',true);
                $('#module_array_update_'+$row_id).attr('checked',true);
                $('#module_array_delete_'+$row_id).attr('checked',true);
            } else {
                $('#module_array_list_'+$row_id).attr('checked',false);
                $('#module_array_insert_'+$row_id).attr('checked',false);
                $('#module_array_update_'+$row_id).attr('checked',false);
                $('#module_array_delete_'+$row_id).attr('checked',false);
            }
        }

        function checkAllPerm() {
            var checkBox = document.getElementById("checkAllPermissions");
            if (checkBox.checked == true){
                $('.all_check').attr('checked',true);
            } else {
                $('.all_check').attr('checked',false);
            }
        }

    </script>
@endsection
