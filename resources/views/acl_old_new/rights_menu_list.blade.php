@extends('layout.main')
@section('title', 'Rights List')

@section('main')
    <style>
        #example23 input[type="text"] {
            display: block !important;
        }

        .dataTables_scrollHeadInner table {
            width: 100% !important;
            max-width: 100% !important;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('dept-list') }}">@yield('title') </a></li>
                </ol>
                <a href="{{ route('rights.create') }}" class="btn btn-success d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Rights Create</a>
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
                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Page No</th>
                                    <th>Responsibility</th>
                                    <th>Main Screen View</th>
                                    <th>Icon Name</th>
                                    <th>Description</th>
                                    <th>Module ID</th>
                                    <th>Child Page No</th>
                                    <th>Route</th>
                                    <th>Extra Route</th>
                                    {{-- <th class="no-export">Action</th> --}}

                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($data_list as $key => $row)
                                    <tr>
                                        <td><a href="{{ url('/rights/edit') }}/{{ encrypt($row->page_no) }}"
                                                class="btn btn-info">Edit</a></td>
                                        <td>{{ $row->page_no }}</td>
                                        <td>{{ $row->responsibility }}</td>
                                        <td>{{ $row->main_screen_view_ums }}</td>
                                        <td>{{ $row->icon_name }}</td>
                                        <td>{{ $row->description }}</td>
                                        <td>
                                            @php
                                                $get_name_by_module_id = DB::table('all_rights')
                                                    ->where('page_no', $row->module_id)
                                                    ->first();
                                                $get_name_by_childpage_no = DB::table('all_rights')
                                                    ->where('page_no', $row->child_page_no)
                                                    ->first();
                                            @endphp
                                            {{ isset($get_name_by_module_id->responsibility) }}
                                        </td>
                                        <td>
                                            @if (isset($get_name_by_childpage_no->responsibility))
                                                {{ $get_name_by_childpage_no->responsibility }}
                                            @endif
                                        </td>
                                        <td>{{ $row->url }}</td>
                                        <td>
                                            <span class="badge badge-info">{{ $row->extra_route }}</span>
                                            <span class="badge badge-info">{{ $row->extra_route2 }}</span>
                                            <span class="badge badge-info">{{ $row->extra_route3 }}</span>
                                        </td>

                                        {{-- <td class="no-export"><a href="{{route('dept-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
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
            $('#example23').DataTable({
                responsive: false,
                scrollY: 'calc(75vh - 200px)',
                scrollX: true,
                fixedHeader: true,
                dom: 'lBfrtip', // 'l' is added to display the length menu
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ], // 'All' added as an option
                buttons: [{
                        extend: 'copy',
                        text: 'Copy',
                        exportOptions: {
                            columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                        }
                    },
                    {
                        extend: 'csv',
                        text: 'CSV',
                        exportOptions: {
                            columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                        }
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        exportOptions: {
                            columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        orientation: 'landscape',
                        customize: function(doc) {
                            doc.defaultStyle.fontSize = 10;
                            doc.styles.tableHeader.fontSize = 10;
                        },
                        text: 'PDF',
                        exportOptions: {
                            columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                        }
                    },
                    {
                        extend: 'print',
                        text: 'Print',
                        exportOptions: {
                            columns: ':visible:not(.no-export)' // Exclude elements with class 'no-export'
                        }
                    }
                ],
                initComplete: function(settings, json) {
                    var api = this.api();
                    var columnCount = api.columns().count();

                    api.columns().every(function(index) {
                        var column = this;
                        var columnHeader = $(column.header());
                        var title = columnHeader.text().trim();

                        // Exclude first and last columns from search input creation
                        if (index !== 0 && index !== columnCount - 1) {
                            var searchInput = $('<input type="text" placeholder="Search ' +
                                    title + '" style="display:block;"/>')
                                .appendTo(columnHeader)
                                .on('keyup change', function() {
                                    if (column.search() !== this.value) {
                                        column.search(this.value).draw();
                                    }
                                });

                            // Prevent search input from triggering table sorting on enter key press
                            searchInput.keydown(function(e) {
                                if (e.keyCode === 13) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                }
                            });
                        }
                    });
                }
            });

            $('#myTable_filter input').on('keyup change', function() {
                table.search(this.value).draw();
            });

        });
    </script>
@endsection
