@extends('layout.main')
@section('title','Resigned List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Resigned List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Resigned List</li>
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
                <h4 class="card-title">Resigned List</h4>
                <div class="dsss">
                    <a class="btn btn-light border-success mx-2" href="{{ route('resign.hod.approved') }}?status=A">Approved Resign List</a>
                    <a class="btn btn-light border-danger" href="{{ route('resign.hod.approved') }}?status=R">Rejected Resign List</a>
                </div>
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
                        <th>Files</th>
                        <th>Approve / Reject</th>
                    </tr>
                    </thead>
                    <tbody>
                   @if(count($resign_level) > 0)
                        @foreach($resign_level as $val)
                            @php
                                $hr_leve_controller = new \App\Http\Controllers\HrAllLeavesController();
                                $level_1_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,1);
                                $level_2_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,2);
                                $level_3_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,3);
                                $level_4_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,4);
                                $level_5_auth   = $hr_leve_controller->get_approval_authority($val->emp_id,5);
                            @endphp
                            <tr title="{{$val->id}}">
                                <td>{{$loop->iteration}}</td>
                                <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                                <td>{{isset($val->reason) ? substr($val->reason,0,50)  : '-'}}
                                    <span class="btnreadmore_dataTb"> {{substr($val->reason,50)}}</span>
                                    <a href="javascript:;"  class="btnreadmoreTb">Read more</a>
                                </td>
                                <td>
                                    @if( $level_1_auth != "NA")
                                        @if ($level_1_auth == "Fatima") HR @else {{isset($level_1_auth) ? $level_1_auth : '-'}} @endif <br>

                                            @if($val->level1 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level1 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                            @elseif($val->level1 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>{{isset($val->level1_remarks) ? $val->level1_remarks : '-'}}</td>
                                @if($level_1_auth == auth()->user()->emp_name)
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        @if(!empty($val->attachment))

                                        <a href="{{asset('/public/resignations/document/'.$val->attachment)}}"
                                            target="_blank">{{$val->attachment}}</a><br>
                                        @else
                                            --
                                        @endif
                                    </td>
                                    <td>
                                        <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-action waves-effect waves-light btn-success model_img img-responsive" data-resign-id="{{$val->id}}">Action</button>
                                    </td>
                                    @continue
                                @endif
                                <td>
                                    @if( $level_2_auth != "NA")
                                        @if ($level_2_auth == "Fatima") HR @else {{isset($level_2_auth) ? $level_2_auth : '-'}} @endif <br>
                                            @if($val->level2 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level2 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                            @elseif($val->level2 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>{{isset($val->level2_remarks) ? $val->level2_remarks : '-'}}</td>
                                @if($level_2_auth == auth()->user()->emp_name)
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        @if(!empty($val->attachment))

                                        <a href="{{asset('/public/resignations/document/'.$val->attachment)}}"
                                        target="_blank">{{$val->attachment}}</a><br>

                                        @else
                                            --
                                        @endif
                                    </td>
                                    <td>
                                        <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-action waves-effect waves-light btn-success model_img img-responsive" data-resign-id="{{$val->id}}">Action</button>
                                    </td>
                                    @continue
                                @endif
                                <td>
                                    @if( $level_3_auth != "NA")
                                        @if ($level_3_auth == "Fatima") HR @else {{isset($level_3_auth) ? $level_3_auth : '-'}} @endif <br>

                                            @if($val->level3 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level3 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                            @elseif($val->level3 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif

                                    @endif
                                </td>
                                <td>{{isset($val->level3_remarks) ? $val->level3_remarks : '-'}}</td>
                                @if($level_3_auth == auth()->user()->emp_name)
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        @if(!empty($val->attachment))

                                        <a href="{{asset('/public/resignations/document/'.$val->attachment)}}"
                                        target="_blank">{{$val->attachment}}</a><br>

                                        @else
                                            --
                                        @endif
                                    </td>
                                    <td>
                                        <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-action waves-effect waves-light btn-success model_img img-responsive" data-resign-id="{{$val->id}}">Action</button>
                                    </td>
                                    @continue
                                @endif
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
                                    @if( $level_5_auth != "NA")
                                        @if ($level_5_auth == "Fatima") HR @else {{isset($level_5_auth) ? $level_5_auth : '-'}} @endif <br>

                                            @if($val->level5 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level5 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                            @elseif($val->level5 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                    @endif
                                </td>
                                <td>{{isset($val->level5_remarks) ? $val->level5_remarks : '-'}}</td>

                                <td>
                                    @if(!empty($val->attachment))

                                    <a href="{{asset('/public/resignations/document/'.$val->attachment)}}"
                                    target="_blank">{{$val->attachment}}</a><br>

                                    @else
                                        --
                                    @endif
                                </td>
                                <td>
                                    <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-action waves-effect waves-light btn-success model_img img-responsive" data-resign-id="{{$val->id}}">Action</button>
                                </td>
                            </tr>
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

            $(document).on('click','.btn-action', function (e) {

                e.preventDefault();
                $('#resign-modal').modal('show');
                $('#resign_id').val($(this).data('resign-id'));
            });

            $(document).on('click','#submit-resign', function (e) {

                e.preventDefault();
                let status = $('#resign-status').val(),
                    remarks = $('#resign-remarks').val(),
                    resign_id = $('#resign_id').val();

                if(status == ''){

                    $('#status_error').text('Please select resignation status');
                    $('#status_error').removeClass('d-none');
                }
                else if(remarks == ''){

                    $('#remarks_error').text('Please write your remarks');
                    $('#remarks_error').removeClass('d-none');

                }else{

                    $('#status_error').addClass('d-none');
                    $('#remarks_error').addClass('d-none');

                    $('#resign-form').submit();
                }

            });


        });

    </script>

@endsection
