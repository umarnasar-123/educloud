@extends('layout.main')
@section('title','Permissions List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">ACL Permissions List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">Permissions</li>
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

          <a href="{{ route('permission.create')}}">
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
                      <th>Menu</th>
                      <th>Created At</th>
                      <th>Action</th>

                  </tr>
              </thead>
                <tbody>
                @foreach($permissions as $key => $permission)
                    <?php
                    try {
                        ?>
                    <tr>
                        <td>{{++$key}}</td>
                        <td>{{$permission->name}}</td>
                        <td>
                        @if($permission->module )
                            {{$permission->module->responsibility}}
                        @endif
                        </td>
                        <th>{{$permission->created_at}}</th>
                        <td class="text-center"><a href="/permissions/edit/{{$permission->id}}"
                                                   class="btn btn-sm btn-info">Edit</a></td>

                    </tr>
                    <?php
                    }catch (Throwable $exception){
                        dd($permission,$exception);
                    }
                    ?>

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

