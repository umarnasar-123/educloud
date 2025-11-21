@extends('layout.finance_main')
@section('title', 'Income Schedule Transport')

@section('main')
    <style>
        #loader {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-100%, -100%);
            z-index: 1000;
            background: rgba(255, 255, 255, 0.8);
            padding: 10px;
            border-radius: 5px;
        }

        .spinner-border {
            width: 6rem;
            height: 6rem;
            border: .75em solid currentColor;
            color: #03a9f3 !important;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border 1.70s linear infinite;
        }


        .dataTables_processing.card {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            display: inline-table;
            position: relative !important;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 30px 20px;
            border-radius: 10px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .dataTables_processing span {
            font-size: 22px;
            font-weight: 600;
            color: #007bff;
            position: relative;
        }

        .dataTables_processing span::after {
            content: "";
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #007bff;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-left: 10px;
            vertical-align: middle;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* DataTables container */
        #example23_wrapper {
            position: relative;
        }

        /* Fixed header */
        #example23 thead th {
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
        }

        /* Scrollable table body */
        #example23 {
            display: block;
            max-height: 150vh;
            overflow-y: auto;
        }

        /* Loading indicator */
        .loading-indicator {
            padding: 10px;
            text-align: center;
            font-weight: bold;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        /* Row striping for better readability */
        #example23 tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Highlight on hover */
        #example23 tbody tr:hover {
            background-color: #f1f1f1;
        }

        #export_csv,
        #generateReport {
            position: relative;
            display: inline-block;
            box-sizing: border-box;
            padding: 0.5em 1em;
            border: 1px solid rgba(0, 0, 0, 0.3);
            border-radius: 4px;
            /* Slightly rounded corners for a more modern look */
            cursor: pointer;
            font-size: 0.88em;
            line-height: 1.6em;
            color: inherit;
            white-space: nowrap;
            overflow: hidden;
            background-color: rgba(0, 0, 0, 0.1);
            background: linear-gradient(to bottom, rgba(230, 230, 230, 0.1) 0%, rgba(0, 0, 0, 0.1) 100%);
            user-select: none;
            text-decoration: none;
            outline: none;
            text-overflow: ellipsis;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        #export_csv:hover,
        #generateReport:hover,
        #export_csv:focus,
        #generateReport:focus {
            background-color: rgba(0, 0, 0, 0.2);
            border-color: rgba(0, 0, 0, 0.5);
        }

        #export_csv:active,
        #generateReport:active {
            background-color: rgba(0, 0, 0, 0.3);
            border-color: rgba(0, 0, 0, 0.7);
        }

        .row-transport {
            zoom: 70% !important;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Income Schedule Transport</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Income Schedule Transport</li>
                </ol>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('income-schedule-transport') }}" id="filterForm" method="GET">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>From Date</label>
                                    <div class="input-group mb-3">
                                        <input type="date" class="form-control" name="fromDate" id="fromDate" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>To Date</label>
                                    <div class="input-group mb-3">
                                        <input type="date" class="form-control" name="toDate" id="toDate" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group" style="margin-top: 28px;">
                                    <button type="submit" class="btn btn-primary" id="searchReport">Search</button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <button id="generateReport">Generate Report</button>
            <button id="export_csv">Export CSV</button>
        </div>
    </div>
    <div class="row row-transport">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Trans Student Id</th>
                                    <th>Student Name</th>
                                    <th>Faculty</th>
                                    <th>Project</th>
                                    <th>Transport</th>
                                    <th>Route</th>
                                    <th>Transport Status</th>
                                    <th>Gender</th>
                                    <th>Transport Dropped Date</th>
                                    <th>Transport Admission Date</th>
                                    <th>Charged From</th>
                                    <th>Charged To</th>
                                    <th>Transport Rate</th>
                                    <th>Opening Transport Receivable</th>
                                    <th>Opening Transport Payable</th>
                                    <th>Transport Income</th>
                                    <th>Transport Additions</th>
                                    <th>Transport Write Off</th>
                                    <th>Transport Discount</th>
                                    <th>Transport Receipt</th>
                                    <th>Transport Refunds</th>
                                    <th>Closing Transport Receivable</th>
                                    <th>Closing Transport Payable</th>
                                    <th>Max Date</th>
                                    <th>Main Status</th>
                                    <th>Semester</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="loader" style="display:none;">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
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
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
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
        document.getElementById("generateReport").addEventListener("click", function() {
            const fromDate = document.getElementById("fromDate").value;
            const toDate = document.getElementById("toDate").value;

            if (!fromDate || !toDate) {
                alert("Please select both From and To dates.");
                return;
            }

            const formattedFromDate = formatDate(fromDate);
            const formattedToDate = formatDate(toDate);

            const url =
                `http://cms.hamdard.edu.pk:8889/reports/rwservlet?login1&destype=CACHE&desformat=PDF&report=d:/emis_prg/reports/TRANSPORT_SCHEDULE_REPORT.rep&vt=0ECB32F143B00473&vu=86EB639BA02E5E8638EEAD6611BEA7F9FE9653AC3E02F6E4&P217_V_FROMDATE=${formattedFromDate}&P217_V_TODATE=${formattedToDate}`;

            window.open(url, '_blank'); // Open report in new tab
        });


        function formatDate(date) {
            const months = ["JAN", "FEB", "MAR", "APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV", "DEC"];
            const d = new Date(date);
            const day = d.getDate().toString().padStart(2, "0");
            const month = months[d.getMonth()];
            const year = d.getFullYear().toString().slice(-2);
            return `${day}-${month}-${year}`;
        }


        $(document).ready(function() {

            $('.sidebartoggler').on('click', function() {

                if ($('body').hasClass('skin-default') && $('body').hasClass('fixed-layout') && !$('body')
                    .hasClass('mini-sidebar')) {

                    $('.menu').removeAttr('style');

                } else if ($('body').hasClass('skin-default') && $('body').hasClass('fixed-layout') && $(
                        'body').hasClass('mini-sidebar')) {

                    $('.menu').css({
                        'width': '70px',
                        'font-size': '11px'
                    });
                }
            });

            setTimeout(function() {
                $('.sidebartoggler').trigger('click');

                $('.menu').css({
                    'width': '70px',
                    'font-size': '11px'
                });
            }, 500);
            // $('.sidebartoggler').on('click', function(){
            //     $('.left-sidebar').show();
            // });
            let table = $('#example23').DataTable({
                processing: true,
                serverSide: false,
                paging: false,
                ajax: {
                    url: "{{ route('income-schedule-transport') }}",
                    type: 'GET',
                    data: function(d) {
                        d.fromDate = $('#fromDate').val();
                        d.toDate = $('#toDate').val();
                    },
                    error: function(xhr, error, thrown) {
                        console.error("AJAX Error:", xhr.responseText);
                        $('#example23').html(
                            '<div class="alert alert-danger">Failed to load data. Please try again.</div>'
                            );
                    }
                },
                dom: '<"row"Q<"col-sm-6"B><"col-sm-6"f>>rt',
                buttons: [{
                        extend: 'colvis',
                        collectionLayout: 'fixed columns',
                        collectionTitle: 'Column visibility control'
                    },
                    {
                        extend: 'csv',
                        title: 'Transport Students Data',
                        className: 'd-none', // Hides CSV button
                        exportOptions: {
                            columns: ':visible'
                        }
                    }
                ],
                columns: [
                    // Student Information
                    {
                        data: 'trans_student_id',
                        name: 'TRANS_STUDENT_ID',
                        title: 'Student ID'
                    },
                    {
                        data: 'student_name',
                        name: 'STUDENT_NAME',
                        title: 'Student Name'
                    },

                    {
                        data: 'faculty',
                        name: 'faculty',
                        title: 'Faculty'
                    },

                    // Project Information
                    {
                        data: 'project',
                        name: 'project',
                        title: 'Project'
                    },

                    // Transport Information
                    {
                        data: 'transport',
                        name: 'transport',
                        title: 'Transport'
                    },
                    {
                        data: 'route',
                        name: 'ROUTE',
                        title: 'Route'
                    },
                    {
                        data: 'transport_status',
                        name: 'TRANSPORT_STATUS',
                        title: 'Transport Status'
                    },

                    // Personal Details
                    {
                        data: 'gender',
                        name: 'GENDER',
                        title: 'Gender'
                    },
                    {
                        data: 'transport_dropped_date',
                        name: 'TRANSPORT_DROPPED_DATE',
                        title: 'Dropped Date',
                    },
                    {
                        data: 'transport_admission_date',
                        name: 'TRANSPORT_ADMISSION_DATE',
                        title: 'Admission Date'
                    },
                    {
                        data: 'charged_from',
                        name: 'Charged_From',
                        title: 'Charged From'
                    },
                    {
                        data: 'charged_to',
                        name: 'Charged_To',
                        title: 'Charged To'
                    },

                    {
                        data: 'transport_rate',
                        name: 'TRANSPORT_RATE',
                        title: 'Rate'
                    },
                    {
                        data: 'opening_transport_receivable',
                        name: 'opening_TRANSPORT_receivable',
                        title: 'Opening Receivable'

                    },
                    {
                        data: 'opening_transport_payable',
                        name: 'opening_TRANSPORT_payable',
                        title: 'Opening Payable'

                    },
                    {
                        data: 'transport_income',
                        name: 'Transport_INCOME',
                        title: 'Income'

                    },
                    {
                        data: 'transport_additions',
                        name: 'Transport_ADDITIONS',
                        title: 'Additions'

                    },
                    {
                        data: 'transport_write_off',
                        name: 'Transport_WRITE_OFF',
                        title: 'Write Off'

                    },
                    {
                        data: 'transport_discount',
                        name: 'TRANSPORT_DISCOUNT',
                        title: 'Discount'

                    },
                    {
                        data: 'transport_receipt',
                        name: 'TRANSPORT_RECEIPT',
                        title: 'Receipt'

                    },
                    {
                        data: 'transport_refunds',
                        name: 'TRANSPORT_REFUNDS',
                        title: 'Refunds'

                    },
                    {
                        data: 'closing_transport_receivable',
                        name: 'Closing_TRANSPORT_receivable',
                        title: 'Closing Receivable'

                    },
                    {
                        data: 'closing_transport_payable',
                        name: 'Closing_Transport_payable',
                        title: 'Closing Payable'

                    },

                    {
                        data: 'max_date',
                        name: 'max_date',
                        title: 'Last Transaction'
                    },
                    {
                        data: 'main_status',
                        name: 'main_status',
                        title: 'Status'
                    },
                    {
                        data: 'semester',
                        name: 'semester',
                        title: 'Semester'
                    }
                ],
                order: [
                    [0, 'asc']
                ],
                // lengthMenu: [10, 25, 50, 100],
                // pageLength: 25,
                language: {
                    processing: '<span class="text-primary">Loading...</span>',
                    emptyTable: 'No transport records found',
                    infoEmpty: 'No records available',
                    info: "Showing _START_ to _END_ of _TOTAL_ entries"
                },
                initComplete: function() {
                    let api = this.api();

                    $('#example23 thead').append('<tr class="filters"></tr>');
                    $('#example23 thead tr:eq(0) th').each(function(index) {
                        $('.filters').append(
                            '<th><input type="text" class="form-control" placeholder="Search ' +
                            $(this).text() + '"></th>');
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

            $('#export_csv').on('click', function() {
                let csv = [];
                let rows = document.querySelectorAll("#example23 tr");

                for (let i = 0; i < rows.length; i++) {
                    let row = [],
                        cols = rows[i].querySelectorAll("td, th");
                    for (let j = 0; j < cols.length; j++)
                        row.push(cols[j].innerText);
                    csv.push(row.join(","));
                }

                downloadCSV(csv.join("\n"), 'income_schedule_transport.csv');
            });

            function downloadCSV(csv, filename) {
                let csvFile = new Blob([csv], {
                    type: "text/csv"
                });
                let downloadLink = document.createElement("a");
                downloadLink.download = filename;
                downloadLink.href = window.URL.createObjectURL(csvFile);
                downloadLink.style.display = "none";
                document.body.appendChild(downloadLink);
                downloadLink.click();
            }


        });
    </script>
@endsection
