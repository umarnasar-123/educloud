@extends('layout.main')
@section('title','HR All Leaves')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HR All Leaves</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">HR All Leaves</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR All Leaves</h4>
            <h6 class="card-subtitle">Data table example</h6>
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Leave ID</th>
                        <th>Emp ID</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Leave Type</th>
                        <th>No of Leaves</th>
                        <th>Apply Date</th>
                        <th>Emp Reason</th>
                        <th>Level 1</th>
                        <th>Level 1 Remarks</th>
                        <th>Level 2</th>
                        <th>Level 2 Remarks</th>
                        <th>Level 3</th>
                        <th>Level 3 Remarks</th>
                        <th>Level 4</th>
                        <th>Level 4 Remarks</th>
                        <th>Level 5</th>
                        <th>Level 5 Remarks</th>
                        <th>Approve/Reject</th>
                    </tr>
                    </thead>
                    <tbody id="leaveListing">
                    <?php
                        $hr_leve_controller= new \App\Http\Controllers\HrAllLeavesController();
                    ?>
                    @foreach($hr_all_leaves_level as $key => $val)
                        <?php
                        $level_1_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,1);
                        $level_2_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,2);
                        $level_3_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,3);
                        $level_4_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,4);
                        $level_5_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,5);
                        $level_6_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,6);
                       ?>
                                            <tr>
                                                <td>{{++$key}}</td>
                                                <td>{{isset($val->id)?$val->id:'-'}}</td>
                                                <td>{{isset($val->emp_id)?$val->emp_id:'-'}}</td>
                                                <td>{{isset($val->emp_name)?$val->emp_name:'-'}}</td>
                                                <td>{{isset($val->designation)?$val->designation:'-'}}</td>
                                                <td>{{isset($val->department)?$val->department:'-'}}</td>
                                                <td>{{isset($val->start_date)?date('d-M-Y',strtotime($val->start_date)):'-'}}</td>
                                                <td>{{isset($val->end_date)?date('d-M-Y',strtotime($val->end_date)):'-'}}</td>
                                                <td>{{isset($val->leave_type)?$val->leave_type:'-'}}</td>
                                                <td>{{isset($val->total_days)?$val->total_days:'-'}}</td>
                                                <td>{{isset($val->created_at)?date('d-M-Y',strtotime($val->created_at)):'-'}}</td>
                                                <td>{{isset($val->reason)?$val->reason:'-'}}</td>


                                                <td>@if( $level_1_auth != "NA")<div class=" label label-table label-success">Approved by {{$level_1_auth}}</div>@endif</td>
                                                <td>{{isset($val->level1_remarks)?$val->level1_remarks:'-'}}</td>
                                                <td>@if( $level_2_auth != "NA")<div class=" label label-table label-success">Approved by {{$level_2_auth}}</div>@endif</td>
                                                <td>{{isset($val->level2_remarks)?$val->level2_remarks:'-'}}</td>
                                                <td>@if( $level_3_auth != "NA")<div class=" label label-table label-success">Approved by {{$level_3_auth}}</div>@endif</td>
                                                <td>{{isset($val->level3_remarks)?$val->level3_remarks:'-'}}</td>
                                                <td>@if( $level_4_auth != "NA")<div class=" label label-table label-success">Approved by {{$level_4_auth}}</div>@endif</td>
                                                <td>{{$val->level4_remarks}}</td>
                                                <td>@if( $level_5_auth != "NA")<div class=" label label-table label-success">Approved by {{$level_5_auth}}</div>@endif</td>
                                                <td>{{isset($val->level5_remarks)?$val->level5_remarks:'-'}}</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="{{$val->id}}" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm({{$val->id}});">Action</button>
                                                </td>

                                            </tr>
                    @endforeach


                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR Personal Leaves</h4>
            <h6 class="card-subtitle">Data table example</h6>
            <div class="table-responsive m-t-40">
                <table id="myTable1" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Leave ID</th>
                        <th>Emp ID</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Leave Type</th>
                        <th>No of Leaves</th>
                        <th>Apply Date</th>
                        <th>Emp Reason</th>
                        <th>Level 1</th>
                        <th>Level 1 Remarks</th>
                        <th>Level 2</th>
                        <th>Level 2 Remarks</th>
                        <th>Level 3</th>
                        <th>Level 3 Remarks</th>
                        <th>Level 4</th>
                        <th>Level 4 Remarks</th>
                        <th>Level 5</th>
                        <th>Level 5 Remarks</th>
                        <th>Level 6</th>
                        <th>Level 6 Remarks</th>
                        <th>Approve/Reject</th>
                    </tr>
                    </thead>
                    <tbody id="leaveListing2">

                    @foreach($self_check_lv as $key => $val)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{isset($val->id)?$val->id:'-'}}</td>
                            <td>{{isset($val->emp_id)?$val->emp_id:'-'}}</td>
                            <td>{{isset($val->emp_name)?$val->emp_name:'-'}}</td>
                            <td>{{isset($val->designation)?$val->designation:'-'}}</td>
                            <td>{{isset($val->department)?$val->department:'-'}}</td>
                            <td>{{isset($val->start_date)?date('d-M-Y',strtotime($val->start_date)):'-'}}</td>
                            <td>{{isset($val->end_date)?date('d-M-Y',strtotime($val->end_date)):'-'}}</td>
                            <td>{{isset($val->leave_type)?$val->leave_type:'-'}}</td>
                            <td>{{isset($val->total_days)?$val->total_days:'-'}}</td>
                            <td>{{isset($val->created_at)?date('d-M-Y',strtotime($val->created_at)):'-'}}</td>
                            <td>{{isset($val->reason)?$val->reason:'-'}}</td>

                            <td><div class=" label label-table label-success">Approved</div></td>
                            <td>{{isset($val->level1_remarks)?$val->level1_remarks:'-'}}</td>
                            <td><div class=" label label-table label-success">Approved</div></td>
                            <td>{{isset($val->level2_remarks)?$val->level2_remarks:'-'}}</td>
                            <td><div class=" label label-table label-success">Approved</div></td>
                            <td>{{isset($val->level3_remarks)?$val->level3_remarks:'-'}}</td>
                            <td><div class=" label label-table label-success">Approved</div></td>
                            <td>{{isset($val->level4_remarks)?$val->level4_remarks:'-'}}</td>
                            <td><div class=" label label-table label-success">Approved</div></td>
                            <td>{{isset($val->level5_remarks)?$val->level5_remarks:'-'}}</td>
                            <td><div class=" label label-table label-success">Approved</div></td>
                            <td>{{isset($val->level6_remarks)?$val->level6_remarks:'-'}}</td>
                            <td>
                                <button data-toggle="modal" data-target="#responsive-modal2" data-id="{{$val->id}}" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm2({{$val->id}});">Action</button>
                            </td>

                        </tr>
                    @endforeach
                    //HR self leave approval

                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div id="responsive-modal" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Leave Approval Form</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="recipient-name" class="control-label">Leave Status:</label>
                            <select id="leaveStatus" name="leaveStatus" class="form-control custom-select required">
                                <option value="">--- Choose ---</option>
                                <option value="A">Approve</option>
                                <option value="R">Reject</option>
                            </select>
                            <div id="leaveMsg" style="color: #ff0033;"></div>
                        </div>
                        <div class="form-group">
                            <label for="message-text" id="" class="control-label">Remarks:</label>
                            <textarea class="form-control" id="leaveRemarks" name="leaveRemarks"></textarea>
                        </div>

                        <div id="errorMsg"></div>
                    </div>
                    <div class="modal-footer">
                        <input type="text" name="leave_id" class="leave_id" id="leave_id" readonly>
                        <input type="hidden" name="user_id" class="user_id" id="user_id" value="{{Session::get('userinfo')->emp_id}}" readonly>
                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                        <button id="AddLeave" type="button" class="btn waves-effect waves-light btn-success AddLeave">Save changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal -->


    <!-- Modal 2 -->
    <div id="responsive-modal2" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Leave Approval Form</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="recipient-name" class="control-label">Leave Status:</label>
                            <select id="leaveStatus2" name="leaveStatus2" class="form-control custom-select required">
                                <option value="">--- Choose ---</option>
                                <option value="A">Approve</option>
                                <option value="R">Reject</option>
                            </select>
                            <div id="leaveMsg2" style="color: #ff0033;"></div>
                        </div>
                        <div class="form-group">
                            <label for="message-text" id="" class="control-label">Remarks:</label>
                            <textarea class="form-control" id="leaveRemarks2" name="leaveRemarks2"></textarea>
                        </div>

                        <div id="errorMsg2"></div>
                    </div>
                    <div class="modal-footer">
                        <input type="text" name="leave_id2" class="leave_id2" id="leave_id2" readonly>
                        <input type="hidden" name="user_id2" class="user_id2" id="user_id2" value="{{Session::get('userinfo')->emp_id}}" readonly>
                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                        <button id="AddLeave2" type="button" class="btn waves-effect waves-light btn-success AddLeave2">Save changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal -->

