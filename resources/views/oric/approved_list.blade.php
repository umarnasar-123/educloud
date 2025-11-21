@extends('layout.main')
@section('title','Approved List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Approved List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Approved List</li>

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
            <h4 class="card-title">Approved List Level 2</h4>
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
                        <th>Research Type</th>
                        <th>Title</th>
                        <th>Venue Name</th>
                        <th>Journal Name</th>
                        <th>Type</th>
                        <th>Fund Request</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Summary</th>
                        <th>Attachment</th>
                        <th>View</th>
                    </tr>
                    </thead>
                    <tbody>

                    @foreach($approved_level_2 as $key => $val)

                        <tr title="{{$val->id}}">
                            <td>{{++$key}}</td>
                            <td>{{isset($val->hurc_no) ? $val->hurc_no : '-'}}</td>
                            <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                            <td>{{isset($val->emp_name) ? $val->emp_name : '-'}}</td>
                            <td>{{isset($val->emp_desg) ? $val->emp_desg : '-'}}</td>
                            <td>{{isset($val->emp_dept) ? $val->emp_dept : '-'}}</td>
                            <td>{{isset($val->faculty) ? $val->faculty : '-'}}</td>
                            <td>{{isset($val->project) ? $val->project : '-'}}</td>
                            <td><div class=" label label-table label-success">{{isset($val->research_type) ? $val->research_type : '-'}}</div></td>
                            <td>{{isset($val->title) ? $val->title : '-'}}</td>
                            <td>{{isset($val->venue) ? $val->venue : '-'}}</td>
                            <td>{{isset($val->journal_name) ? $val->journal_name : '-'}}</td>
                            <td>{{isset($val->type_character) ? $val->type_character : '-'}}</td>
                            <td> <div class=" label label-table label-warning">{{isset($val->fund_req) ? $val->fund_req : '-'}}</div></td>
                            <td>{{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}}</td>
                            <td>{{isset($val->end_date) ? date('d-M-Y', strtotime($val->end_date)) : '-'}}</td>
                            <td>{{isset($val->summary) ? $val->summary : '-'}}</td>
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
                            <td><a href="{{url('/oric/all/submissions/details/view/'.base64_encode($val->id).'/'.base64_encode($val->research_type))}}">View</a></td>


                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

{{--    <!-- Modal -->--}}
{{--    <div id="responsive-modal" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">--}}
{{--        <div class="modal-dialog">--}}
{{--            <form action="{{route("oric-approval-status-update")}}" method="post">--}}
{{--                @csrf--}}
{{--                <input type="hidden" name="emp_id" value="1005211">--}}
{{--                <input type="hidden" name="id"  id="approval_id" value="1005152">--}}
{{--                <div class="modal-content">--}}
{{--                    <div class="modal-header">--}}
{{--                        <h4 class="modal-title">Approval Form</h4>--}}
{{--                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>--}}
{{--                    </div>--}}
{{--                    <div class="modal-body">--}}

{{--                        <div class="form-group">--}}
{{--                            <label for="recipient-name" class="control-label">Leave Status:</label>--}}
{{--                            <select id="status" name="status" class="form-control custom-select required">--}}
{{--                                <option value="A">Approve</option>--}}
{{--                                <option value="R">Reject</option>--}}
{{--                            </select>--}}
{{--                            <div id="leaveMsg" style="color: #ff0033;"></div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="message-text" id="" class="control-label">Remarks:</label>--}}
{{--                            <textarea class="form-control" id="remarks" name="remarks"></textarea>--}}
{{--                        </div>--}}

{{--                        <div id="errorMsg"></div>--}}
{{--                    </div>--}}
{{--                    <div class="modal-footer">--}}
{{--                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>--}}
{{--                        <button id="AddLeave" type="submit" class="btn waves-effect waves-light btn-success">Save changes</button>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </form>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <!-- Modal -->--}}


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
