@extends('layout.finance_main')
@section('title', 'Payment tracking')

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
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>PURCHASE Management System</h4>
                        <h4>HAMDARD UNIVERSITY</h4>
                        <h4>PAYMENT TRACKING STATUS</h4>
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
            <div style="margin-bottom: 20px" class="table-responsive  scrollitm-t-40">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>Sno</th>
                            <th>PO NO</th>
                            <th>PO AMOUNT</th>
                            <th>PO DATE</th>
                            <th>Vendor Name</th>
                            <th>GRN NO</th>
                            <th>GRN Date</th>

                            <th>FA NO</th>
                            <th>FA DATE</th>
                            <th>RAPV NO</th>
                            <th>RAPV DATE</th>
                            <th>ADVANCE AMOUNT</th>
                            <th>ADVANCE PAYMENT STATUS</th>
                            {{-- <th>ADVANCE PAYMENT DATE</th> --}}
                            <th>INVOICE AMOUNT</th>
                            <th>INVOICE PAYMENT STATUS</th>
                            {{-- <th>INVOICE PAYMENT DATE</th> --}}
                            <th>FINAL AMOUNT</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($structuredData as $key => $val)
                            <tr>

                                <td>{{ $key + 1 }}</td>
                                <td>{{$val['po']}}</td>
                                <td>{{$val['po_amount']}}</td>
                                <td>{{isset($val['po_date']) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val['po_date'])->format('j-M-Y'):'' }}</td>
                                <td>{{$val['vendor_company_name']}}</td>
                                <td>{{isset($val['grn_no']) ? implode(', ', $val['grn_no']): ''}}</td>
        
                                <td>
                                    @if(isset($val['grn_date']) && !empty($val['grn_date']))
                                        @php
                                            try {
                                                echo \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val['grn_date'])->format('j-M-Y');
                                            } catch (\Exception $e) {
                                                echo 'Invalid Date';
                                            }
                                        @endphp
                                    @else
                                        {{ '' }}
                                    @endif
                                </td>

                                <td>{{ implode(', ', $val['fa']) }}</td>
                                <td>{{isset($val['fa_date']) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val['fa_date'])->format('j-M-Y'):''}}</td>
                                <td>{{ implode(', ', $val['rapv']) }}</td>
                                <td>{{isset($val['rapv_date']) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val['rapv_date'])->format('j-M-Y'):''}}</td>
                                <td>{{$val['advance']}}</td>
                                <td>{{$val['adv_payment_date']}}</td>
                                <td>{{$val['invoice']}}</td>
                                <td>{{$val['inv_payment_date']}}</td>
                                <td>{{floatval( $val['advance']) + floatval($val['invoice'])}}</td>
                               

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

            $('#example23').DataTable({
                ordering: false,
                dom: 'QBlfrtip',
                 // Include only the button area and filter
                buttons: [{
                    extend: 'csv',
                    exportOptions: {
                        columns: [0,1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15
                        ], // Adjust the column indices
                        format: {
                            header: function(data, columnIdx) {
                                const headers = [
                                     "Sno", "PO NO", "PO AMOUNT", "PO DATE", "VENDOR NAME" ,"GRN NO", "GRN DATE", "FA NO", "FA DATE", "RAPV NO",
                        "RAPV DATE", "ADVANCE AMOUNT", "ADVANCE PAYMENT STATUS", "INVOICE AMOUNT", "INVOICE PAYMENT STATUS","FINAL AMOUNT"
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
                columnDefs: [{
                    // Custom column definition if needed
                }],
              
                initComplete: function() {
                    let myArray = [
                        "Sno", "PO NO", "PO AMOUNT", "PO DATE", "VENDOR NAME" ,"GRN NO", "GRN DATE", "FA NO", "FA DATE", "RAPV NO",
                        "RAPV DATE", "ADVANCE AMOUNT", "ADVANCE PAYMENT STATUS", "INVOICE AMOUNT", "INVOICE PAYMENT STATUS","FINAL AMOUNT"
                    ];


                    this.api().columns().every(function(index) {
                        // Skip filtering for Admin Approval Status (index 0) and S.No. (index 1)
                        if (index === 0 || myArray[index] == 'PO DATE' || myArray[index] == 'GRN DATE'|| myArray[index] == 'FA DATE'|| myArray[index] == 'RAPV DATE') {
                            return;
                        }

                        function removeBrTags(inputText) {
                            return inputText.replace(/<br>/g, '');
                        }

                        let column = this;
                        let select = $('<select class="select2"><option value="">' + myArray[
                                index] + '</option></select>')
                            .appendTo($(column.header()).empty())
                            .on('change', function() {
                                let val = $.fn.dataTable.util.escapeRegex($(this).val());
                                let cleanedText = removeBrTags(val);
                                column
                                    .search(cleanedText ? '^' + cleanedText + '$' : '',
                                        true, false)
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
        });
    </script>


@endsection
