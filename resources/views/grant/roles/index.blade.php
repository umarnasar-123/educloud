@extends('layout.main')
@section('title','List Role')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">ACL Role List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">ACL Role </li>

                </ol>
            </div>
        </div>
    </div>

    <!-- // Basic multiple Column Form section start -->
    <section id="multiple-column-form">
        <div class="row match-height">
            <div class="col-12">
                <div class="card">


                    <div class="card-content">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-end">
                                    <a href="{{ route('role.create') }}">
                                        <button type="button"
                                                class="btn btn-primary mr-1 mb-1 waves-effect waves-light pull-right">Create <i data-feather='plus'></i> </button>
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive m-t-40">
              <table id="myTable" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Created</th>
                                    <th>Updated</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($roles as $key => $role)
                                    <tr>
                                        <td>{{++$key}}</td>
                                        {{--                            <td>{{$val->emp_dept_code}}</td>--}}
                                        <td>{{$role->name}}</td>
                                        <th>{{$role->created_at}}</th>
                                        <th>{{$role->updated_at}}</th>
                                        <td class="text-center"><a href="{{url('/role/edit/'.$role->id)}}"
                                                                   class="btn btn-sm btn-info">Edit</a></td>

                                    </tr>
                                @endforeach
                                </tbody>
                             </table>
          </div>
      </div>
    </div>
  </div>
</section>

<!-- // Basic example section end -->

@endsection

@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script> $('#myTable').DataTable({
            responsive: true
        });</script>

@endsection

