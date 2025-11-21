@extends('layout.main')
@section('title','HR Notification List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">HR Notification List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">HR Notification List</li>
                    <a href="{{route('hr-notification-add')}}" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i>Add New Notification</a>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR Notification List</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped color-table warning-table">
                    <thead>
                    <tr>
                        <th>S.NO</th>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Date/Time</th>
                        <th>File</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($hr_noti_list as $key => $val)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$val->s_no}}</td>
                            <td>{{$val->title}}</td>
                            <td>{{$val->description}}</td>
                            <th>{{date('d M Y',strtotime($val->note_time))}}</th>
                            <td><a href="{{url('/')}}/public/notification_files/{{isset($val->ffile)?$val->ffile:'-'}}" target="_blank">{{$val->ffile}}</a></td>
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
                "displayLength": 25

            });
        });

    </script>
@endsection