@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script> $('#myTable').DataTable({
             //responsive: true,
            //scrollX: true
        });
        $('#myTable1').DataTable({
            //responsive: true,
            //scrollX: true
        });
        function approvalForm(id){
            $("#leave_id").val(id)
            $("#leaveMsg").html('');
            $("#errorMsg").html('');
            $("#errorMsg").removeClass('alert alert-danger')
            $("#errorMsg").removeClass('alert alert-success')
        }

        function approvalForm2(id){
            $("#leave_id2").val(id)
            $("#leaveMsg2").html('');
            $("#errorMsg2").html('');
            $("#errorMsg2").removeClass('alert alert-danger')
            $("#errorMsg2").removeClass('alert alert-success')
        }

        $(".AddLeave").click(function (){

            var leaveStatus = $("#leaveStatus").val();
            var leaveRemarks = $("#leaveRemarks").val();
            var leave_id = $("#leave_id").val();
            var user_id = $("#user_id").val();
            var _token = $('meta[name="csrf-token"]').attr('content');


            if(leaveStatus==''){
                $("#leaveMsg").html('Select Leave Status');
                return false;
            } else {
                $("#leaveMsg").html('');
            }

            //$('.AddLeave').prop('disabled', true);

            //Ajax Request
            $.ajax({
                url: "{{ route('update_emp_leave_status_ajax') }}",
                type: "POST",
                data: {_token:_token,
                    leaveStatus:leaveStatus,
                    leaveRemarks:leaveRemarks,
                    leave_id:leave_id,
                    user_id:user_id},
                success: function (data) {
                    $("#leaveListing").html(data);

                   // $("#errorMsg").removeClass('alert alert-danger');
                    $("#errorMsg").html("Leave status updated successfully");
                    $("#errorMsg").addClass('alert alert-success');

                    /*if(data=="Leave status updated successfully")
                    {
                        $("#errorMsg").removeClass('alert alert-danger');
                        $("#errorMsg").addClass('alert alert-success');

                    } else if(data=="Error updating leave status")
                    {
                        $("#errorMsg").removeClass('alert alert-success');
                        $("#errorMsg").addClass('alert alert-danger');
                    }*/

                    $("#leaveStatus").val('');
                    $("#leaveRemarks").val('');

                    //$('.AddLeave').prop('disabled', false);
                }
            });
            //Ajax Request
        });


        $(".AddLeave2").click(function (){

            var leaveStatus2 = $("#leaveStatus2").val();
            var leaveRemarks2 = $("#leaveRemarks2").val();
            var leave_id2 = $("#leave_id2").val();
            var user_id2 = $("#user_id2").val();
            var _token = $('meta[name="csrf-token"]').attr('content');


            if(leaveStatus2==''){
                $("#leaveMsg2").html('Select Leave Status');
                return false;
            } else {
                $("#leaveMsg2").html('');
            }

            //$('.AddLeave2').prop('disabled', true);

            //Ajax Request
            $.ajax({
                url: "{{ route('update_emp_self_leave_status_ajax') }}",
                type: "POST",
                data: {_token:_token,
                    leaveStatus2:leaveStatus2,
                    leaveRemarks2:leaveRemarks2,
                    leave_id2:leave_id2,
                    user_id2:user_id2},
                success: function (data) {
                    $("#leaveListing2").html(data);

                    // $("#errorMsg").removeClass('alert alert-danger');
                    $("#errorMsg2").html("Leave status updated successfully");
                    $("#errorMsg2").addClass('alert alert-success');

                    $("#leaveStatus2").val('');
                    $("#leaveRemarks2").val('');

                    //$('.AddLeave2').prop('disabled', false);
                }
            });
            //Ajax Request
        });
    </script>

@endsection
