@extends('layout.main')
@section('title','Vaccine Status Employees')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Vaccine Status Employees</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    @if (session()->has('super_admin'))
                        <li class="breadcrumb-item"><a href="{{route('super-admin-dashboard')}}">Dashboard</a></li>
                    @else
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    @endif
                    <li class="breadcrumb-item active">Vaccine Status Employees</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Vaccine Status Employees</h4>
                <h6 class="card-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
                <div class="table-responsive m-t-40">
                    <table id="example23"
                           class="display nowrap table table-hover table-striped table-bordered"
                           cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Emp ID</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Grade</th>
                            <th>Designation</th>
                            <th>Department</th>
                            <th>Cell no</th>
                            <th>CNIC</th>
                            <th>VACCINE STATUS</th>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <th>S.NO</th>
                            <th>Emp ID</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Grade</th>
                            <th>Designation</th>
                            <th>Department</th>
                            <th>Cell no</th>
                            <th>CNIC</th>
                            <th>VACCINE STATUS</th>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($vaccine_status_details as $key => $val)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$val->emp_id}}</td>
                                <td>{{$val->emp_name}}</td>
                                <td>{{$val->gender}}</td>
                                <td>{{$val->grade}}</td>
                                <td>{{$val->designation}}</td>
                                <td>{{$val->department}}</td>
                                <td>{{$val->cell_no}}</td>
                                <td>{{$val->nic}}</td>
                                <td>{{$val->vaccine}}</td>
                                {{--                                <td>{{date('d M Y',strtotime($val->left_date))}}</td>--}}
                                {{--                                <td>{{$val->reason}}</td>--}}

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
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
        $(function () {
            $('#myTable').DataTable({
                responsive: true
            });
            $('#example23').DataTable({
                responsive: true,
                dom: 'lrtip',
                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],

                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        });

    </script>
@endsection
