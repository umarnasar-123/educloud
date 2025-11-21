@extends('layout.main')
@section('title', 'Program List')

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

        .card-title {
            color: #00c282;

        }

        tr td span {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            /* padding:4px 30px 3px 10px; */
            /* margin-top:5px; */
            padding: 0px 20px 0px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        tr td span:after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 13px solid #fff;
            border-top: 13px solid transparent;
            border-bottom: 13px solid transparent;
        }
    </style>
    @if (session()->has('message'))
        <div class="alert alert-primary">
            {{ session()->get('message') }}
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
                    <a type="button" href="{{ route('program-create') }}" class="btn btn-info m-l-15"><i
                            class="fa fa-plus-circle"></i>
                        Create Program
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
            {{-- <h6 style="color: #d22b67;"  class="card-subtitle">This page is an administrative control page having Prohibited security attribute where Degree Programs are defined. --}}
            {{-- <br>Programs are rare to define so other users must not have access to this page. --}}
            {{-- </h6> --}}

            {{-- <div class="form-group"> --}}
            {{-- <label for="pagination">Show</label> --}}
            {{-- <select  name="pagination" id="pagination" style="border-radius: 5px;width: 50px;font-size: 15px;"> --}}
            {{-- <option value="20">20</option> --}}
            {{-- <option value="40">40</option> --}}
            {{-- <option value="60">60</option> --}}
            {{-- <option value="80">80</option> --}}
            {{-- <option value="100">100</option> --}}
            {{-- </select> --}}
            {{-- <label for="pagination">Entries</label> --}}
            {{-- </div> --}}
            @php
                function addLineBreaksAfter3Words($inputString)
                {
                    $words = explode(' ', $inputString);
                    $outputString = '';
                    $wordCount = 0;

                    foreach ($words as $word) {
                        $outputString .= $word . ' ';
                        $wordCount++;

                        if ($wordCount == 3) {
                            $outputString .= '<br>';
                            $wordCount = 0;
                        }
                    }

                    return trim($outputString);
                }
            @endphp

            <div class="table-responsive">
                <table id="requests-table" class="table display table-bordered table-striped no-wrap">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Program Name</th>
                            <th>Degree Name</th>
                            <th>Short Name</th>
                            <th>Faculty</th>
                            <th>Department</th>
                            <th>Year Duration</th>
                            <th>Max Year Duration</th>
                            <th>OBE</th>
                            <th>Program Type</th>
                            <th>Program Status</th>
                            <th>Credit hrs</th>
                            <th>Duration in years</th>
                            <th>Mapping ID</th>
                            <th>Minimum cgpa</th>
                            <th>Course Plan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @php --}}
                        {{-- $key = 1; --}}
                        {{-- @endphp --}}
                        @foreach ($programs as $item)
                            {{-- {{dd($programs)}} --}}
                            <tr>
                                <td>{{ $item->program_id }}</td>
                                <td><?= addLineBreaksAfter3Words($item->program_name) ?></td>
                                <td><?= addLineBreaksAfter3Words($item->degree_name) ?></td>
                                <td><?= addLineBreaksAfter3Words($item->program_short_name) ?></td>
                                <td>{{ $item->faculty }}</td>
                                <td><?= addLineBreaksAfter3Words($item->department) ?></td>
                                <td>{{ $item->duration_in_years }}</td>
                                <td>{{ $item->max_duration_in_years }}</td>
                                <td>{{ $item->obe }}</td>
                                <td><span>{{ $item->program_type }}</span></td>
                                <td>{{ $item->program_status }}</td>
                                <td>{{ $item->credit_hrs }}</td>
                                <td>{{ $item->duration_in_years }}</td>
                                <td>{{ $item->mapping_id }}</td>
                                <td>{{ $item->minimum_cgpa_to_obtain_degree }}</td>
                                <td>{{ $item->course_plan }}</td>
                                <td>
                                    <a href="{{ route('program-edit', $item->program_id) }}" class="btn btn-clr">
                                        Edit
                                    </a>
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
                ordering: true,
                dom: 'QBlfrtip',
                order: [
                    [0, 'desc']
                ],
                orderCellsTop: false,
                buttons: [{
                        extend: 'colvis',
                        collectionLayout: 'dt-button-collection fixed columns',
                        collectionTitle: 'Column visibility control'
                    },
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13,
                                14
                            ], // Adjust the column indices
                            format: {
                                header: function(data, columnIdx) {
                                    return ["ID", "Prog Name", "Deg Name", "Shrt Name", "Faculty",
                                        'Department', "YD", "MYD", 'OBE', "Prog Type",
                                        "Prog Status", "Credit hrs", "Duration in years",
                                        "Mapping ID", "Minimum cgpa", "Action"
                                    ][columnIdx];
                                }
                            }
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13,
                                14
                            ], // Adjust the column indices
                            format: {
                                header: function(data, columnIdx) {
                                    return ["ID", "Prog Name", "Deg Name", "Shrt Name", "Faculty",
                                        'Department', "YD", "MYD", 'OBE', "Prog Type",
                                        "Prog Status", "Credit hrs", "Duration in years",
                                        "Mapping ID", "Minimum cgpa", "Action"
                                    ][columnIdx];
                                }
                            }
                        }
                    },
                    // {
                    //     text: '<i class="fa fa-level-up"></i>',
                    //     action: function () {
                    //         table.order([0, 'desc']).draw();
                    //     }
                    // },
                    // {
                    //     text: '<i class="fa fa-level-down"></i>',
                    //     action: function () {
                    //         table.order([0, 'asc']).draw();
                    //     }
                    // }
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
                        targets: [15], // Assuming the 'Action' column is the last one
                        className: 'no-export' // Add a class to exclude this column from export
                    },
                    {
                        targets: [11, 12, 13, 14, 7],
                        visible: false
                    },
                    {
                        targets: '_all',
                        orderable: false
                    }
                ],
                initComplete: function() {
                    let myArray = ["ID", "Prog Name", "Deg Name", "Shrt Name", "Faculty", 'Department',
                        "YD", "MYD", 'OBE', "Prog Type", "Prog Status", "Credit hrs",
                        "Duration in years", "Mapping ID", "Minimum cgpa", "Course Plan", "Action"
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
                                    .draw();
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

            // Add click event to `th` element of column index 0
            $('#requests-table thead th').eq(0).off('click').on('click', function() {
                let currentOrder = table.api().order();
                if (currentOrder[0][0] === 0 && currentOrder[0][1] === 'asc') {
                    table.api().order([0, 'desc']).draw();
                } else {
                    table.api().order([0, 'asc']).draw();
                }
            });

            if ($('.alert').length) {
                $('.alert').addClass('alert-show');

                // Remove the alert after 5 seconds
                setTimeout(function() {
                    $('.alert').fadeOut().hide();
                }, 3000);
            }
        });
    </script>
@endsection
