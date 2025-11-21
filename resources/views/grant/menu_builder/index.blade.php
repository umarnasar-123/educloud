@extends('layout.main')
@section('title','Menu Builder List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Menu Builder List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">Menu Builder</li>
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
          <a href="{{ route('menu.builder.create')}}">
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
                      <th>Slug</th>
                      <th>Description</th>
                      <th>Action</th>

                  </tr>
              </thead>
                <tbody>
                @foreach($menu_data as $key => $menu)
                    <tr>
                        <td>{{++$key}}</td>
                        {{--                            <td>{{$val->emp_dept_code}}</td>--}}
                        <td>{{$menu->responsibility}}</td>
                        <th>{{$menu->slug}}</th>
                        <th>{{$menu->description}}</th>
                        <td class="text-center"><a href="/menu/builder/edit/{{$menu->page_no}}"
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

