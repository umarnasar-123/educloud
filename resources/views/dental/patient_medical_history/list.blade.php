@extends('layout.main')
@section('title', 'DENTAL PATIENT MEDICAL HISTORY LISTING')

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
                <a href="{{ route('dental-patient-medical-history') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create</a>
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
            text-align: center;
            padding: 10px;
            border: 1px solid #dee2e6;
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
                        <table id="example23" class="table table-hover table-striped table-bordered nowrap" cellspacing="0"
                            width="100%">
                            <thead class="thead-dark">
                                <tr>
                                    <th>S.No.</th>
                                    <th>Record No.</th>
                                    <th>Date</th>
                                    <th>Patient Name</th>
                                    <th>Gender</th>
                                    <th>Marital Status</th>
                                    <th>Age</th>
                                    <th>No. of Children</th>
                                    <th>Educational Status</th>
                                    <th>Referred By</th>
                                    <th>Contact No.</th>
                                    <th>CNIC No.</th>
                                    <th>Occupation</th>
                                    <th>Address</th>
                                </tr>
                            </thead>
                            <tbody></tbody>

                            <tfoot class="bg-dark">
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tfoot>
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
        ajax: "{{ route('dental-patient-medical-history-list') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'record_no', name: 'record_no' },
            { data: 'date', name: 'date' },
            { data: 'patient_name', name: 'patient_name' },
            { data: 'gender', name: 'gender' },
            { data: 'marital_status', name: 'marital_status' },
            { data: 'age', name: 'age' },
            { data: 'no_of_children', name: 'no_of_children' },
            { data: 'educational_status', name: 'educational_status' },
            { data: 'referred_by', name: 'referred_by' },
            { data: 'contact_no', name: 'contact_no' },
            { data: 'cnic_no', name: 'cnic_no' },
            { data: 'occupation', name: 'occupation' },
            { data: 'address', name: 'address' }
        ],
        order: [[1, 'desc']],
        lengthMenu: [[10, 25, 50, 100, 500, 1000], [10, 25, 50, 100, 500, 1000]],
        language: {
            processing: '<span class="text-primary">Loading...</span>',
            emptyTable: "No patient history records found."
        },
        initComplete: function() {
            let filterableColumns = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13];
            let columnPlaceholders = [
                "S.No.", "Record No.", "Date", "Patient Name", "Gender", "Marital Status", 
                "Age", "No. of Children", "Educational Status", "Referred By", 
                "Contact No.", "CNIC No.", "Occupation", "Address"
            ];

            $('#example23 thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo('#example23 thead');

            this.api().columns().every(function(index) {
                if (!filterableColumns.includes(index)) return;

                let column = this;
                let placeholder = columnPlaceholders[index];

                let input = $('<input type="text" class="form-control" placeholder="Search ' + placeholder + '">')
                    .appendTo($(column.header()).empty())
                    .on('keyup change', function() {
                        if (column.search() !== this.value) {
                            column.search(this.value).draw();
                        }
                    });
            });
        }
    });

    $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
});



        $(document).on('click', '.read-more', function() {
            var $container = $(this).closest('.address-container');
            var fullText = $container.data('full');
            $container.find('.address-preview').text(fullText);

            $(this).hide();
            $container.find('.read-less').html('<span class="badge badge-danger">Read Less</span>').show();
        });

        $(document).on('click', '.read-less', function() {
        var $container = $(this).closest('.address-container');
        var previewText = $container.data('preview');

        $container.find('.address-preview').text(previewText);

        $(this).hide();
        $container.find('.read-more').html('<span class="badge badge-info">Read More</span>').show();
        });





    </script>
@endsection
