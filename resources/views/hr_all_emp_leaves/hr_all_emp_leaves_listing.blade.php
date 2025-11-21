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

        <div class="card-body p-b-0">
            <h4 class="card-title">HR All Leaves</h4>
            <div class="tab-content">
                <div class="tab-pane active" id="home7" role="tabpanel">
                    <div class="p-20">

                        <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('all-leaves') }}">
                            @CSRF
                            <div class="row">

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">Emp ID</label>
                                        <select id="emp_id" name="emp_id" class="form-control custom-select select2">
                                            <option value="">Choose an Employee</option>
                                            @foreach( $emp as $row )
                                                <option value="{{$row->emp_id}}">{{$row->emp_name}} - ({{$row->emp_id}})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">Start Date</label>
                                        <input type="date" class="form-control" name="sdate" aria-describedby="basic-addon11">
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">End Date</label>
                                        <input type="date" class="form-control" name="edate" aria-describedby="basic-addon11">
                                    </div>
                                </div>

                            </div>

                            <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
    <div class="card">
        <div class="card-body">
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
                        <th>Files</th>
                    </tr>
                    </thead>
                    <tbody>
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
                        $emp_id   = \Illuminate\Support\Facades\Auth::user();
                        ?>

                        <tr title="{{$val->id}}">
                            <td>{{++$key}}</td>
                            <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                            <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                            <td>{{isset($val->designation) ? $val->designation : '-'}}</td>
                            <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                            <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                            <td>{{isset($val->leave_name) ? $val->leave_name : '-'}}</td>
                            <td>{{isset($val->total_days) ? $val->total_days : '-'}}</td>
                            <td>{{isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-'}}</td>
                            <td>{{isset($val->reason) ? $val->reason : '-'}}</td>

                            <td>
                                @if( $level_1_auth != "NA")
                                    @if ($level_1_auth == "Fatima") HR @else {{isset($level_1_auth) ? $level_1_auth : '-'}} @endif - <br>

                                    @if($val->level1 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($val->level1 == 'A')
                                        <div class=" label label-table label-success">Approved</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level1_approval_date))}})
                                    @elseif($val->level1 == 'R')
                                        <div class=" label label-table label-danger">Reject</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($val->level1_remarks) ? $val->level1_remarks : '-'}}</td>

                            <td>
                                @if( $level_2_auth != "NA")
                                    @if ($level_2_auth == "Fatima") HR @else {{isset($level_2_auth) ? $level_2_auth : '-'}} @endif - <br>

                                    @if($val->level2 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($val->level2 == 'A')
                                        <div class=" label label-table label-success">Approved</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level2_approval_date))}})
                                    @elseif($val->level2 == 'R')
                                        <div class=" label label-table label-danger">Reject</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($val->level2_remarks) ? $val->level2_remarks : '-'}}</td>

                            <td>
                                @if( $level_3_auth != "NA")
                                    @if ($level_3_auth == "Fatima") HR @else {{isset($level_3_auth) ? $level_3_auth : '-'}} @endif - <br>

                                    @if($val->level3 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($val->level3 == 'A')
                                        <div class=" label label-table label-success">Approved</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level3_approval_date))}})
                                    @elseif($val->level3 == 'R')
                                        <div class=" label label-table label-danger">Reject</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($val->level3_remarks) ? $val->level3_remarks : '-'}}</td>

                            <td>
                                @if( $level_4_auth != "NA")
                                    @if ($level_4_auth == "Fatima") HR @else {{isset($level_4_auth) ? $level_4_auth : '-'}} @endif - <br>

                                    @if($val->level4 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($val->level4 == 'A')
                                        <div class=" label label-table label-success">Approved</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level4_approval_date))}})
                                    @elseif($val->level4 == 'R')
                                        <div class=" label label-table label-danger">Reject</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($val->level4_remarks) ? $val->level4_remarks : '-'}}</td>
                            <td>
                                @if( $level_5_auth != "NA")
                                    @if ($level_5_auth == "Fatima") HR @else {{isset($level_5_auth) ? $level_5_auth : '-'}} @endif - <br>

                                    @if($val->level5 == 'P')
                                        <div class=" label label-table label-warning">Pending</div>
                                    @elseif($val->level5 == 'A')
                                        <div class=" label label-table label-success">Approved</div>
                                            <br>
                                            (on {{date('d-M-Y',strtotime($val->level5_approval_date))}})
                                    @elseif($val->level5 == 'R')
                                        <div class=" label label-table label-danger">Reject</div>
                                    @endif

                                @endif
                            </td>
                            <td>{{isset($val->level5_remarks) ? $val->level5_remarks : '-'}}</td>
                            <td> <?php
                                if($val->od_files !=null){

                                ?>
                                    <a href="{{url('/')}}/public/official_duty_document/{{isset($val->od_files)?$val->od_files:'-'}}"
                                       target="_blank">{{$val->od_files}}</a><br>

                                <?php
                                }else{

                                    echo '-';
                                }
                                ?></td>


                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>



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
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            //scrollX: true
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

    </script>

@endsection
