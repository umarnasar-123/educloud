@extends('layout.main')
@section('title','Assign Role List')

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
                    <li class="breadcrumb-item">Assign Role List</li>
                </ol>
            </div>
        </div>
    </div>
  <!-- Basic example section start -->
<section >
  <div class="card">
    <div class="card-content">
      <div class="card-body">
          <div class="row">
              <div class="col-12 text-end">
                  <a href="{{ route('assign.role.create') }}">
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
                  <th>Emp Id</th>
                  <th>Name</th>
                  <th>Department</th>
                  <th>Designation</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Action</th>
              </tr>
              </thead>
              <tbody>
              @foreach($employees as $key => $employee)
                  <tr>
                      <td>{{++$key}}</td>
                      <td>{{$employee->emp_id}}</td>
                      <td>{{$employee->emp_name}}</td>
                      @if($employee->department)
                          <td>{{$employee->department->department_name}}</td>
                      @else
                          <td>Not Added</td>
                      @endif
                      @if($employee->designation)
                          <td>{{$employee->designation->designation}}</td>
                      @else
                          <td>Not Added</td>
                      @endif
                      <td>{{(!is_null($employee->roles_name))? $employee->roles_name : "Please Assign Role"}}</td>
                      <td>{{$employee->emp_status}}</td>
                      <td class="text-center"><a href="{{url('/assign/role/edit/'.$employee->emp_id)}}"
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

