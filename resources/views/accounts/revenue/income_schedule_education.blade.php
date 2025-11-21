@extends('layout.finance_main')
@section('title', 'Income Schedule Educational')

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


#generateReport {
    position: relative;
    display: inline-block;
    box-sizing: border-box;
    padding: 0.5em 1em;
    border: 1px solid rgba(0, 0, 0, 0.3);
    border-radius: 4px; /* Slightly rounded corners for a more modern look */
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

#generateReport:hover,
 #generateReport:focus {
    background-color: rgba(0, 0, 0, 0.2);
    border-color: rgba(0, 0, 0, 0.5);
}

 #generateReport:active {
    background-color: rgba(0, 0, 0, 0.3);
    border-color: rgba(0, 0, 0, 0.7);
}

.row-education{
    zoom: 70% !important;
}

    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Income Schedule Educational</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Income Schedule Educational</li>
                </ol>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('income-schedule-education') }}" id="filterForm" method="GET">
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
        </div>
    </div>
    <div class="row row-education">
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
                                    <th>Student Id</th>
                                    <th>Student Name</th>
                                    <th>Faculty Id</th>
                                    <th>Faculty</th>
                                    <th>Project</th>
                                    <th>Session Type</th>
                                    <th>Program Short Name</th>
                                    <th>Status</th>
                                    <th>Gender</th>
                                    <th>Dropped Date</th>
                                    <th>Admission Date</th>
                                    <th>Admission Type</th>
                                    <th>Charged From</th>
                                    <th>Charged To</th>
                                    <th>Opening Educational Receivable</th>
                                    <th>Opening Educational Payable</th>
                                    <th>Admission Income</th>
                                    <th>Tuition Income</th>
                                    <th>Other Charges</th>
                                    <th>Educational Additions</th>
                                    <th>Educational Write Off</th>
                                    <th>Educational Discount</th>
                                    <th>Educational Receipt</th>
                                    <th>Educational Refunds</th>
                                    <th>Closing Educational Receivable</th>
                                    <th>Closing Educational Payable</th>
                                    <th>Security Deposit</th>
                                    <th>Class Code</th>
                                    <th>Semester Id</th>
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

            const url =`http://cms.hamdard.edu.pk:8889/reports/rwservlet?login1&destype=CACHE&desformat=PDF&report=d:/emis_prg/reports/EDUCATIONALFEE_SCHEDULE_REPORT.rep&vt=0CA7C8A72D4262FB&vu=86EB639BA02E5E8638EEAD6611BEA7F9FE9653AC3E02F6E4&V_FROMDATE=${formattedFromDate}&V_TODATE=${formattedToDate}`;

            window.open(url, '_blank');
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
                serverSide: true,
                ajax: {
                    url: "{{ route('income-schedule-education') }}",
                    data: function(d) {
                        d.fromDate = $('#fromDate').val();
                        d.toDate = $('#toDate').val();
                    }

                },
                dom: '<"row"Q <"col-sm-6"Bl><"col-sm-6"f>>rtip',
                buttons: [{
                        extend: 'colvis',
                        collectionLayout: 'dt-button-collection fixed columns',
                        collectionTitle: 'Column visibility control'
                    },
                    {
                        extend: 'csvHtml5',
                        title: 'All Students Data',
                        exportOptions: {
                            columns: ':visible'
                        }
                    }
                ],
                columns: [{
                        data: 'trans_student_id',
                        name: 'trans_student_id'
                    },
                    {
                        data: 'student_name',
                        name: 'student_name'
                    },
                    {
                        data: 'faculty_id',
                        name: 'faculty_id'
                    },
                    {
                        data: 'faculty',
                        name: 'faculty'
                    },
                    {
                        data: 'project',
                        name: 'project'
                    },
                    {
                        data: 'session_type',
                        name: 'session_type'
                    },
                    {
                        data: 'program_short_name',
                        name: 'program_short_name'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'gender',
                        name: 'gender'
                    },
                    {
                        data: 'dropped_date',
                        name: 'dropped_date'
                    },
                    {
                        data: 'admission_date',
                        name: 'admission_date'
                    },
                    {
                        data: 'admission_type',
                        name: 'admission_type'
                    },
                    {
                        data: 'charged_from',
                        name: 'charged_from'
                    },
                    {
                        data: 'charged_to',
                        name: 'charged_to'
                    },
                    {
                        data: 'opening_educational_receivable',
                        name: 'opening_educational_receivable'
                    },
                    {
                        data: 'opening_educational_payable',
                        name: 'opening_educational_payable'
                    },
                    {
                        data: 'admission_income',
                        name: 'admission_income'
                    },
                    {
                        data: 'tuition_income',
                        name: 'tuition_income'
                    },
                    {
                        data: 'other_charges',
                        name: 'other_charges'
                    },
                    {
                        data: 'educational_additions',
                        name: 'educational_additions'
                    },
                    {
                        data: 'educational_write_off',
                        name: 'educational_write_off'
                    },
                    {
                        data: 'educational_discount',
                        name: 'educational_discount'
                    },
                    {
                        data: 'educational_receipt',
                        name: 'educational_receipt'
                    },
                    {
                        data: 'educational_refunds',
                        name: 'educational_refunds'
                    },
                    {
                        data: 'closing_educational_receivable',
                        name: 'closing_educational_receivable'
                    },
                    {
                        data: 'closing_educational_payable',
                        name: 'closing_educational_payable'
                    },
                    {
                        data: 'security_deposit',
                        name: 'security_deposit'
                    },
                    {
                        data: 'class_code',
                        name: 'class_code'
                    },
                    {
                        data: 'semester_id',
                        name: 'semester_id'
                    }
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
                    emptyTable: 'No education records found',
                    infoEmpty: 'No records available'
                },
                initComplete: function() {
                    let api = this.api();

                    $('#example23 thead').append('<tr class="filters"></tr>');
                    $('#example23 thead tr:eq(0) th').each(function(index) {
                        // if (index === 0) {
                        //     $('.filters').append('<th></th>'); 
                        // } else {
                        $('.filters').append(
                            '<th><input type="text" class="form-control" placeholder="Search ' +
                            $(this).text() + '"></th>');
                        // }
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

            $('#fromDate, #toDate').on('change', function() {
                if ($('#fromDate').val() && $('#toDate').val()) {
                    table.ajax.reload();
                }
            });
            

        });

    </script>
@endsection