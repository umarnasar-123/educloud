@extends('layout.main')
@section('title',' Projects / Campuses List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor"> Projects / Campuses List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"> Projects / Campuses</li>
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
                        This page is an administrative control page having Prohibited security attribute where Projects
                        / Campuses are defined.<br>
                        Users access to different data is strongly integrated with projects. Projects are rarely defined
                        so other users must not have access to this page.
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">

                            <a href="{{ route('campus.defination.create')}}" style=" float: right;">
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
                                       class="display nowrap table table-hover table-striped table-bordered table-responsive"
                                       cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Project</th>
                                        <th>Project Short Code</th>
                                        <th>Project Short Name</th>
                                        <th>Regular Employees</th>
                                        <th>Visiting Employees</th>
                                        <th>Active Students</th>
                                        <th>Logo</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach ( $projects as $key => $project )
                                        <tr>
                                            <td>{{$project->project_id}}</td>
                                            <td>{{$project->project_name}}</td>
                                            <td>{{$project->short_code}}</td>
                                            <td>{{$project->project_short_name}}</td>
                                            <td>{{$project->active_employees}}</td>
                                            <td>{{$project->visiting_employees}}</td>
                                            <td>{{$project->active_students}}</td>
                                            <td>Null</td>
                                            <td class="text-center"><a href="/campus/defination/edit/{{$project->project_id}}"
                                                                            class="btn btn-sm btn-info">Edit</a>
                                            </td>
                                        </tr>
                                    @endforeach

                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th>ID</th>
                                        <th>Project</th>
                                        <th>Project Short Name</th>
                                        <th>Regular Employees</th>
                                        <th>Visiting Employees</th>
                                        <th>Active Students</th>
                                        <th>Logo</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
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
            // Setup - add a text input to each footer cell
            $('#example23 tfoot th').each(function () {
                var title = $(this).text();
                $(this).html('<input type="text" placeholder="Search ' + title + '" />');
            });

        });

        $('#example23').DataTable({
            initComplete: function () {
                // Apply the search
                this.api()
                    .columns()
                    .every(function () {
                        var that = this;

                        $('input', this.footer()).on('keyup change clear', function () {
                            if (that.search() !== this.value) {
                                that.search(this.value).draw();
                            }
                        });
                    });
            },
            responsive: true,
            order:[[0,'Desc']],
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

    </script>

@endsection

