@extends('layout.main')
@section('title','List of Progress Reviews Given by Students')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">List of Progress Reviews Given by Students</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                </ol>
                <a href="{{ route('add-review') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Add New</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

        <div class="card">

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive m-t-40">
                    <table id="example23"
                        class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Emp Id</th>
                                <th>Emp Name</th>
                                <th>Research Start Date</th>
                                <th>Principal Supervisor Comments</th>
                                <th>Co Sup 1</th>
                                <th>Co Sup 2</th>
                                <th>Hod Comments</th>
                                <th>Proforma Id</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($list as $row)
                            <tr>
                                <td>{{ $row->emp_id }}</td>
                                <td>{{ $row->emp_name }}</td>
                                <td>{{ Carbon\Carbon::parse($row->research_start_date)->format('d-m-Y') }}</td>
                                <td>{{ $row->principal_supervisor_comments }}</td>
                                <td>{{ $row->co_sup_1 }}</td>
                                <td>{{ $row->co_sup_2 }}</td>
                                <td>{{ $row->hod_comments }}</td>
                                <td>{{ $row->proforma_id }}</td>
                                <td>
                                    <a href="{{ url('/edit/review/'.$row->id) }}" target="_blank" class="btn btn-success  d-sm-block m-l-15">
                                        Edit</a>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

        </div>




        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
