@extends('layout.finance_main')
@section('title', 'Assign Consumer No To Cost Center Listing')

@section('main')

    <style>
        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }

        tr td:nth-child(4) {
            text-align: left;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Assign Consumer Cost Center Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Assign Consumer Cost Center Listing</li>
                </ol>
                <a href="{{ route('assignConsumerCostCenter.form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i>Create Consumer Cost Center</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive  scrollitm-t-40">
                        <table id="example23"
                            class="display nowrap text-center table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>SNO</th>
                                    <th>Company</th>
                                    <th>Project</th>
                                    <th>Faculty</th>
                                    <th>Institute</th>
                                    <th>Department</th>
                                    <th>Head Utility</th>
                                    <th>Utility Group</th>
                                    <th>Utility Type</th>
                                    <th>Consumer No</th>
                                    <th>Status</th>
                                    <th>Created at</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($data_list as $key => $row)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $row->assign_company }}</td>
                                        <td>{{ $row->assign_project }} ( {{ $row->project_name }} )</td>
                                        <td>{{ $row->assign_faculty }} ( {{ $row->faculty_name }} )</td>
                                        <td>{{ $row->assign_institute }} ( {{ $row->institute_name }} )</td>
                                        <td>{{ $row->assign_department }} ( {{ $row->department_name }} )</td>
                                        <td>{{ $row->assign_head_utility }} ( {{ $row->hou_title }} )</td>
                                        <td>{{ $row->assign_utility_group }} ( {{ $row->utility_group_name }}
                                            )
                                        </td>
                                        <td>{{ $row->assign_utility_type }} ( {{ $row->utility_type_name }} )
                                        </td>
                                        <td>{{ $row->assign_consumer }} ( {{ $row->consumer_no_title }} )</td>
                                        <td>{{ $row->status }}</td>
                                        <td>{{ $row->created_at }}</td>
                                        <td>
                                            <a href="{{ route('assignConsumerCostCenter.edit') }}?id={{ base64_encode($row->id) }}"
                                                target="_blank" class="btn btn-primary">Edit</a>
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
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>

@endsection
