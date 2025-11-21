@extends('layout.main')
@section('title', 'General Oric List')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    table tbody td {
        text-transform: capitalize;
    }
</style>

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">General Oric List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    {{--                    <li class="breadcrumb-item active">HR Blood Group List</li> --}}
                    {{--                    <a href="{{route('hr-settings-add-blood-grp')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Blood Group</a> --}}

                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">General Oric List</h4>
            <div class="table-responsive m-t-40">
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead class="bg-success text-white">
                        <tr>
                            <th>S.No</th>
                            <th>HURC No</th>
                            <th>Emp ID</th>
                            <th>Name</th>
                            <th>Designation</th>
                            {{-- <th>Department</th> --}}
                            {{-- <th>Faculty</th> --}}
                            {{-- <th>project</th> --}}
                            <th>Research Type</th>
                            {{-- <th>Publication/Project/Conference</th> --}}
                            {{-- <th>Venue Name</th> --}}
                            {{-- <th>Journal Name</th> --}}
                            {{-- <th>Type</th> --}}
                            {{-- <th>Fund Req</th> --}}
                            {{-- <th>Start Date</th> --}}
                            {{-- <th>End Date</th> --}}
                            {{-- <th>Summary</th> --}}
                            {{-- <th>Files</th> --}}
                            <th>Created At</th>
                            {{-- <th>HoD Status/DRC</th> --}}
                            {{-- <th>HoD/DRC Remarks</th> --}}
                            {{-- <th>HoD/DRC Approval Date</th> --}}
                            {{-- <th>Dean/FRC Status</th> --}}
                            {{-- <th>Dean/FRC Remarks</th> --}}
                            {{-- <th>Dean/FRC Approval Date</th> --}}
                            {{-- <th>Sub Committee-Level 3 Status</th> --}}
                            {{-- <th>Sub Committee-Level 3 Remarks</th> --}}
                            {{-- <th>Sub Committee-Level 3 Approval Date</th> --}}
                            {{-- <th>HURC-Level 4 Status</th> --}}
                            {{-- <th>HURC-Level 4 Remarks</th> --}}
                            {{-- <th>HURC-Level 4 Approval Date</th> --}}
                            {{-- <th>Action</th> --}}
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($summary_details as $key => $val)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ isset($val->hurc_no) ? $val->hurc_no : '-' }}</td>
                                <td><span class="badge badge-success">{{ $val->emp_id }}</span></td>
                                <td>{{ $val->emp_name }}</td>
                                <td>{{ $val->emp_desg }}</td>
                                {{-- <td>{{$val->emp_dept}}</td> --}}
                                {{-- <td>{{$val->faculty}}</td> --}}
                                {{-- <td>{{$val->project}}</td> --}}
                                <td>{{ $val->research_type }}</td>
                                {{-- <td>{{$val->title}}</td> --}}
                                {{-- <td>{{isset($val->venue) ? $val->venue : '-'}}</td> --}}
                                {{-- <td>{{$val->journal_name}}</td> --}}
                                {{-- <td>{{$val->type_character}}</td> --}}
                                {{--                            <td>{{$val->fund_req}}</td> --}}
                                {{--                            <td> --}}
                                {{--                                {{isset($val->start_date) ? date('d-M-Y', strtotime($val->start_date)) : '-'}} --}}
                                {{--                                    @if ($val->start_date == null) --}}
                                {{--                               - --}}
                                {{--                                @else --}}
                                {{--                                    {{date('d M Y',strtotime(explode(' ',$val->start_date)[0]))}} --}}
                                {{--                                @endif --}}
                                {{--                             </td> --}}
                                {{--                            <td>{{isset($val->end_date) ?  date('d M Y',strtotime(explode(' ',$val->end_date)[0])):'-'}}</td> --}}
                                {{--                            <td>{{$val->summary}}</td> --}}

                                {{--                            <td> --}}
                                {{--                                <?php--}}
                                                                                                                                                                                                                                {{--                                if($val->file_path!=null){--}}
                                                                                                                                                                                                                                {{--                                $file_name = json_decode($val->file_path);--}}
                                                                                                                                                                                                                                {{--                                ?> ?> ?> ?> ?> ?> ?> ?> --}}
                                {{--                                @foreach ($file_name as $key => $name) --}}

                                {{--                                    <a href="{{url('/')}}/public/oric_data/oric_proposal_submission/{{isset($name)?$name:'-'}}" --}}
                                {{--                                       target="_blank">{{$name}}</a><br> --}}
                                {{--                                @endforeach --}}
                                {{--                                <?php--}}
                                                                                                                                                                                                                                {{--                                }else{--}}
                                                                                                                                                                                                                                
                                                                                                                                                                                                                                {{--                                    echo '-';--}}
                                                                                                                                                                                                                                {{--                                }--}}
                                                                                                                                                                                                                                {{--                                ?> ?> ?> ?> ?> ?> ?> ?> --}}

                                {{--                            </td> --}}
                                <td>{{ date('d M Y', strtotime(explode(' ', $val->created_at)[0])) }}</td>

                                {{--                            <td> --}}
                                {{--                                @if ($val->level1 == 'P') --}}
                                {{--                                    <div class=" label label-table label-warning">Pending</div> --}}
                                {{--                                @elseif($val->level1=='A') --}}
                                {{--                                    <div class=" label label-table label-success">Approved</div> --}}
                                {{--                                @else --}}
                                {{--                                    <div class=" label label-table label-danger">Rejected</div> --}}
                                {{--                                @endif --}}

                                {{--                            </td> --}}
                                {{--                            <td>{{isset($val->level1_remarks)? $val->level1_remarks:'-'}}</td> --}}
                                {{--                            <td>{{isset($val->level1_approval_date) ?  date('d M Y',strtotime(explode(' ',$val->level1_approval_date)[0])):'-'}}</td> --}}

                                {{--                            <td> @if ($val->level2 == 'P') --}}
                                {{--                                    <div class=" label label-table label-warning">Pending</div> --}}
                                {{--                                @elseif($val->level2=='A') --}}
                                {{--                                    <div class=" label label-table label-success">Approved</div> --}}
                                {{--                                @else --}}
                                {{--                                    <div class=" label label-table label-danger">Rejected</div> --}}
                                {{--                                @endif</td> --}}
                                {{--                            <td>{{isset($val->level2_remarks) ? $val->level2_remarks:'-'}}</td> --}}
                                {{--                            <td>{{isset($val->level2_approval_date) ? date('d M Y',strtotime(explode(' ',$val->level2_approval_date)[0])):'-'}}</td> --}}

                                {{--                            <td> --}}

                                {{--                                @if ($val->level3 == 'P') --}}
                                {{--                                    <div class=" label label-table label-warning">Pending</div> --}}
                                {{--                                @elseif($val->level3=='A') --}}
                                {{--                                    <div class=" label label-table label-success">Approved</div> --}}
                                {{--                                @else --}}
                                {{--                                    <div class=" label label-table label-danger">Rejected</div> --}}
                                {{--                                @endif --}}
                                {{--                            </td> --}}
                                {{--                            <td>{{isset($val->level3_remarks) ? $val->level3_remarks:'-'}}</td> --}}
                                {{--                            <td>{{isset($val->level3_approval_date) ? date('d M Y',strtotime(explode(' ',$val->level3_approval_date)[0])):'-'}}</td> --}}

                                {{--                            <td> --}}
                                {{--                                @if ($val->level4 == 'P') --}}
                                {{--                                    <div class=" label label-table label-warning">Pending</div> --}}
                                {{--                                @elseif($val->level4=='A') --}}
                                {{--                                    <div class=" label label-table label-success">Approved</div> --}}
                                {{--                                @else --}}
                                {{--                                    <div class=" label label-table label-danger">Rejected</div> --}}
                                {{--                                @endif --}}
                                {{--                            </td> --}}
                                {{--                            <td>{{isset($val->level4_remarks)?$val->level4_remarks:'-'}}</td> --}}
                                {{--                            <td>{{isset($val->level4_approval_date) ? date('d M Y',strtotime(explode(' ',$val->level4_approval_date)[0])):'-'}}</td> --}}

                                {{--                            --}}{{--                            <td><a href="{{route('hr-settings-edit-blood')}}?id={{$val->blood_group_id}}" --}}
                                {{--                            --}}{{--                                   class="btn btn-sm btn-info">Update</a></td> --}}
                                {{--                            @if ($val->level2 == 'P') --}}
                                {{--                                <td><a href="{{url('/oric/edit'.'/'.$val->id)}}" class="btn btn-primary">Edit</a></td> --}}
                                {{--                            @else --}}
                                {{--                                <td><div class=" label label-table label-success">level 2 Approved Edit Not Allow </div></td> --}}
                                {{--                            @endif --}}
                                <td>
                                    <a class="btn btn-clr"
                                        href="{{ url('/oric/all/submissions/details/view/' . base64_encode($val->id)) . '/' . base64_encode($val->research_type) . '/' . base64_encode($val->emp_id) }}">View</a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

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
    <script>
        $(document).ready(function() {
            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'asc']
                ],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

@endsection
