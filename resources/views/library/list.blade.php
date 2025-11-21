@extends('layout.main')
@section('title', 'LIBRARY BOOKS DETAIL')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">
                        Listing</li>
                </ol>

            </div>
        </div>
    </div>
    <style>
        table {
            font-size: 14px;
            color: #333;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            overflow: hidden;
        }

        th {
            text-align: center;
            padding: 12px;
            border: 1px solid #dee2e6;
            background-color: #343a40;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        th:hover {
            background-color: #495057;
            transform: scale(1.05);
        }

        td {
            text-align: justify;
            padding: 10px;
            border: 1px solid #dee2e6;
            font-size: 15px;
            font-weight: 400;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        td:hover {
            background-color: #f4f4f4;
            transform: scale(1.02);
        }

        tr:hover {
            background-color: #f9f9f9;
            cursor: pointer;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:nth-child(odd) {
            background-color: #ffffff;
        }

        tfoot {
            background-color: #343a40;
            color: #fff;
        }

        tfoot th {
            text-align: center;
            padding: 12px;
            border: 1px solid #dee2e6;
        }
    </style>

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
                    <div class="table-responsive mt-4">
                        <button class="btn btn-cyan" id="printButton" type="button">Print</button>
                        <table id="example23" class="table table-hover table-striped table-bordered nowrap" cellspacing="0"
                            width="100%">
                            <thead class="thead-dark">
                                <tr>
                                    <th>S.No.</th>
                                    <th>Accession No.</th>
                                    <th>Title</th>
                                    <th>Sub Title</th>
                                    <th>Author(s)</th>
                                    <th>Sub Author(s)</th>
                                    <th>Classification No.</th>
                                    <th>Edition</th>
                                    <th>Publication Year</th>
                                    <th>Subject</th>
                                    <th>Purchase Price</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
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
    <!-- Include DataTables SearchPanes CSS and JS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/searchpanes/2.2.0/css/searchPanes.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/searchbuilder/1.6.0/css/searchBuilder.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.1/css/dataTables.dateTime.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/searchbuilder/1.8.1/css/searchBuilder.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/searchpanes/2.3.3/css/searchPanes.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/select/2.1.0/css/select.dataTables.css">
    <script type="text/javascript" src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <!-- Start - This is for export functionality only -->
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
    <script src="https://cdn.datatables.net/searchpanes/2.3.3/js/dataTables.searchPanes.js"></script>
    <script src="https://cdn.datatables.net/searchbuilder/1.8.1/js/dataTables.searchBuilder.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/searchpanes/2.2.0/js/dataTables.searchPanes.min.js">
    </script>
    <script src="https://cdn.datatables.net/select/2.1.0/js/select.dataTables.js"></script>
    <script>
        $(document).ready(function() {



            let table = $('#example23').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('library-list') }}",
                dom: '<"row" <"col-sm-6"Bl><"col-sm-6"f>>rtip',
                buttons: [{
                        extend: 'csv',
                        text: 'Export CSV',
                        className: 'btn btn-success'
                    },
                    {
                        extend: 'excel',
                        text: 'Export Excel',
                        className: 'btn btn-primary'
                    }
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'acc_no',
                        name: 'acc_no'
                    },
                    {
                        data: 'book_title',
                        name: 'book_title'
                    },
                    {
                        data: 'sub_title',
                        name: 'sub_title'
                    },
                    {
                        data: 'authors',
                        name: 'authors'
                    },
                    {
                        data: 'subauthors',
                        name: 'subauthors'
                    },
                    {
                        data: 'classification_no',
                        name: 'classification_no'
                    },
                    {
                        data: 'eddition',
                        name: 'eddition'
                    },
                    {
                        data: 'publish_year',
                        name: 'publish_year'
                    },
                    {
                        data: 'subject',
                        name: 'subject'
                    },
                    {
                        data: 'purchase_price',
                        name: 'purchase_price'
                    },
                ],
                order: [
                    [1, 'desc']
                ],
                lengthMenu: [
                    [10, 25, 50, 100, 500, 1000, 2000, 5000, 10000],
                    [10, 25, 50, 100, 500, 1000, 2000, 5000, 10000]
                ],
                pageLength: 25,
                language: {
                    lengthMenu: "Show _MENU_ records per page",
                    processing: '<span class="text-primary">Loading...</span>',
                    emptyTable: "No books found."
                },
                initComplete: function() {
                    let api = this.api();

                    $('#example23 thead').append('<tr class="filters"></tr>');
                    $('#example23 thead tr:eq(0) th').each(function(index) {
                        if (index === 0) {
                            $('.filters').append('<th></th>'); 
                        } else {
                            $('.filters').append(
                                '<th><input type="text" class="form-control" placeholder="Search ' +
                                $(this).text() + '"></th>');
                        }
                    });

                    api.columns().every(function(index) {
                        $('input', $('.filters th')[index]).on('keyup change', function() {
                            if (api.column(index).search() !== this.value) {
                                api.column(index).search(this.value).draw();
                            }
                        });
                    });
                }
            });

            $('.buttons-csv, .buttons-excel').addClass('btn btn-primary mr-1');





            $('#printButton').on('click', function() {
                table.column(0).visible(false);

                let printWindow = window.open('', '', 'height=600,width=800');
                printWindow.document.write('<html><head><title>Library Report</title>');
                printWindow.document.write(
                    '<style>table { width: 100%; border-collapse: collapse; } td, th { border: 1px solid #ddd; padding: 8px; text-align: left; } th { background-color: #f2f2f2; }</style>'
                    );
                printWindow.document.write('</head><body>');
                printWindow.document.write('<h2>Library Books Report</h2>');
                printWindow.document.write('<table>');
                printWindow.document.write(
                    '<thead><tr><th>Accession No.</th><th>Title</th><th>Sub Title</th><th>Authors</th><th>Sub Authors</th><th>Classification No.</th><th>Edition</th><th>Publication Year</th><th>Subject</th></tr></thead><tbody>'
                    );

                table.rows().every(function() {
                    let data = this.data();
                    printWindow.document.write('<tr>');
                    printWindow.document.write('<td>' + data.acc_no + '</td>');
                    printWindow.document.write('<td>' + data.book_title + '</td>');
                    printWindow.document.write('<td>' + data.sub_title + '</td>');
                    printWindow.document.write('<td>' + data.authors + '</td>');
                    printWindow.document.write('<td>' + data.subauthors + '</td>');
                    printWindow.document.write('<td>' + data.classification_no + '</td>');
                    printWindow.document.write('<td>' + data.eddition + '</td>');
                    printWindow.document.write('<td>' + data.publish_year + '</td>');
                    printWindow.document.write('<td>' + data.subject + '</td>');
                    printWindow.document.write('</tr>');
                });

                printWindow.document.write('</tbody></table>');
                printWindow.document.write('</body></html>');

                printWindow.document.close();
                printWindow.print();

                table.column(0).visible(true);
            });
        });
    </script>


@endsection
