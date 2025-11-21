@extends('layout.main')
@section('title','All Department')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">All Department</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">All Department</li>
{{--                    <a href="{{route('add-feedback')}}" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i>Add Feedback</a>--}}

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">All Department</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped color-table warning-table">
                    <thead>
                    <tr>
                        <th>S.NO</th>
{{--                        <th>Emp Department Code</th>--}}
                        <th>Department Name</th>
                        <th>Department Short Name</th>
                        <th>Onboard Employees</th>
                        <th>View</th>


                    </tr>
                    </thead>
                    <tbody>
                    @foreach($hr_all_dept_list as $key => $val)
                        <tr>
                            <td>{{++$key}}</td>
{{--                            <td>{{$val->emp_dept_code}}</td>--}}
                            <td>{{$val->department_name}}</td>
                            <td>{{$val->department_short_name}}</td>
                            <th>{{$val->emp_count}}</th>
                            <td class="text-center"><a href="{{route('hr-dept-all-emp')}}?id={{base64_encode($val->department_id)}}"
                                                       class="btn btn-sm btn-info">View</a></td>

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

    <script>
        $(function () {
            $('#myTable').DataTable();
            var table = $('#example').DataTable({
                "columnDefs": [{
                    "visible": false,
                    "targets": 2
                }],
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
                "drawCallback": function (settings) {
                    var api = this.api();
                    var rows = api.rows({
                        page: 'current'
                    }).nodes();
                    var last = null;
                    api.column(2, {
                        page: 'current'
                    }).data().each(function (group, i) {
                        if (last !== group) {
                            $(rows).eq(i).before('<tr class="group"><td colspan="5">' + group + '</td></tr>');
                            last = group;
                        }
                    });
                }
            });
        });

    </script>
@endsection
