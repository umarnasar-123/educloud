@extends('layout.main')
@section('title','Approval List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Approval List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Approval List</li>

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
            <div class="row">

                <h4 class="card-title">Approval List</h4>
                <div class="col-md-2"> <a href="{{route('oric-approved-data-hod')}}" class="btn btn-primary">All Approved Data</a> </div>
                <div class="col-md-2"> <a href="{{route('oric-approval-old-data')}}" class="btn btn-primary">Old Data</a> </div>
                <div class="col-md-2"> <a href="{{url('/oric/approval/pending/data/projects')}}" class="btn btn-primary">Projects</a> </div>
                <div class="col-md-2"> <a href="{{url('/oric/approval/pending/data/publication')}}" class="btn btn-primary">Publications</a> </div>
                <div class="col-md-2"> <a href="{{url('/oric/approval/pending/data/conference')}}" class="btn btn-primary">Conference</a></div>


            </div>

            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>HURC No</th>
                        <th>Emp ID</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Faculty</th>
                        <th>Campus</th>
                        <th>Submission Date</th>
                        <th>Research Type</th>
{{--                        <th>Title</th>--}}
{{--                        <th>Venue Name</th>--}}
{{--                        <th>Journal Name</th>--}}
{{--                        <th>Type</th>--}}
{{--                        <th>Fund Request</th>--}}
{{--                        <th>Start Date</th>--}}
{{--                        <th>End Date</th>--}}
{{--                        <th>Summary</th>--}}
                        <th>Attachment</th>
                        <th>HoD/DRC Status-Level 1</th>
                        <th>HoD/DRC Status-Level 1 Remarks</th>
                        <th>Dean/FRC Status-Level 2</th>
                        <th>Dean/FRC Status-Level 2 Remarks</th>
                        <th>Sub Committee 3</th>
                        <th>Sub Committee-Level 3 Remarks</th>
                        <th>HURC-Level 4</th>
                        <th>HURC-Level 4 Remarks</th>
                        <th>Approve / Reject</th>
                        <th>View</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $hr_leve_controller= new \App\Http\Controllers\Oric\OricdataController();
                    ?>

                    @foreach($hod_team_leaves as $key => $val)



                        <?php
                        $level_1_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,1);

                        $level_2_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,2);
                        $level_3_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,3);
                        $level_4_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,4);
                        $emp_id   = \Illuminate\Support\Facades\Auth::user();
                        ?>

                        <tr title="{{$val->id}}">
                            <td>{{++$key}}</td>
                            <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                            <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                            <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                            <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                            <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                            <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                            <td>{{isset($val->project) ? $val->project : '-'}}</td>
                            <td>{{isset($val->created_at) ? date('d-M-Y',strtotime($val->created_at)) : '-'}}</td>
                            <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
{{--                            <td>{{isset($val->title) ? $val->title : '-'}}</td>--}}
{{--                            <td>{{isset($val->venue) ? $val->venue : '-'}}</td>--}}
{{--                            <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>--}}
{{--                            <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>--}}
{{--                            <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>--}}
{{--                            <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>--}}
{{--                            <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>--}}
{{--                            <td>{{isset($val->summary) ? $val->summary : '-'}}</td>--}}
                            <td> <?php
                                if($val->file_path!=null){
                                $file_name = json_decode($val->file_path);
                                ?>
                                @foreach($file_name as $key => $name)

                                    <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}"
                                       target="_blank">{{$name}}</a><br>
                                @endforeach
                                <?php
                                }else{

                                    echo '-';
                                }
                                ?></td>

                            <td>
                                @if( $level_1_auth != "NA")
                                    @if ($level_1_auth == "Fatima") HR @else {{isset($level_1_auth) ? $level_1_auth : '-'}} @endif <br>

                                    @if($val->level1 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($val->level1 == 'A')
                                        <div class=" label label-table label-success">Recommended</div>
                                    @elseif($val->level1 == 'R')
                                        <div class=" label label-table label-danger">Reject</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($val->level1_remarks) ? $val->level1_remarks : '-'}}</td>

                            <td>
                                @if( $level_2_auth != "NA")
                                    @if ($level_2_auth == "Fatima") HR @else {{isset($level_2_auth) ? $level_2_auth : '-'}} @endif <br>

                                    @if($val->level2 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($val->level2 == 'A')
                                        <div class=" label label-table label-success">Recommended</div>
                                    @elseif($val->level2 == 'R')
                                        <div class=" label label-table label-danger">Reject</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($val->level2_remarks) ? $val->level2_remarks : '-'}}</td>

                            <td>

                                @if( $level_3_auth != "NA")
                                    @if ($level_3_auth == "Fatima") HR @else {{isset($level_3_auth) ? $level_3_auth : '-'}} @endif <br>

                                    @if($val->level3 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($val->level3 == 'A')
                                        <div class=" label label-table label-success">Recommended</div>
                                    @elseif($val->level3 == 'R')
                                        <div class=" label label-table label-danger">Reject</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($val->level3_remarks) ? $val->level3_remarks : '-'}}</td>

                            <td>
                                @if( $level_4_auth != "NA")
                                    @if ($level_4_auth == "Fatima") HR @else {{isset($level_4_auth) ? $level_4_auth : '-'}} @endif <br>

                                    @if($val->level4 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($val->level4 == 'A')
                                        <div class=" label label-table label-success">Approved</div>
                                    @elseif($val->level4 == 'R')
                                        <div class=" label label-table label-danger">Reject</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($val->level4_remarks) ? $val->level4_remarks : '-'}}</td>



                            <td>
                                <button data-toggle="modal" data-target="#responsive-modal" data-id="{{$val->id}}" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm({{$val->id}});">Action</button>
                            </td>
                            <td><a href="{{url('/oric/all/submissions/details/view/'.base64_encode($val->id)).'/'.base64_encode($val->research_type).'/'.base64_encode($val->emp_id)}}}}">View</a></td>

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
            <form action="{{route("oric-approval-status-update")}}" method="post">
                @csrf
                <input type="hidden" name="emp_id" value="1005211">
                <input type="hidden" name="id"  id="approval_id" value="1005152">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Approval Form</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="recipient-name" class="control-label">Leave Status:</label>
                            <select id="status" name="status" class="form-control custom-select required">
                                <option value="A">Approve</option>
                                <option value="R">Reject</option>
                            </select>
                            <div id="leaveMsg" style="color: #ff0033;"></div>
                        </div>
                        <div class="form-group">
                            <label for="message-text" id="" class="control-label">Remarks:</label>
                            <textarea class="form-control" id="remarks" name="remarks"></textarea>
                        </div>

                        <div id="errorMsg"></div>
                    </div>
                    <div class="modal-footer">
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
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>

        $(document).ready(function() {

            $('#myTable').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'asc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        // $('#myTable').DataTable({
        //     responsive: true
        // });




        function approvalForm(id){
           $('#approval_id').val(id);
        }

    </script>

@endsection
