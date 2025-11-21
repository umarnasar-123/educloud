@extends('layout.main')
@section('title','Headline List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Headline List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Headline List</li>
                    <a href="{{route('hr-headline-add')}}" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i>Add New Headline</a>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Headline List</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped color-table warning-table">
                    <thead>
                    <tr>
                        <th>S.NO</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Created By</th>
                        <th>Updated At</th>
                        <th>Updated By</th>
                        <th>Action</th>
                        <th>Edit</th>



                    </tr>
                    </thead>
                    <tbody>
                    @foreach($headline_list as $key => $val)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$val->description}}</td>
                            <td>
                                @if($val->status=='Y')
                                    <div class="label label-table label-success">Active </div>
                                @else
                                    <div class="label label-table label-danger">Not Active </div>
                                @endif
                            </td>
                            <td>{{date('d M Y',strtotime($val->created_at))}}</td>
                            <th>{{$val->created_by}}</th>
                            <td>{{isset($val->updated_at)? date('d M Y',strtotime($val->updated_at)):"-"}}</td>
                            <td>{{$val->updated_by}}</td>
                            <td>


                                @if($val->status=='Y')
                                    <a href="{{route('hr-headline-not-active')}}?id={{$val->s_no}}"  onclick="return confirm('Are you sure to Not Approve?')" class="label label-table label-danger">Not Approve</a>
                            @else
                                <a href="{{route('hr-headline-active')}}?id={{$val->s_no}}"  onclick="return confirm('Are you sure to Approve?')" class="label label-table label-success">Approve</a>
                                @endif


                            </td>
                            <td class="text-center"><a href="?id={{$val->s_no}}"
                                                       class="btn btn-sm btn-info">Edit</a></td>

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
