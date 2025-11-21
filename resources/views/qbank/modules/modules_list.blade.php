@extends('layout.main')
@section('title','Module Management')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Modules List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item active">Modules List</li>
                                        <a href="{{route('modules-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Create New Module</a>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
{{--            <ol style="text-justify: auto;font-weight: 600;color: #800000">--}}
{{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li>--}}
{{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li>--}}
{{--            </ol>--}}
{{--            <h4 class="card-title">Courses List</h4>--}}
            <div class="table-responsive">
                <table id="example23"
                       class="display nowrap table table-hover table-striped table-bordered"
                       cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Faculty</th>
                        <th>Program</th>
                        <th>Module Name</th>
                        <th>Module Short Name</th>
                        <th>Total Questions</th>
                        <th>Year</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($modules as $key => $item)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$item->faculty_short_name}}</td>
                            <td>{{$item->program_short_name}}</td>
                            <td>{{$item->module_name}}</td>
                            <td>{{$item->module_short_name}}</td>
                            <td>{{$item->max_questions}}</td>
                            <td>{{$item->year}}</td>
                            <td>{{date('d-M-Y', strtotime($item->created_at))}}</td>
                            <td>{{($item->status ==1 ? 'Active' : ($item->status ==0 ? 'Deactive' : ''))}}</td>
                            <td>
                                <a class="btn btn-primary btn-sm" href="{{route('modules-edit', $item->id)}}">Edit</a>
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

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>


            <!-- start - This is for export functionality only -->
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>--}}
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>--}}
        {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>--}}
        {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>--}}
        {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>--}}
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>--}}
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>--}}
    <script>
        $(document).ready(function() {

            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

@endsection
