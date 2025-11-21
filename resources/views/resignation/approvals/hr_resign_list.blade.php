@extends('layout.main')
@section('title','Approve Resign List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Approve Resign List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Approve Resign List</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h4 class="card-title">Approve Resign List</h4>
                <a href="{{ route('clearance.opened.list') }}" class="btn btn-primary">Opened Clearance List</a>
            </div>
            <div class="table-responsive m-t-40">
                <table id="resign-table" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Reason</th>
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
                         <th>Level 7</th>
                        <th>Level 7 Remarks</th>
                         <th>Level 8</th>
                        <th>Level 8 Remarks</th>
                         <th>Level 9</th>
                        <th>Level 9 Remarks</th>
                         <th>Level 10</th>
                        <th>Level 10 Remarks</th>
                        <th>Files</th>
                        <th>Created Date</th>
                        <th>Action </th>
                    </tr>
                    </thead>
                    <tbody>
                   @if(count($approve_lists) > 0)


                        @foreach($approve_lists as $val)
                            @if(!is_null($val->employees))
                                @php
                                    $hr_leve_controller = new \App\Http\Controllers\HrAllLeavesController();
                                    $level_1_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,1);
                                    $level_2_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,2);
                                    $level_3_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,3);
                                    $level_4_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,4);
                                    $level_5_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,5);
                                    $level_6_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,6);
                                    $level_7_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,7);
                                    $level_8_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,8);
                                    $level_9_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,9);
                                    $level_10_auth  = $hr_leve_controller->get_approval_authority($val->emp_id,10);
                                @endphp
                                    <tr title="{{$val->id}}">
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                        <td>{{isset($val->employees->emp_name) ? $val->employees->emp_name : '-'}}</td>
                                        <td>{{isset($val->reason) ? substr($val->reason,0,50)  : '-'}}
                                            <span class="btnreadmore_dataTb"> {{substr($val->reason,50)}}</span>
                                            <a href="javascript:;"  class="btnreadmoreTb">Read more</a>
                                        </td>

                                            @if(!empty($val->level1))
                                                <td>
                                                    @if ($level_1_auth == "Fatima") HR @else {{$level_1_auth}} @endif <br>

                                                    @if($val->level1 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level1 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level1 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level1_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            @if(!empty($val->level2))
                                                <td>
                                                    @if ($level_2_auth == "Fatima") HR @else {{$level_2_auth}} @endif <br>

                                                    @if($val->level2 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level2 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level2 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level2_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            @if(!empty($val->level3))
                                                <td>
                                                    @if ($level_3_auth == "Fatima") HR @else {{$level_3_auth}} @endif <br>

                                                    @if($val->level3 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level3 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level3 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level3_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            @if(!empty($val->level4))
                                                <td>
                                                    @if ($level_4_auth == "Fatima") HR @else {{$level_4_auth}} @endif <br>

                                                    @if($val->level4 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level4 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level4 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level4_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            @if(!empty($val->level5))
                                                <td>
                                                    @if ($level_5_auth == "Fatima") HR @else {{$level_5_auth}} @endif <br>

                                                    @if($val->level5 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level5 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level5 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level5_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            @if(!empty($val->level6))
                                                <td>
                                                    @if ($level_6_auth == "Fatima") HR @else {{$level_6_auth}} @endif <br>

                                                    @if($val->level6 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level6 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level6 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level6_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            @if(!empty($val->level7))
                                                <td>
                                                    @if ($level_7_auth == "Fatima") HR @else {{$level_7_auth}} @endif <br>

                                                    @if($val->level7 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level7 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level7 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level7_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            @if(!empty($val->level8))
                                                <td>
                                                    @if ($level_8_auth == "Fatima") HR @else {{$level_8_auth}} @endif <br>

                                                    @if($val->level8 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level8 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level8 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level8_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            @if(!empty($val->level9))
                                                <td>
                                                    @if ($level_9_auth == "Fatima") HR @else {{$level_9_auth}} @endif <br>

                                                    @if($val->level9 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level9 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level9 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level9_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            @if(!empty($val->level10))
                                                <td>
                                                    @if ($level_10_auth == "Fatima") HR @else {{$level_10_auth}} @endif <br>

                                                    @if($val->level10 == 'P')
                                                        <div class=" label label-table label-warning">Pending</div>
                                                    @elseif($val->level10 == 'A')
                                                        <div class=" label label-table label-success">Approved</div>
                                                    @elseif($val->level10 == 'R')
                                                        <div class=" label label-table label-danger">Reject</div>
                                                    @endif
                                                </td>
                                                <td>{{$val->level10_remarks}}</td>
                                                @else
                                                <td>----</td>
                                                <td>----</td>
                                            @endif

                                            <td>
                                            @if(!empty($val->attachment))

                                            <a href="{{asset('/public/resignations/document/'.$val->attachment)}}"
                                                target="_blank">{{$val->attachment}}</a><br>

                                            @else
                                                --
                                            @endif
                                        </td>
                                        <td>
                                           {{ \Carbon\Carbon::parse($val->created_at)->format('d-M-y H:i') }}
                                        </td>
                                        <td>
                                        <a href="{{route('clearance.hr.create')}}?uuid={{$val->emp_id}}" class="btn btn-success" >Open Clearance</a>
                                        </td>
                                    </tr>
                                {{-- @endif --}}
                            @endif
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="resign-modal" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"  aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{route('resign.update')}}" id="resign-form" method="POST">
                @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Resign Approval Form</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">

                        <div class="form-group">
                            <label for="recipient-name" class="control-label">Status:</label>
                            <select id="resign-status" name="resign_status" class="form-control custom-select required">
                                <option value="">Select Status</option>
                                <option value="A">Approve</option>
                                <option value="R">Reject</option>
                            </select>
                            <div id="status_error" class="d-none alert alert-danger py-1 mt-1"></div>
                        </div>
                        <div class="form-group">
                            <label for="resign-remarks" class="control-label">Remarks:</label>
                            <textarea class="form-control" id="resign-remarks" name="resign_remarks" maxlength="100"></textarea>
                        </div>

                        <div id="remarks_error" class="d-none alert alert-danger py-1 mt-1"></div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="resign_id" name="resign_id"/>
                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                    <button id="submit-resign" type="submit" class="btn waves-effect waves-light btn-success">Save changes</button>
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

        $(document).ready(function () {

            $('#resign-table').DataTable({
                responsive: true
            });
        });

    </script>

@endsection
