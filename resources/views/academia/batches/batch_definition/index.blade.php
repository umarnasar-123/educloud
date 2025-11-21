@extends('layout.main')
@section('title', 'Batches Definition')
@section('main')
    <style>
        .alert-primary {

            position: absolute !important;
            z-index: 1;
            right: 15px !important;
            top: 62px !important;
            border: 2px solid white !important;
            padding: 24px;
        }
    </style>

    @if (session()->has('success'))
        <div class="alert alert-primary">
            {{ session()->get('success') }}
        </div>
    @endif

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-6 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-6 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                    <a type="button" href="{{ route('batch-definition-create') }}" class="btn btn-info m-l-15"><i
                            class="fa fa-plus-circle"></i>
                        Add New Batch
                    </a>
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                Degree Programs
            </h4>
            <div class="table-responsive">
                <table id="requests-table" class="table display table-bordered table-striped no-wrap">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Class Code</th>
                            <th>Program</th>
                            <th>Semester</th>
                            <th>Credit hours</th>
                            <th>Project</th>
                            <th>Faculty</th>
                            <th>Year</th>
                            <th>Session</th>
                            <th>Program Type</th>
                            <th>Status</th>
                            <th>batch credit hrs</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($batches as $item)
                            <tr>
                                <td>{{ $item->class_code_id }}</td>
                                <td>{{ $item->class_code }}</td>
                                <td>{{ $item->program_short_name }}</td>
                                <td> {{ $item->semester_name }}</td>
                                <td>{{ $item->credit_hrs }}</td>
                                <td>{{ $item->project_short_name }}</td>
                                <td>{{ $item->faculty_short_name }}</td>
                                <td>{{ $item->year }}</td>
                                <td>{{ $item->sessions }}</td>
                                <td>{{ $item->program_type }}</td>
                                <td>{{ $item->class_status }}</td>
                                <td>{{ $item->batch_credit_hrs }}</td>
                                <td>
                                    <a href="{{ route('batch-definition-edit', ['c_c_id' => $item->class_code_id, 'faculty' => $item->faculty_short_name]) }}"
                                        class="btn btn-clr">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
            {{-- <div class="row"> --}}
            {{-- <div class="col-md-6"></div> --}}
            {{-- <div class="col-md-6"> --}}
            {{-- <div style="display: inline-block;float: right;"> --}}
            {{-- {!! $programs->links() !!} --}}
            {{-- </div> --}}
            {{-- </div> --}}
            {{-- </div> --}}
        </div>
    </div>

@endsection
@section('script')

    <style>
        .select2-selection__rendered {
            font-size: 12px;
        }

        td {
            font-weight: 400;
        }
    </style>
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <!-- Include DataTables SearchPanes CSS and JS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/searchpanes/2.2.0/css/searchPanes.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/searchbuilder/1.6.0/css/searchBuilder.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.1/css/dataTables.dateTime.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script type="text/javascript" src="https://cdn.datatables.net/searchpanes/2.2.0/js/dataTables.searchPanes.min.js">
    </script>
    <script type="text/javascript" src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
    <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <!-- end - This is for export functionality only -->
    <script>
        $(document).ready(function() {
            var table = $('#requests-table').DataTable({
                ordering: false,
                dom: 'QBlfrtip',
                orderCellsTop: false,
                buttons: [{
                        extend: 'colvis',
                        collectionLayout: 'dt-button-collection fixed columns',
                        collectionTitle: 'Column visibility control'
                    },
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10], // Adjust the column indices
                            format: {
                                header: function(data, columnIdx) {
                                    return ["ID", "Class Code", "Prog", "Sem", "Cr Hr", 'Project',
                                        "Faculty", "Year", 'Session', "Prog Type", "Status",
                                        "batch Cr Hr", "Action"
                                    ][columnIdx];
                                }
                            }
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10], // Adjust the column indices
                            format: {
                                header: function(data, columnIdx) {
                                    return ["ID", "Class Code", "Prog", "Sem", "Cr Hr", 'Project',
                                        "Faculty", "Year", 'Session', "Prog Type", "Status",
                                        "batch Cr Hr", "Action"
                                    ][columnIdx];
                                }
                            }
                        }
                    },
                    {
                        text: '<i class="fa fa-level-up"></i>',
                        action: function() {
                            table.order([0, 'asc']).draw();
                        }
                    },
                    {
                        text: '<i class="fa fa-level-down"></i>',
                        action: function() {
                            table.order([0, 'desc']).draw();
                        }
                    }
                ],
                language: {
                    searchBuilder: {
                        title: {
                            0: 'Filter',
                            _: 'Filter (%d)'
                        }
                    },
                },
                columnDefs: [{
                        targets: [10], // Assuming the 'Action' column is the last one
                        className: 'no-export' // Add a class to exclude this column from export
                    },
                    {
                        targets: '_all',
                        orderable: false
                    }
                ],
                initComplete: function() {
                    let myArray = ["ID", "Class Code", "Prog", "Sem", "Cr Hr", 'Project', "Faculty",
                        "Year", 'Session', "Prog Type", "Status", "batch Cr Hr", "Action"
                    ];
                    let lastIndex = -1;
                    let table = this;

                    // Function to remove <br> tags from inputText
                    function removeBrTags(inputText) {
                        return inputText.replace(/<br>/g, '');
                    }

                    // Function to initialize Select2 for a column
                    function initSelect2(column) {
                        let select = $('<select class="select2"><option value="">' + myArray[column
                                .index()] + '</option></select>')
                            .appendTo($(column.header()).empty())
                            .on('change', function() {
                                let val = $.fn.dataTable.util.escapeRegex($(this).val());
                                var cleanedText = removeBrTags(val);
                                column
                                    .search(cleanedText ? '^' + cleanedText + '$' : '', true, false)
                                    .draw(); // Redraw the DataTable with the updated search criteria
                            });

                        $('.select2').select2({
                            width: '100%'
                        });

                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d + '</option>');
                        });
                    }

                    // Initialize Select2 for initially visible columns
                    table.api().columns().every(function(index) {
                        if (myArray[index] == 'Action') {
                            return;
                        }

                        initSelect2(this);
                    });

                    // Event listener for column visibility changes
                    table.on('column-visibility.dt', function(e, settings, column, state) {
                        if (state === true) {
                            // Column became visible, initialize Select2 for the column
                            initSelect2(table.api().column(column));
                        }
                    });
                }
            });

            if ($('.alert').length) {
                $('.alert').addClass('alert-show');

                // Remove the alert after 5 seconds
                setTimeout(function() {
                    $('.alert').fadeOut().hide();
                }, 10000);
            }
        });
    </script>
@endsection
