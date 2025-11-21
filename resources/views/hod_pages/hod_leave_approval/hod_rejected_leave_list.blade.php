@extends('layout.main')
@section('title','HOD Team Rejected Leaves')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HOD Team Rejected Leaves</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">HOD Team Rejected Leaves</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        @if(session()->has('status'))
            <div class="alert alert-success">
                {{ session()->get('status') }}
            </div>
        @endif
        <div class="card-body">
            <h4 class="card-title">HOD Team Rejected Leaves</h4>
{{--            <h6 class="card-subtitle">Data table example</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Emp ID</th>
                        <th>Name</th>
                        <th>Designation</th>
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
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $hr_leve_controller= new \App\Http\Controllers\HrAllLeavesController();
                    ?>

                    @foreach($hod_team_leaves as $key => $val)

                        <?php
                        $level_1_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,1);
                        $level_2_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,2);
                        $level_3_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,3);
                        $level_4_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,4);
                        $level_5_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,5);
                        ?>

                        <tr title="{{$val->id}}">
                            <td>{{++$key}}</td>
                            <td>{{$val->emp_id}}</td>
                            <td>{{$val->emp_name}}</td>
                            <td>{{$val->designation}}</td>
                            <td>{{date('d-M-Y', strtotime($val->start_date))}}</td>
                            <td>{{date('d-M-Y', strtotime($val->end_date))}}</td>
                            <td>{{$val->leave_name}}</td>
                            <td>{{$val->total_days}}</td>
                            <td>{{date('d-M-Y', strtotime($val->created_at))}}</td>
                            <td>{{$val->reason}}</td>

                            <td>
                                @if( $level_1_auth != "NA")
                                    @if ($level_1_auth == "Fatima") HR @else {{$level_1_auth}} @endif <br>

                                        @if($val->level1 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($val->level1 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($val->level1 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level1_approval_date))}})
                                        @endif

                                @endif
                            </td>
                            <td>{{$val->level1_remarks}}</td>
                            <td>
                                @if( $level_2_auth != "NA")
                                    @if ($level_2_auth == "Fatima") HR @else {{$level_2_auth}} @endif <br>

                                        @if($val->level2 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($val->level2 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($val->level2 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level2_approval_date))}})
                                        @endif

                                @endif
                            </td>
                            <td>{{$val->level2_remarks}}</td>
                            <td>
                                @if( $level_3_auth != "NA")
                                    @if ($level_3_auth == "Fatima") HR @else {{$level_3_auth}} @endif <br>

                                        @if($val->level3 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($val->level3 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($val->level3 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level3_approval_date))}})
                                        @endif

                                @endif
                            </td>
                            <td>{{$val->level3_remarks}}</td>
                            <td>
                                @if( $level_4_auth != "NA")
                                    @if ($level_4_auth == "Fatima") HR @else {{$level_4_auth}} @endif <br>

                                        @if($val->level4 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($val->level4 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($val->level4 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level4_approval_date))}})
                                        @endif

                                @endif
                            </td>
                            <td>{{$val->level4_remarks}}</td>
                            <td>
                                @if( $level_5_auth != "NA")
                                    @if ($level_5_auth == "Fatima") HR @else {{$level_5_auth}} @endif <br>

                                        @if($val->level5 == 'P')
                                            <div class=" label label-table label-warning">Pending</div>
                                        @elseif($val->level5 == 'A')
                                            <div class=" label label-table label-success">Approved</div>
                                        @elseif($val->level5 == 'R')
                                            <div class=" label label-table label-danger">Reject</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level5_approval_date))}})
                                        @endif

                                @endif
                            </td>
                            <td>{{$val->level5_remarks}}</td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="responsive-modal" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('update_emp_leave_status') }}" method="post">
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
                        <input type="text" name="leave_id" id="leave_id" readonly>
                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                        <button id="AddLeave" type="submit" class="btn waves-effect waves-light btn-success">Save changes</button>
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
    <script>
        $('#myTable').DataTable({
            //responsive: true
        });

        function approvalForm(id){
            $("#leave_id").val(id)
            $("#leaveMsg").html('');
            $("#errorMsg").html('');
            $("#errorMsg").removeClass('alert alert-danger')
            $("#errorMsg").removeClass('alert alert-success')
        }

        /*$(".AddLeave").click(function (){
            var leaveStatus = $("#leaveStatus").val();
            var leaveRemarks = $("#leaveRemarks").val();
            var leave_id = $("#leave_id").val();
            var _token = $('meta[name="csrf-token"]').attr('content');


            if(leaveStatus==''){
                $("#leaveMsg").html('Select Leave Status');
                return false;
            } else {
                $("#leaveMsg").html('');
            }

            $('.AddLeave').prop('disabled', true);

            //Ajax Request
            $.ajax({
                url: "{{ route('update_emp_leave_status') }}",
                type: "POST",
                data: {_token:_token,
                    leaveStatus:leaveStatus,
                    leaveRemarks:leaveRemarks,
                    leave_id:leave_id},
                success: function (data) {
                    $("#errorMsg").html(data);

                    if(data=="Leave status updated successfully")
                    {
                        $("#errorMsg").removeClass('alert alert-danger');
                        $("#errorMsg").addClass('alert alert-success');

                    } else if(data=="Error updating leave status")
                    {
                        $("#errorMsg").removeClass('alert alert-success');
                        $("#errorMsg").addClass('alert alert-danger');
                    }


                    $("#leaveStatus").val('');
                    $("#leaveRemarks").val('');


                    $('.AddLeave').prop('disabled', false);
                }
            });
            //Ajax Request
        });*/
    </script>

@endsection
