@extends('layout.main')
@section('title','HOD Team List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HOD Team List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">HOD Team List</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HOD Team List</h4>
            <h6 class="card-subtitle">Data table example</h6>
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Emp ID</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Cell no</th>
                        <th>Official Email</th>
                        <th>Report To</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($hod_my_team as $key => $val)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$val->emp_id}}</td>
                            <td>{{$val->emp_name}}</td>
                            <td>{{$val->designation}}</td>
                            <td>{{$val->department_name}}</td>
                            <td>{{$val->cell_no}}</td>
                            <td>{{$val->official_email}}</td>
                            <td>{{$val->report_to}}</td>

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
    <script> $('#myTable').DataTable({
            responsive: true
        });</script>

@endsection
