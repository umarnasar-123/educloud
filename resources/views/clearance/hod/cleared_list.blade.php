@extends('layout.main')
@section('title','Cleared List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Clearance {{ $status }} List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('clearance.hod.list')}}">Clearance List</a></li>
                    <li class="breadcrumb-item active">Clearance {{ $status }} List</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        <div class="card-body">
            <h4 class="card-title">Clearance {{ $status }} List</h4>
            <div class="table-responsive m-t-40">
                <table id="cleared-table" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Emp ID</th>
                        <th>Emp Name</th>
                        <th>Emp Department</th>
                        <th>Emp Designation</th>
                        <th>Approved Date</th>
                    </tr>
                    </thead>
                    <tbody>
                   @if(count($cleared_list) > 0)

                        @foreach($cleared_list as $val)
                            <tr title="{{$val->id}}">
                                <td>{{$loop->iteration}}</td>
                                <td>{{isset($val->emp_id) ? $val->emp_id : '-'}}</td>
                                <td>{{isset($val->employees->emp_name) ? $val->employees->emp_name : '-'}}</td>
                                <td>{{isset($val->employees->department) ? $val->employees->department->department_name : '-'}}</td>
                                <td>{{isset($val->employees->designation->designation) ? $val->employees->designation->designation : '-'}}</td>
                                <td>{{\Carbon\Carbon::parse($val->updated_at)->format('d-M-Y')}}</td>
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

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script>

        $(document).ready(function () {

            $('#cleared-table').DataTable({
                responsive: true
            });


        });

    </script>

@endsection
