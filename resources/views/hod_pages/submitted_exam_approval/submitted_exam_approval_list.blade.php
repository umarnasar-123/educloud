@extends('layout.main')
@section('title','Submitted Exam List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Submitted Exam List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Submitted Exam List</li>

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
            <h4 class="card-title">Result Approval List</h4>
            {{--            <h6 class="card-subtitle">Data table example</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Offer No</th>
                        <th>Course Title</th>
                        <th>Emp ID</th>
                        <th>Project</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Submitted Date</th>
                        <th>Level 1</th>
                        <th>Level 1 Remarks</th>
                        <th>Level 2</th>
                        <th>Level 2 Remarks</th>
                        <th>Level 3</th>
                        <th>Level 3 Remarks</th>
                        <th>Level 4</th>

                        {{--                        <th>Files</th>--}}
                        <th>Approve / Reject</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    //                    $hr_leve_controller= new \App\Http\Controllers\HrAllLeavesController();
                    //dd($hod_team_leaves);
                    $i = 1;
                    ?>

                    @foreach($hod_team_leaves as $leaves)

                        <?php
                        $level_1_auth   = $leaves->level_1_auth;
                        $level_2_auth   = $leaves->level_2_auth;
                        $level_3_auth   =$leaves->level_3_auth;
                        $level_4_auth   = $leaves->level_4_auth;
                        $level_5_auth   = $leaves->level_5_auth;
                        $emp_id   = \Illuminate\Support\Facades\Auth::user();

                        ?>

                        <tr>
                            <td>{{$i}}</td>
                            <td>{{$leaves->offer_no}}</td>
                            <td>{{$leaves->course_title}}</td>
                            <td>{{$leaves->emp_id}}</td>
                            <td>{{$leaves->project}}</td>
                            <td>{{$leaves->emp_name}}</td>
                            <td>{{$leaves->designation}}</td>

                            <td>{{isset($leaves->submit_date) ? date('d-M-y', strtotime($leaves->submit_date)) : '-' }}</td>

                            <td>{{--{{$leaves->level_1_emp_id}}<br>
                                                   <a href="javascript:" class=" @if($leaves->level1 == 'P')) btn btn-warning @elseif($leaves->level1 == 'A') btn btn-success @elseif($leaves->level1 == 'US') btn btn-danger @endif">
                                                          {{$leaves->level1}}
                                                      </a>--}}
                                @if( $level_1_auth != "NA")
                                    {{isset($level_1_auth) ? $level_1_auth : '-'}} <br>

                                    @if($leaves->level1 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($leaves->level1 == 'A')
                                        <div class=" label label-table label-success">Approved</div>
                                    @elseif($leaves->level1 == 'US')
                                        <div class=" label label-table label-danger">Un Submit</div>
                                    @endif

                                @endif

                            </td>
                            <td>{{isset($leaves->level1_remarks) ? $leaves->level1_remarks : '-'}}</td>
                            <td>
                                {{--{{$leaves->level_2_emp_id}}<br>
                                <a href="javascript:" class=" @if($leaves->level2 == 'P')) btn btn-warning @elseif($leaves->level2 == 'A') btn btn-success @elseif($leaves->level2 == 'US') btn btn-danger @endif">
                                    {{$leaves->level_2_emp_id ? $leaves->level2: ''}}
                                </a>--}}

                                @if( $level_2_auth != "NA")
                                    {{isset($level_2_auth) ? $level_2_auth : '-'}} <br>

                                    @if($leaves->level2 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($leaves->level2 == 'A')
                                        <div class=" label label-table label-success">Approved</div>
                                    @elseif($leaves->level1 == 'US')
                                        <div class=" label label-table label-danger">Un Submit</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($leaves->level2_remarks) ? $leaves->level2_remarks : '-'}}</td>
                            {{--                            <td>{{$leaves->level_3_emp_id}}<br>--}}
                            {{--                                <a href="javascript:" class=" @if($leaves->level3 == 'P')) btn btn-warning @elseif($leaves->level3 == 'A') btn btn-success @elseif($leaves->level3 == 'US') btn btn-danger @endif">--}}
                            {{--                                    {{$leaves->level_3_emp_id ? $leaves->level2: ''}}--}}
                            {{--                                </a>--}}
                            {{--                            </td>--}}
                            <td>{{isset($leaves->level3_remarks) ? $leaves->level3_remarks : '-'}}</td>
                            {{--                            <td>{{$leaves->level_4_emp_id}}<br>--}}
                            {{--                                <a href="javascript:" class=" @if($leaves->level4 == 'P')) btn btn-warning @elseif($leaves->level4 == 'A') btn btn-success @elseif($leaves->level4 == 'US') btn btn-danger @endif">--}}
                            {{--                                    {{$leaves->level_4_emp_id ? $leaves->level2: ''}}--}}
                            {{--                                </a>--}}
                            {{--                            </td>--}}
                            <td>{{isset($leaves->level4_remarks) ? $leaves->level4_remarks : '-'}}</td>
                            {{--                            <td>{{$leaves->level_5_emp_id}}<br>--}}
                            {{--                                <a href="javascript:" class=" @if($leaves->level5 == 'P')) btn btn-warning @elseif($leaves->level5 == 'A') btn btn-success @elseif($leaves->level5 == 'US') btn btn-danger @endif">--}}
                            {{--                                    {{$leaves->level_5_emp_id ? $leaves->level2: ''}}--}}
                            {{--                                </a>--}}
                            {{--                            </td>--}}
                            <td>{{isset($leaves->level5_remarks) ? $leaves->level5_remarks : '-'}}</td>
                            <td>
                                <button data-toggle="modal" data-target="#responsive-modal" data-id="{{$leaves->id}}" class="btn-xs btn-success btn" onclick="approvalForm({{$leaves->id}});">Action</button>
                                <a class="btn-xs btn-dark btn" target="_blank" href="{{url('/print/non/obe/sheet/'.$leaves->offer_no.'/'.$leaves->course_id.'/'.$leaves->offer_type)}}">View Non Obe Sheet</a>
                                @php
                                    $sql = DB::table('programs')->select('obe_implementation')->where('program_id',$leaves->program_id)->first();
                                @endphp
                                @if($sql->obe_implementation == 'Y')
                                    <a class="btn-xs btn-primary btn" target="_blank" href="{{url('/print/obe/sheet/A4size/'.$leaves->offer_no.'/'.$leaves->course_id.'/'.$leaves->offer_type)}}">View Obe Sheet</a>
                                @endif
                            </td>
                        </tr>
                        <?php $i++; ?>
                    @endforeach
                    {{--                    @foreach($hod_team_leaves as $key => $val)--}}

                    {{--                        <?php--}}
                    {{--                        $level_1_auth   = $hr_leve_controller->get_exam_approval_authority($val->emp_id,1,$val->offer_no,$val->offer_id);--}}
                    {{--                        $level_2_auth   = $hr_leve_controller->get_exam_approval_authority($val->emp_id,2,$val->offer_no,$val->offer_id);--}}
                    {{--                        $level_3_auth   = $hr_leve_controller->get_exam_approval_authority($val->emp_id,3,$val->offer_no,$val->offer_id);--}}
                    {{--                        $level_4_auth   = $hr_leve_controller->get_exam_approval_authority($val->emp_id,4,$val->offer_no,$val->offer_id);--}}
                    {{--                        $level_5_auth   = $hr_leve_controller->get_exam_approval_authority($val->emp_id,5,$val->offer_no,$val->offer_id);--}}
                    {{--                        $emp_id   = \Illuminate\Support\Facades\Auth::user();--}}
                    {{--//dd($emp_id);--}}
                    {{--                        ?>--}}


                    {{--                            <tr title="{{$val->id}}">--}}
                    {{--                                <td>{{++$key}}</td>--}}
                    {{--                                <td>{{$val->offer_no}}</td>--}}
                    {{--                                <td>{{$val->course_title}}</td>--}}
                    {{--                                <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>--}}
                    {{--                                <td>{{$val->project}}</td>--}}
                    {{--                                <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>--}}
                    {{--                                <td>{{isset($val->designation) ? $val->designation : '-'}}</td>--}}
                    {{--                                <td>{{isset($val->submit_date) ? date('d-M-y', strtotime($val->submit_date)) : '-'}}</td>--}}
                    {{--                                <td>--}}
                    {{--                                    @if( $level_1_auth[0] != "NA")--}}
                    {{--                                        {{isset($level_1_auth[0]) ? $level_1_auth[0] : '-'}} <br>--}}

                    {{--                                        @if($val->level1 == 'P')--}}
                    {{--                                            <div class=" label label-table label-warning">Pending</div>--}}
                    {{--                                        @elseif($val->level1 == 'A')--}}
                    {{--                                            <div class=" label label-table label-success">Approved</div>--}}
                    {{--                                        @elseif($val->level1 == 'US')--}}
                    {{--                                            <div class=" label label-table label-danger">Un Submit</div>--}}
                    {{--                                        @endif--}}

                    {{--                                    @endif--}}
                    {{--                                </td>--}}
                    {{--                                <td>{{isset($val->level1_remarks) ? $val->level1_remarks : '-'}}</td>--}}
                    {{--                                @if($level_1_auth[0] == $emp_id->emp_name)--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}

                    {{--                                    <td>--}}
                    {{--                                        <button data-toggle="modal" data-target="#responsive-modal" data-id="{{$val->id}}" class="btn btn-xs btn-success model_img img-responsive" onclick="approvalForm({{$val->id}});">Action</button>--}}
                    {{--                                        <a class="btn-xs btn-dark btn" target="_blank" href="{{url('/print/non/obe/sheet/result/approval/'.$val->offer_no.'/'.$val->course_id.'/'.$val->offer_type)}}">View Non Obe Sheet</a>--}}
                    {{--                                        <a class="btn-xs btn-primary btn" target="_blank" href="{{url('/print/obe/sheet/A4size/'.$val->offer_no.'/'.$val->course_id.'/'.$val->offer_type)}}">View Obe Sheet</a>--}}
                    {{--                                        @if(Session::get('userinfo')->emp_id == '1005152')--}}
                    {{--                                            <button data-id="{{$val->id}}" class="btn waves-effect waves-light btn-danger model_img img-responsive" onclick="deleteLeave({{$val->id}});">Delete</button>--}}
                    {{--                                        @endif--}}
                    {{--                                    </td>--}}
                    {{--                                    @continue--}}
                    {{--                                @endif--}}
                    {{--                                <td>--}}
                    {{--                                    @if( $level_2_auth[0] != "NA")--}}
                    {{--                                        {{isset($level_2_auth[0]) ? $level_2_auth[0] : '-'}} <br>--}}

                    {{--                                        @if($val->level2 == 'P')--}}
                    {{--                                            <div class=" label label-table label-warning">Pending</div>--}}
                    {{--                                        @elseif($val->level2 == 'A')--}}
                    {{--                                            <div class=" label label-table label-success">Approved</div>--}}
                    {{--                                        @elseif($val->level1 == 'US')--}}
                    {{--                                            <div class=" label label-table label-danger">Un Submit</div>--}}
                    {{--                                        @endif--}}

                    {{--                                    @endif--}}
                    {{--                                </td>--}}
                    {{--                                <td>{{isset($val->level2_remarks) ? $val->level2_remarks : '-'}}</td>--}}
                    {{--                                @if($level_2_auth[0] == $emp_id->emp_name)--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}

                    {{--                                    <td>--}}
                    {{--                                        <button data-toggle="modal" data-target="#responsive-modal" data-id="{{$val->id}}" class="btn btn-success model_img img-responsive" onclick="approvalForm({{$val->id}});">Action</button>--}}
                    {{--                                        <a class="btn-xs btn-dark btn" target="_blank" href="{{url('/print/non/obe/sheet/result/approval/'.$val->offer_no.'/'.$val->course_id.'/'.$val->offer_type)}}">View Non Obe Sheet</a>--}}
                    {{--                                        <a class="btn-xs btn-primary btn" target="_blank" href="{{url('/print/obe/sheet/A4size/'.$val->offer_no.'/'.$val->course_id.'/'.$val->offer_type)}}">View Obe Sheet</a>--}}
                    {{--                                    </td>--}}
                    {{--                                    @continue--}}
                    {{--                                @endif--}}
                    {{--                                <td>--}}
                    {{--                                    @if( $level_3_auth != "NA")--}}
                    {{--                                        {{isset($level_3_auth) ? $level_3_auth : '-'}} <br>--}}

                    {{--                                        @if($val->level3 == 'P')--}}
                    {{--                                            <div class=" label label-table label-warning">Pending</div>--}}
                    {{--                                        @elseif($val->level3 == 'A')--}}
                    {{--                                            <div class=" label label-table label-success">Approved</div>--}}
                    {{--                                        @elseif($val->level1 == 'US')--}}
                    {{--                                            <div class=" label label-table label-danger">Un Submit</div>--}}
                    {{--                                        @endif--}}

                    {{--                                    @endif--}}
                    {{--                                </td>--}}
                    {{--                                <td>{{isset($val->level3_remarks) ? $val->level3_remarks : '-'}}</td>--}}
                    {{--                                @if($level_3_auth == $emp_id->emp_name)--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}
                    {{--                                    <td></td>--}}

                    {{--                                    <td>--}}
                    {{--                                        <button data-toggle="modal" data-target="#responsive-modal" data-id="{{$val->id}}" class="btn btn-success model_img img-responsive" onclick="approvalForm({{$val->id}});">Action</button>--}}
                    {{--                                        <a class="btn-xs btn-dark btn" target="_blank" href="{{url('/print/non/obe/sheet/result/approval/'.$val->offer_no.'/'.$val->course_id.'/'.$val->offer_type)}}">View Non Obe Sheet</a>--}}
                    {{--                                        <a class="btn-xs btn-primary btn" target="_blank" href="{{url('/print/obe/sheet/A4size/'.$val->offer_no.'/'.$val->course_id.'/'.$val->offer_type)}}">View Obe Sheet</a>--}}
                    {{--                                    </td>--}}
                    {{--                                    @continue--}}
                    {{--                                @endif--}}
                    {{--                                <td>--}}
                    {{--                                    @if( $level_4_auth != "NA")--}}
                    {{--                                        {{isset($level_4_auth) ? $level_4_auth : '-'}} <br>--}}

                    {{--                                        @if($val->level4 == 'P')--}}
                    {{--                                            <div class=" label label-table label-warning">Pending</div>--}}
                    {{--                                        @elseif($val->level4 == 'A')--}}
                    {{--                                            <div class=" label label-table label-success">Approved</div>--}}
                    {{--                                        @elseif($val->level1 == 'US')--}}
                    {{--                                            <div class=" label label-table label-danger">Un Submit</div>--}}
                    {{--                                        @endif--}}

                    {{--                                    @endif--}}
                    {{--                                </td>--}}
                    {{--                                <td>{{isset($val->level4_remarks) ? $val->level4_remarks : '-'}}</td>--}}
                    {{--                                <td>--}}
                    {{--                                    @if( $level_5_auth != "NA")--}}
                    {{--                                        {{isset($level_5_auth) ? $level_5_auth : '-'}} <br>--}}

                    {{--                                        @if($val->level5 == 'P')--}}
                    {{--                                            <div class=" label label-table label-warning">Pending</div>--}}
                    {{--                                        @elseif($val->level5 == 'A')--}}
                    {{--                                            <div class=" label label-table label-success">Approved</div>--}}
                    {{--                                        @elseif($val->level1 == 'US')--}}
                    {{--                                            <div class=" label label-table label-danger">Un Submit</div>--}}
                    {{--                                        @endif--}}

                    {{--                                    @endif--}}
                    {{--                                </td>--}}
                    {{--                                <td>{{isset($val->level5_remarks) ? $val->level5_remarks : '-'}}</td>--}}



                    {{--                                <td>--}}
                    {{--                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="{{$val->id}}" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm({{$val->id}});">Action</button>--}}
                    {{--                                    <a class="btn-xs btn-dark btn" target="_blank" href="{{url('/print/non/obe/sheet/result/approval/'.$val->offer_no.'/'.$val->course_id.'/'.$val->offer_type)}}">View Non Obe Sheet</a>--}}
                    {{--                                    <a class="btn-xs btn-primary btn" target="_blank" href="{{url('/print/obe/sheet/A4size/'.$val->offer_no.'/'.$val->course_id.'/'.$val->offer_type)}}">View Obe Sheet</a>--}}
                    {{--                                </td>--}}
                    {{--                            </tr>--}}


                    {{--                    @endforeach--}}

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="responsive-modal" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('update_submitted_exam_status') }}" method="post">
                @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Result Approval Form</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">

                        <div class="form-group">
                            <label for="recipient-name" class="control-label">Result Status:</label>
                            <select id="leaveStatus" name="leaveStatus" class="form-control custom-select required">
                                <option value="A">Approve</option>
                                <option value="US">Un Submit</option>
                            </select>
                            <div id="leaveMsg" style="color: #ff0033;"></div>
                        </div>
                        <div class="form-group">
                            <label for="message-text" id="" class="control-label">Remarks:</label>
                            <textarea class="form-control" id="leaveRemarks" name="leaveRemarks" maxlength="100"></textarea>
                        </div>

                    <div id="errorMsg"></div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="leave_id" id="leave_id" readonly>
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

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->

    <script>
        $('#myTable').DataTable({
            responsive: true,
            dom: 'Bfrtip',
            order: true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });

        $(document).ready(function() {
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        function approvalForm(id){
            $("#leave_id").val(id)
            $("#leaveMsg").html('');
            $("#errorMsg").html('');
            $("#errorMsg").removeClass('alert alert-danger')
            $("#errorMsg").removeClass('alert alert-success')
        }

        function deleteLeave(id){

            var leaveId = id;
            var _token = $('meta[name="csrf-token"]').attr('content');

            //Ajax Request
            $.ajax({
                url: "{{ route('delete_emp_leave') }}",
                type: "POST",
                data: {_token:_token,
                    leave_id:leaveId},
                success: function (data) {
                    alert(data);
                    /*$("#errorMsg").html(data);

                    if(data=="Leave status updated successfully")
                    {
                        $("#errorMsg").removeClass('alert alert-danger');
                        $("#errorMsg").addClass('alert alert-success');

                    } else if(data=="Error updating leave status")
                    {
                        $("#errorMsg").removeClass('alert alert-success');
                        $("#errorMsg").addClass('alert alert-danger');
                    }

                    $('.AddLeave').prop('disabled', false);*/
                }
            });
            //Ajax Request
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
