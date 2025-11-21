@extends('layout.main')
@section('title', 'All Employee Leaves')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    table thead {
        background: #00c282;
        color: #fff;
    }
</style>

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-b-0">
            <h4 class="card-title">@yield('title')</h4>
            <div class="tab-content">
                <div class="tab-pane active" id="home7" role="tabpanel">
                    <div class="p-20">

                        <form class="form pt-3" method="post" enctype="multipart/form-data"
                            action="{{ route('hod-all-emp-leaves') }}">
                            @CSRF
                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Employee ID</label>
                                        <select id="emp_id" name="emp_id" class="form-control custom-select select2"
                                            required>
                                            <option value="">Choose an Employee</option>
                                            @foreach ($emp as $row)
                                                <option value="{{ $row->emp_id }}">{{ $row->emp_name }} -
                                                    ( {{ $row->emp_id }} )
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div> <!-- Row -->

                            <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">@yield('title')</h4>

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
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if ($hod_all_leaves_level != '')

                            <?php
                            $hr_leve_controller = new \App\Http\Controllers\HrAllLeavesController();
                            ?>

                            @foreach ($hod_all_leaves_level as $key => $val)
                                <?php
                                $level_1_auth = $hr_leve_controller->get_approval_authority($val->emp_id, 1);
                                $level_2_auth = $hr_leve_controller->get_approval_authority($val->emp_id, 2);
                                $level_3_auth = $hr_leve_controller->get_approval_authority($val->emp_id, 3);
                                $level_4_auth = $hr_leve_controller->get_approval_authority($val->emp_id, 4);
                                $level_5_auth = $hr_leve_controller->get_approval_authority($val->emp_id, 5);
                                $emp_id = \Illuminate\Support\Facades\Auth::user();
                                ?>

                                <tr id="{{ $val->id }}" title="{{ $val->id }}">
                                    <td>{{ ++$key }}</td>
                                    <td>{{ isset($val->emp_id) ? $val->emp_id : '-' }}</td>
                                    <td>{{ isset($val->emp_name) ? $val->emp_name : '-' }}</td>
                                    <td>{{ isset($val->designation) ? $val->designation : '-' }}</td>
                                    <td>{{ isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-' }}
                                    </td>
                                    <td>{{ isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-' }}</td>
                                    <td>{{ isset($val->leave_name) ? $val->leave_name : '-' }}</td>
                                    <td>{{ isset($val->total_days) ? $val->total_days : '-' }}</td>
                                    <td>{{ isset($val->created_at) ? date('d-M-Y', strtotime($val->created_at)) : '-' }}
                                    </td>
                                    <td>{{ isset($val->reason) ? $val->reason : '-' }}</td>

                                    <td>
                                        @if ($level_1_auth != 'NA')
                                            @if ($level_1_auth == 'Fatima')
                                                HR
                                            @else
                                                {{ isset($level_1_auth) ? $level_1_auth : '-' }}
                                            @endif <br>

                                            @if ($val->level1 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level1 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{ date('d-M-Y', strtotime($val->level1_approval_date)) }})
                                            @elseif($val->level1 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{ isset($val->level1_remarks) ? $val->level1_remarks : '-' }}</td>

                                    <td>
                                        @if ($level_2_auth != 'NA')
                                            @if ($level_2_auth == 'Fatima')
                                                HR
                                            @else
                                                {{ isset($level_2_auth) ? $level_2_auth : '-' }}
                                            @endif <br>

                                            @if ($val->level2 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level2 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{ date('d-M-Y', strtotime($val->level2_approval_date)) }})
                                            @elseif($val->level2 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{ isset($val->level2_remarks) ? $val->level2_remarks : '-' }}</td>

                                    <td>
                                        @if ($level_3_auth != 'NA')
                                            @if ($level_3_auth == 'Fatima')
                                                HR
                                            @else
                                                {{ isset($level_3_auth) ? $level_3_auth : '-' }}
                                            @endif <br>

                                            @if ($val->level3 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level3 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{ date('d-M-Y', strtotime($val->level3_approval_date)) }})
                                            @elseif($val->level3 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{ isset($val->level3_remarks) ? $val->level3_remarks : '-' }}</td>

                                    <td>
                                        @if ($level_4_auth != 'NA')
                                            @if ($level_4_auth == 'Fatima')
                                                HR
                                            @else
                                                {{ isset($level_4_auth) ? $level_4_auth : '-' }}
                                            @endif <br>

                                            @if ($val->level4 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level4 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{ date('d-M-Y', strtotime($val->level4_approval_date)) }})
                                            @elseif($val->level4 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{ isset($val->level4_remarks) ? $val->level4_remarks : '-' }}</td>
                                    <td>
                                        @if ($level_5_auth != 'NA')
                                            @if ($level_5_auth == 'Fatima')
                                                HR
                                            @else
                                                {{ isset($level_5_auth) ? $level_5_auth : '-' }}
                                            @endif <br>

                                            @if ($val->level5 == 'P')
                                                <div class=" label label-table label-warning">Pending</div>
                                            @elseif($val->level5 == 'A')
                                                <div class=" label label-table label-success">Approved</div>
                                                <br>
                                                (on {{ date('d-M-Y', strtotime($val->level5_approval_date)) }})
                                            @elseif($val->level5 == 'R')
                                                <div class=" label label-table label-danger">Reject</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{ isset($val->level5_remarks) ? $val->level5_remarks : '-' }}</td>
                                    <td>
                                        <?php
                                if($val->od_files !=null){

                                ?>
                                        <a href="{{ url('/') }}/public/official_duty_document/{{ isset($val->od_files) ? $val->od_files : '-' }}"
                                            target="_blank">{{ $val->od_files }}</a><br>

                                        <?php
                                }else{

                                    echo '-';
                                }
                                ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn waves-effect waves-light btn-danger"
                                            onclick="deleteLeave({{ $val->id }});">Delete</button>
                                    </td>
                                </tr>
                            @endforeach

                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>



@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script>
        $('#myTable').DataTable({
            responsive: true,
            //scrollX: true
        });

        function deleteLeave(id) {
            var leaveId = id;
            var _token = $('meta[name="csrf-token"]').attr('content');

            //Ajax Request
            $.ajax({
                url: "{{ route('delete_emp_leave') }}",
                type: "POST",
                data: {
                    _token: _token,
                    leaveId: leaveId
                },
                success: function(data) {

                    $("#" + leaveId).hide();
                    $(".child").hide();

                }
            });
            //Ajax Request
        }
    </script>

@endsection
