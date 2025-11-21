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
        <div class="card-body">
            <h4 class="card-title">HR All Leaves</h4>
            <h6 class="card-subtitle">Data table example</h6>
            <div class="table-responsive m-t-40">
                <table id="summarized_report_table" class="table table-bordered table-striped">
                    <thead>
                    <tr>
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
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js" type="text/javascript"></script>
    <!-- end - This is for export functionality only -->

    <script>
        $(document).ready(function () {

            var table = $('#summarized_report_table').DataTable({
                stateSave: true,
                bDestroy: true,
                processing: true,
                paging: false,
                serverSide: false,
                dom: "Blfrtip",
                buttons: [
                    {
                        text: 'csv',
                        extend: 'csvHtml5',
                    },
                    {
                        text: 'excel',
                        extend: 'excelHtml5',
                    },
                    {
                        text: 'pdf',
                        extend: 'pdfHtml5',
                    },
                    {
                        text: 'print',
                        extend: 'print',
                    },
                ],
                responsive: true,
                ajax: {
                    url: '/ums_hamdard/public/hr/all/emp/leaves/ajax',
                    data: function (d) {

                    }
                },
                columns: [
                    {data: 'emp_id', name: 'emp_id'},
                    {data: 'emp_name', name: 'emp_name'},
                    {data: 'designation', name: 'designation'},
                    {data: 'start_date', name: 'start_date'},
                    {data: 'end_date', name: 'end_date'},
                    {data: 'leave_name', name: 'leave_name'},
                    {data: 'total_days', name: 'total_days'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'reason', name: 'reason'},
                    {data: 'level1', name: 'level1'},
                    {data: 'level1_remarks', name: 'level1_remarks'},
                    {data: 'level2', name: 'level2'},
                    {data: 'level2_remarks', name: 'level2_remarks'},
                    {data: 'level3', name: 'level3'},
                    {data: 'level3_remarks', name: 'level3_remarks'},
                    {data: 'level4', name: 'level4'},
                    {data: 'level4_remarks', name: 'level4_remarks'},
                    {data: 'level5', name: 'level5'},
                    {data: 'level5_remarks', name: 'level5_remarks'},
                    {data: 'od_files', name: 'od_files'},

                ]
            });


        });

    </script>

@endsection
