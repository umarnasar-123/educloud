@extends('layout.main')
@section('title','Course Request Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Course Request Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Course Request Listing</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

        <div class="card">

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive m-t-40">
                    <table id="example23"
                        class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>SNO</th>
                                <th>Emp ID</th>
                                <th>Emp Name</th>
                                <th>Course Title</th>
                                <th>Course ID</th>
                                <th>Offer No</th>
                                <th>Per HR Rate</th>
                                <th>Created At</th>
                                <th>Level 1</th>
                                <th>Level 1 Status</th>
                                <th>Level 2</th>
                                <th>Level 2 Status</th>
                                <th>Level 3</th>
                                <th>Level 3 Status</th>
                                <th>Level 4</th>
                                <th>Level 4 Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ( $user_request as $key => $row )

                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$row->emp_id}}</td>
                                <td>{{$row->name}}</td>
                                <td>{{$row->course_name}}</td>
                                <td>{{$row->course_id}}</td>
                                <td>{{$row->offer_no}}</td>
                                <td>{{$row->per_hr_rate}}</td>
                                <td>{{date('d M, Y', strtotime($row->created_at))}}</td>
                                <td title="{{$row->level1_emp_id}}">
                                    @php
                                    $approval_name = DB::table('employees')->select('emp_name')->where('emp_id',$row->level1_emp_id)->first();
                                    @endphp
                                    {{ $approval_name->emp_name }}
                                </td>
                                <td>
                                    @if($row->level1_status == 'Pending')
                                        <span class="badge badge-warning">{{$row->level1_status}}</span>
                                    @elseif($row->level1_status == 'Approved')
                                        <span class="badge badge-success">{{$row->level1_status}}</span>
                                    @elseif($row->level1_status == 'Rejected')
                                        <span class="badge badge-danger">{{$row->level1_status}}</span>
                                    @endif
                                </td>
                                <td title="{{$row->level2_emp_id}}">
                                    @php
                                        $approval_name = DB::table('employees')->select('emp_name')->where('emp_id',$row->level2_emp_id)->first();
                                    @endphp
                                    @if($approval_name != null ){{ $approval_name->emp_name }}@endif
                                </td>
                                <td>
                                    @if($row->level2_status == 'Pending')
                                        <span class="badge badge-warning">{{$row->level2_status}}</span>
                                    @elseif($row->level2_status == 'Approved')
                                        <span class="badge badge-success">{{$row->level2_status}}</span>
                                    @elseif($row->level2_status == 'Rejected')
                                        <span class="badge badge-danger">{{$row->level2_status}}</span>
                                    @endif
                                </td>
                                <td title="{{$row->level3_emp_id}}">
                                    @php
                                        $approval_name = DB::table('employees')->select('emp_name')->where('emp_id',$row->level3_emp_id)->first();
                                    @endphp
                                    @if($approval_name != null ){{ $approval_name->emp_name }}@endif
                                </td>
                                <td>
                                    @if($row->level3_status == 'Pending')
                                        <span class="badge badge-warning">{{$row->level3_status}}</span>
                                    @elseif($row->level3_status == 'Approved')
                                        <span class="badge badge-success">{{$row->level3_status}}</span>
                                    @elseif($row->level3_status == 'Rejected')
                                        <span class="badge badge-danger">{{$row->level3_status}}</span>
                                    @endif
                                </td>
                                <td title="{{$row->level4_emp_id}}">
                                    @php
                                        $approval_name = DB::table('employees')->select('emp_name')->where('emp_id',$row->level4_emp_id)->first();
                                    @endphp
                                    @if($approval_name != null ){{ $approval_name->emp_name }}@endif
                                </td>
                                <td>
                                    @if($row->level4_status == 'Pending')
                                        <span class="badge badge-warning">{{$row->level4_status}}</span>
                                    @elseif($row->level4_status == 'Approved')
                                        <span class="badge badge-success">{{$row->level4_status}}</span>
                                    @elseif($row->level4_status == 'Rejected')
                                        <span class="badge badge-danger">{{$row->level4_status}}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($row->level1_status=='Pending')
                                        <button class="btn btn-primary btn-sm data-modal"
                                                data-toggle="modal"
                                                data-rowid="{{$row->id}}"
                                                data-level1_id="{{$row->level1_emp_id}}"
                                                data-rate="{{$row->per_hr_rate}}"
                                                id="data_row_id"
                                                onclick="courseApproval('{{$row->id}}','{{$row->level1_emp_id}}','{{$row->per_hr_rate}}')"
                                                data-target="#responsive-modal-1">Edit</button>

                                    @endif
                                        @if($row->level2_status=='Pending')
                                            <button class="btn btn-primary btn-sm data-modal"
                                                    data-toggle="modal"
                                                    data-rowid="{{$row->id}}"
                                                    data-level2_id="{{$row->level2_emp_id}}"
                                                    data-rate="{{$row->per_hr_rate}}"
                                                    id="data_row_id"
                                                    onclick="courseApproval('{{$row->id}}','{{$row->level2_emp_id}}','{{$row->per_hr_rate}}')"
                                                    data-target="#responsive-modal-1">Edit</button>

                                        @endif
                                        @if($row->level3_status=='Pending')
                                            <button class="btn btn-primary btn-sm data-modal"
                                                    data-toggle="modal"
                                                    data-rowid="{{$row->id}}"
                                                    data-level3_id="{{$row->level3_emp_id}}"
                                                    data-rate="{{$row->per_hr_rate}}"
                                                    id="data_row_id"
                                                    onclick="courseApproval('{{$row->id}}','{{$row->level3_emp_id}}','{{$row->per_hr_rate}}')"
                                                    data-target="#responsive-modal-1">Edit</button>

                                        @endif
                                        @if($row->level4_status=='Pending')
                                            <button class="btn btn-primary btn-sm data-modal"
                                                    data-toggle="modal"
                                                    data-rowid="{{$row->id}}"
                                                    data-level4_id="{{$row->level4_emp_id}}"
                                                    data-rate="{{$row->per_hr_rate}}"
                                                    id="data_row_id"
                                                    onclick="courseApproval('{{$row->id}}','{{$row->level4_emp_id}}','{{$row->per_hr_rate}}')"
                                                    data-target="#responsive-modal-1">Edit</button>

                                        @endif
                                        @if($row->level4_status=='Approved')
                                            <button class="btn btn-primary btn-sm"
                                                    data-rowid="{{$row->id}}"
                                                    data-level4_id="{{$row->level4_emp_id}}"
                                                    data-rate="{{$row->per_hr_rate}}"
                                                    id="">View</button>
                                        @endif

                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

        </div>




        </div>

    </div>



    <!-- Modal -->
    <div id="responsive-modal-1" class="modal" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('emp-course-req-approval-post') }}" method="post">
                @csrf
                <input type="text" name="id" id="modal_row_id" >
                <input type="text" name="approval_id" id="approval_id" >
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Course Approval Form</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="recipient-name" class="control-label">Course Status:</label>
                            <select id="course_status" name="course_status" class="form-control custom-select required">
                                <option value="">--- Choose ---</option>
                                <option value="Approved">Approve</option>
                                <option value="Rejected">Reject</option>
                            </select>
                            <div id="leaveMsg" style="color: #ff0033;"></div>
                        </div>
                        <div class="form-group">
                            <label for="message-text" id="" class="control-label">Per HR Rate:</label>
                            <input class="form-control" id="perHrRate" name="per_hr_rate" maxlength="50">
                        </div>

                        <div class="form-group">
                            <label for="message-text" class="control-label">Further Approval (if any):</label>
                            <select id="further_id" name="further_id" class="form-control custom-select select2" >
                                <option value="">Choose Employee</option>
                                @foreach ( $employees as $e )
                                    <option value="{{ $e->emp_name }} - {{ $e->emp_id }}">{{ $e->emp_name }} - {{ $e->emp_id }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="errorMsg"></div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                        <button id="AddCourseApproval" type="submit" class="btn waves-effect waves-light btn-success">Save changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal -->


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');


        });


        function courseApproval(rowid,level1_emp_id,rate){
             $("#modal_row_id").val(rowid);
             $("#perHrRate").val(rate);
             $("#approval_id").val(level1_emp_id);
        }




    </script>
@endsection
