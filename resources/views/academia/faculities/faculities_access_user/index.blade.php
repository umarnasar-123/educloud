@extends('layout.main')
@section('title','Assign Faculties to users List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Assign Faculties to users List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">Assign Faculties to users</li>
                </ol>
            </div>
        </div>
    </div>

<!-- Basic example section start -->
<section id="basic-examples">
  <div class="card">
    <div class="card-content">
      <div class="card-body">

        <div class="row">
          <div class="col-12 text-end">
          <a href="{{ route('faculities.access_to_users.create')}}">
            <button type="button"  class="btn btn-primary mr-1 mb-1 waves-effect waves-light pull-right">Create</button>
            </a>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
             <div class="table-responsive m-t-40">
              <table id="myTable" class="table table-bordered table-striped">
              <thead>
                  <tr>
                      <th>Id</th>
                      <th>Name</th>
                      <th>Designation</th>
                      <th>Project</th>
                      <th>Faculities</th>
                      <th>No of Faculties</th>

                  </tr>
              </thead>
                <tbody>
                    @foreach($faculities_assigned_to_users as $faculities_assigned_to_user)
                    <tr>
                        <td>{{$faculities_assigned_to_user->emp_id}}</td>
                        <td>{{$faculities_assigned_to_user->emp_name}}</td>
                        <td>{{$faculities_assigned_to_user->designation}}</td>
                        <td>{{$faculities_assigned_to_user->project}}</td>
                        <td>{{$faculities_assigned_to_user->faculties}}</td>
                        <td>{{$faculities_assigned_to_user->no_of_faculties}}</td>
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
            responsive: true,
            order:[[0,'Desc']],
        });</script>

@endsection

