@extends('layout.main')
@section('title',' Departments')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Departments</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"> Departments</li>
                </ol>
            </div>
        </div>
    </div>


    <!-- Basic example section start -->
    <section id="basic-examples">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <div style="text-align:justify;color:maroon;margin-top:-5px;">
                        This page is an administrative control page having Prohibited security attribute where Departments are defined.<br>
                        Departments are rare to define so other users must not have access to this page..
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">

                            <a href="{{ route('departments.create')}}" style=" float: right;">
                                <button type="button"
                                        class="btn btn-primary mr-1 mb-1 waves-effect waves-light pull-right">Create
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive m-t-40">
                                <table id="example23"
                                       class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Department Name</th>
                                        <th>Department Short Name</th>
                                        <th>Short Name</th>
                                        <th>Faculity</th>
                                        <th>Flag</th>
                                        <th>Action</th>

                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($departments as $val)
                                        <tr>
                                            <td>{{$val->department_id}}</td>
                                            <td>{{$val->department_name}}</td>
                                            <td>{{$val->department_short_name}}</td>
                                            <td>{{$val->faculty->faculty}}</td>
                                            <td>{{$val->enable_flag}}</td>
                                            <td></td>
                                            <td class="text-center"><a href="/departments/edit/{{$val->department_id}}"
                                                                       class="btn btn-sm btn-info">Edit</a>
                                            </td>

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

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->
    <script>

        $(document).ready(function () {


            $('#example23').DataTable({
                responsive: true,
                order:[[0,'Desc']],
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

        });



    </script>

@endsection

