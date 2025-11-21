@extends('layout.finance_main')
@section('title', 'LETTER OF INDENT LISTING')

@section('main')

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .logo {
            position: absolute;
            margin-left: 10px;
        }

        .title {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }

        .title div {
            text-align: center;
            display: flex;
            flex-direction: column;
            margin-top: 15px;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            font-size: 10px;
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
        }

        .subtitle {
            font-size: 14px;
            font-weight: 300;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
        }

        .table-container {
            width: 100%;
            font-size: 8px;
            font-weight: 400;
            margin-top: 15px;
        }

        .table-container th,
        .table-container td {
            border: 1px solid black;
            padding: 5px;
            font-weight: 600;

        }

        .table-container tfoot th {
            border: 2px solid black;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 100px;
            margin-left: 20px;
            margin-right: 20px;
        }

        .title-signature {
            display: table;
            width: 100%;
            justify-content: center;
            align-content: center;
            text-align: center;
        }

        .title-item {
            display: table-cell;
            padding: 10px;
        }

        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
        }

        .table-responsive {
            margin-bottom: 20px
        }
    </style>
    <link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.4/css/dataTables.dateTime.min.css">
    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>PURCHASE Management System</h4>
                        <h4>HAMDARD UNIVERSITY</h4>
                        <h4>LETTER OF INDENT TRACKING STATUS</h4>
                    </div>
                </div>
            </div>

            {{-- container --}}
            <div class="row">
                <div class="col-md-12">
                    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                        <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                            <path
                                d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                        </symbol>
                        <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                            <path
                                d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
                        </symbol>
                        <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                            <path
                                d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                        </symbol>
                    </svg>

                    @if (session()->has('success'))
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                                aria-label="Success:">
                                <use xlink:href="#check-circle-fill" />
                            </svg>
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px"
                                            height="16px" role="img" aria-label="Danger:">
                                            <use xlink:href="#exclamation-triangle-fill" />
                                        </svg>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <div class="card show_table">

        <div class="card-body">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <table border="0" cellspacing="5" cellpadding="5">
                <tbody>
                    <tr>
                        <td>RFQ from date:</td>
                        <td><input type="text" id="min" name="min"></td>
                    </tr>
                    <tr>
                        <td>RFQ to date:</td>
                        <td><input type="text" id="max" name="max"></td>
                    </tr>
                </tbody>
            </table>
            <div class="table-responsive  scrollitm-t-40">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>Sno</th>
                            <th>Print LOI</th>
                            <th>Faculty</th>
                            <th>LOI No</th>
                            <th>LOI Date</th>
                            <th>HOD status</th>
                            <th>HOD Date Created</th>
                            <th>Admin status</th>
                            <th>Admin Date Created</th>
                            {{-- <th>Remark by IT/Other</th> --}}
                            <th>RFP No</th>
                            {{-- <th>RFP status</th> --}}
                            <th>RFP Date Created</th>
                            <th>LOI SR</th>
                            <th>RFQ No</th>
                            <th>RFQ Date Created</th>
                            <th>CS No</th>
                            <th>C-S Date Created</th>
                            <th>CS by</th>
                            <th>Level 1</th>
                            <th>Date</th>

                            <th>Level 2</th>
                            <th>Date</th>

                            <th>Level 3</th>
                            <th>Date</th>

                            <th>Level 4</th>
                            <th>Date</th>

                            <th>Level 5</th>
                            <th>Date</th>

                            <th>Level 6</th>
                            <th>Date</th>

                            <th>PO Status</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($list as $key => $val)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td><a target="_blank" href="/letter/indent/pdf/{{ $val->loi_number }}">
                                        <i class="fas fa-print" style="color: #3a825f;"></i>
                                    </a></td>
                                <td>{{ $val->faculty_id }}</td>
                                <td>{{ $val->loi_number }}</td>
                                <td>{{ isset($val->loi_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->loi_posting_date)->format('j-M-Y') : null }}
                                </td>
                                <td>{{ $val->hod_approval_status }}</td>
                                <td>{{ isset($val->hod_approval_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->hod_approval_date)->format('j-M-Y') : null }}
                                </td>
                                <td>{{ $val->admin_approval_status }}</td>
                                <td>{{ isset($val->admin_approval_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->admin_approval_date)->format('j-M-Y') : null }}
                                </td>
                                <td>{{ $val->rfp_no }}</td>
                                <td>{{ isset($val->rfp_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->rfp_posting_date)->format('j-M-Y') : null }}
                                </td>
                                <td>{{ $val->rfp_sr_status }}</td>
                                <td>{{ $val->rfq_no }}</td>
                                <td>{{ isset($val->rfq_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->rfq_posting_date)->format('j-M-Y') : null }}
                                </td>

                                <td>{{ $val->cs_no }}</td>
                                <td>{{ isset($val->cs_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->cs_posting_date)->format('j-M-Y') : null }}
                                </td>

                                <td>{{ DB::table('employees')->where('emp_id', $val->cs_prepared_by)->pluck('emp_name')->first() }}
                                </td>
                                @php
                                    $levels = [];
                                    if (isset($val->approval_steps)) {
                                        $levels = array_map('trim', explode(',', $val->approval_steps));
                                        $levels_date = array_map('trim', explode(',', $val->approval_step_dates));
                                        // dd( $levels_date);

                                        $count = 0;
                                    }
                                @endphp
                                @if (count($levels) > 0)
                                    @foreach ($levels as $key => $val1)
                                        <td>{{ $val1 }}</td>

                                        @if ($val1 != 'wait')
                                            <td>{{ isset($levels_date[$key]) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $levels_date[$key])->format('j-M-Y') : null }}
                                            </td>
                                        @else
                                            <td></td>
                                        @endif
                                    @endforeach
                                @else
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                @endif
                                <td>{{ $val->cs_form_status == 'Inactive' ? 'Generated' : '' }}</td>

                                {{-- <td>{{$val->loi_number}}</td> --}}
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>

    <script src="https://cdn.datatables.net/datetime/1.5.4/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
    <script>
        $(document).ready(function() {
            let minDate, maxDate;

            // Custom filtering function
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                let min = minDate.val();
                let max = maxDate.val();
                let date = new Date(data[13]); // Adjust this index as needed

                if (
                    (min === null && max === null) ||
                    (min === null && date <= max) ||
                    (min <= date && max === null) ||
                    (min <= date && date <= max)
                ) {
                    return true;
                }
                return false;
            });

            // Create date inputs
            minDate = new DateTime('#min', {
                format: 'MMMM Do YYYY'
            });
            maxDate = new DateTime('#max', {
                format: 'MMMM Do YYYY'
            });

            // DataTables initialization
            $('#example23').DataTable({
                ordering: false,
                dom: 'Bfrtip', // Include only the button area and filter
                buttons: [{
                    extend: 'csv',
                    exportOptions: {
                        columns: [0, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19,
                            20, 21, 22, 23, 24, 25, 26, 27, 28, 29
                        ], // Adjust the column indices
                        format: {
                            header: function(data, columnIdx) {
                                const headers = [
                                    "Sno", "PRINT LOI","Faculty", "LOI No", "LOI Date",
                                    "HOD status", "HOD Date Created", "Admin status",
                                    "Admin Date Created", "RFP No", "RFP Date Created",
                                    "LOI SR", "RFQ NO", "RFQ Date Created", "CS No",
                                    "CS Date Created", "CS by", "Level 1", "Date",
                                    "Level 2", "Date", "Level 3", "Date", "Level 4",
                                    "Date", "Level 5", "Date", "Level 6", "Date",
                                    "PO Status"
                                ];
                                return headers[columnIdx];
                            }
                        }
                    }
                }],

                order: [
                    [0, 'desc']
                ],
                language: {
                    searchBuilder: {
                        title: {
                            0: 'Filter',
                            _: 'Filter (%d)'
                        }
                    }
                },
                initComplete: function() {
                    let myArray = [
                        "Sno", "PRINT LOI", "Faculty", "LOI No", "LOI Date", "HOD status",
                        "HOD Date Created", "Admin status",
                        "Admin Date Created", "RFP No", "RFP Date Created", "LOI SR", "RFQ NO",
                        "RFQ Date Created", "CS No", "CS Date Created", "CS by", "Level 1", "Date",
                        "Level 2", "Date",
                        "Level 3", "Date", "Level 4", "Date", "Level 5", "Date", "Level 6", "Date",
                        "PO Status"
                    ];

                    this.api().columns().every(function(index) {
                        // Skip filtering for S.No. (index 0) and PRINT LOI (index 1)
                        if (index === 0 || index === 1 || myArray[index] == 'Date') {
                            return;
                        }

                        let column = this;
                        let select = $('<select class="select2"><option value="">' + myArray[
                                index] + '</option></select>')
                            .appendTo($(column.header()).empty())
                            .on('change', function() {
                                let val = $.fn.dataTable.util.escapeRegex($(this).val());
                                column.search(val ? '^' + val + '$' : '', true, false)
                                    .draw();
                            });

                        $('.select2').select2({
                            width: '100%'
                        });

                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d +
                                '</option>');
                        });
                    });
                }
            });

            // Refilter the table
            document.querySelectorAll('#min, #max').forEach((el) => {
                el.addEventListener('change', () => $('#example23').DataTable().draw());
            });
        });
    </script>



@endsection
