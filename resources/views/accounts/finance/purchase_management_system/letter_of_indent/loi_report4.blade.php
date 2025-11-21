@extends('layout.finance_main')
@section('title', 'LETTER OF INDENT LISTING')

@section('main')

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .loader {
            display: none;
            position: fixed;
            /* or 'absolute' depending on your layout needs */
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 16px solid #f3f3f3;
            border-top: 16px solid #3498db;
            border-radius: 50%;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            z-index: 9999;
            /* Adjust this value based on your needs */
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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
                        <h4>ITEM STOCK LEDGER</h4>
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

            <div class="col-md-6">
                <div class="form-group">
                    <div class="loader"></div>
                    <label class="mb-0 font-weight-bold">ITEMS</label>
                    <div class="input-group mb-0 form-input">
                        <select name="code" id="item_list" class="form-control form_wrapper select2 submitted">
                            <option value="" selected>Select</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->item_code }}">

                                    {{ $item->item }} ({{ $item->item_code }}) @if ($item->inventory_flag == 'Y')
                                        (Active)
                                    @else
                                        (Inctive)
                                    @endif
                                </option>
                            @endforeach
                        </select>

                    </div>
                    <div class="row date-range-container" style="display: none; margin-top: 20px;">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="mb-0 font-weight-bold">From Date</label>
                                <input type="date" id="from_date" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="mb-0 font-weight-bold">To Date</label>
                                <input type="date" id="to_date" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button id="apply_filter" class="btn btn-primary" style="margin-top: 27px;">Apply
                                Filter</button>
                        </div>
                    </div>
                </div>
            </div>
            <table border="0" cellspacing="5" cellpadding="5">
                <tbody>

                </tbody>
            </table>
            <div class="table-responsive  scrollitm-t-40" style="display: none">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>SNO</th>

                            <th>ITEM CODE</th>

                            <th>ITEM NAME</th>
                            <th>RECEVIED QTY</th>
                            <th>ISSUE QTY</th>
                            <th>DATE</th>
                            <th>TAG</th>
                            <th>BALANCE</th>
                        </tr>
                    </thead>
                    <tbody id="stock_ledger">

                    </tbody>
                    <tfoot id="stock_foot">
                        <th colspan="5"></th>
                        <th id="qty"></th>
                        <th id="issue"></th>
                        <th>Balance</th>
                        <th id="balance"></th>

                    </tfoot>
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
        document.addEventListener('DOMContentLoaded', function () {
        // Set "From Date" to 1 June 2024
        const fromDate = '2024-06-01';

        // Set "To Date" to today + 1 day
        const today = new Date();
        today.setDate(today.getDate() + 1);
        const toDate = today.toISOString().split('T')[0];

        // Apply values
        document.getElementById('from_date').value = fromDate;
        document.getElementById('to_date').value = toDate;
    });
        $('#item_list').change(function() {
            // Show date range inputs when item is selected
            $('.date-range-container').show();
        });

        $('#apply_filter').click(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: '/item/ledger',
                type: 'POST',
                data: {
                    item_code: $('#item_list').val(),
                    from_date: $('#from_date').val(),
                    to_date: $('#to_date').val()
                },
                beforeSend: function() {
                    $('.loader').show();
                },
                complete: function() {
                    $('.loader').hide();
                },
                success: function(response) {
                    let html = '';
                    if (response.status) {
                
                if(response.opening != 0)  
                {
 html += `<tr>
                        <td colspan="6"></td>
                        <td ><strong>OPENING BALANCE</strong></td>
                        <td ><strong>${response.opening}</strong>   </td>
                        

                        
                    </tr>`;
                }      // Add opening balance row


                        // Add ledger entries
                        response.query.forEach((entry, index) => {
                            html += `<tr>
                        <td>${index + 1}</td>
                        <td>${entry.item_code}</td>
                        <td>${entry.item}</td>
                        <td>${entry.received_qty}</td>
                        <td>${entry.issue_qty}</td>
                       <td>
  ${new Date(entry.entry_date).toLocaleDateString('en-GB', {
    day: 'numeric',
    month: 'short',
    year: 'numeric'
  }).replace(/ /g, '-')}
</td>
                        <td>${entry.tag}</td>
                        <td>${entry.balance}</td>
                    </tr>`;
                        });

                        // Add closing balance row

                    } else {
                        html = '<tr><td colspan="9">No data found</td></tr>';
                    }

                    $('#stock_ledger').html(html);
                    $('.table-responsive').css('display', 'block');
                }
            });
        });
    </script>



@endsection
