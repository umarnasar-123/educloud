@extends('layout.main')
@section('title',' Faculties Institutes')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Faculties Institutes</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">Faculties Institutes</li>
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
                        This page is an administrative control page having Prohibited security attribute where Faculties Institutes are defined.<br>
                        Faculties Institutes are rare to define so other users must not have access to this page..
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">

                            <a href="{{ route('institute.create')}}" style=" float: right;">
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
                                        <th>S.No</th>
                                        <th>Institute Name</th>
                                        <th>Institute Short Name</th>
                                        <th>Institute Short Code</th>
                                        <th>Faculty</th>
                                        <th>Institute Category</th>
                                        <th>Enable Flag</th>
                                        <th>Action</th>

                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($faculty_institutes as $val)
                                        <tr>
                                            <td>{{$val->institute_id}}</td>
                                            <td>{{$val->institute_name}}</td>
                                            <td>{{$val->institute_short_name}}</td>
                                            <td>{{$val->institute_short_code}}</td>
                                            <td>{{$val->faculty->faculty_short_name}}</td>
                                            <td>{{$val->institute_category}}</td>
                                            <td>{{$val->enable_flag}}</td>
                                            <td class="text-center"><a href="/institute/edit/{{$val->institute_id}}"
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

