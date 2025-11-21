@extends('layout.finance_main')

@section('main')
    <style>
        table {
            font-size: 12px;
            font-weight: 600;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {

            color: #212529 !important;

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

        table {
            font-size: 10px !important;
        }
    </style>


    <div class="card">
        <div class="card-header">
            <h5>GENERAL LEDGER WITHOUT OPENING</h5>
        </div>
        <div class="card-body">
            <form id="filterForm">
                <div class="row">
                    <!-- From Date -->
                    <div class="col-md-3">
                        <label for="from_date">From Date:</label>
                        <input type="date" id="from_date" name="from_date" class="form-control">
                    </div>

                    <!-- To Date -->
                    <div class="col-md-3">
                        <label for="to_date">To Date:</label>
                        <input type="date" id="to_date" name="to_date" class="form-control">
                    </div>

                    <!-- Detail Account (Multiple Select) -->
                    <div class="col-md-10">
                        <label for="detail_account_id">SUB GL Account / Vendor:</label>
                        <select style="color: black" id="detail_account_id" name="detail_account_id[]"
                            class="form-control select2" multiple>
                            @foreach ($detailAccounts as $account)
                                <option value="{{ $account->detail_account_id }}">{{ $account->detail_account_title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Search Button -->
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table id="transactionTable" class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>TRANSACTION DATE</th>
                            <th>TRANSACTION ID</th>
                            <th>VOUCHER TYPE</th>
                            <th style="min-width: 150px">DETAIL NARRATION</th>
                            <th>CHEQUE NO</th>
                            <th>DR</th>
                            <th>CR</th>
                            <th>BALANCE</th>
                            <th>PAY TO</th>
                            <th>STUDENT ID</th>
                            <th>DETAIL ACCOUNT</th>
                            <th>GENERAL REMARKS</th>
                            <th>ISSUE VOUCHER NO</th>
                            <th>PROJECT</th>
                            <th>FACULTY</th>
                            <th>DEPARTMENT</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <div class="loader"></div>
@endsection


@section('script')
    <!-- Load Select2, DataTables & Buttons Extension -->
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
            $('.select2').select2(); // Initialize Select2

            let table = $('#transactionTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('transactions.data') }}",
                    beforeSend: function() {
                        $('.loader').show();
                    },
                    complete: function() {
                        $('.loader').hide();
                    },
                    data: function(d) {
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                        d.detail_account_id = $('#detail_account_id').val();
                    }
                },
                columns: [{
                        data: 'transaction_date',
                        render: function(data) {
                            if (data) {
                                let date = new Date(data);
                                let day = date.getDate().toString().padStart(2, '0');
                                let month = date.toLocaleString('en-GB', {
                                    month: 'short'
                                });
                                let year = date.getFullYear().toString().slice(-2);
                                return `${day}-${month}-${year}`;
                            }
                            return '';
                        }
                    },
                    {
                        data: 'transaction_id',
                        render: function(data) {
                            if (data) {
                                return `<a href="{{ route('transaction-show', ':id') }}" target="_blank">${data}</a>`
                                    .replace(':id', data);
                            }
                            return '';
                        }
                    },
                    {
                        data: 'voucher_type'
                    },
                    {
                        data: 'detail_narration'
                    },
                    {
                        data: 'cheque_no'
                    },
                    {
                        data: 'dr'
                    },
                    {
                        data: 'cr'
                    },
                    {
                        data: 'balance'
                    },
                    {
                        data: 'pay_to'
                    },
                    {
                        data: 'student_id'
                    },
                    {
                        data: 'title'
                    },
                    {
                        data: 'general_remarks'
                    },
                    {
                        data: 'issued_voucher_no'
                    },
                    {
                        data: 'project'
                    },
                    {
                        data: 'faculty'
                    },
                    {
                        data: 'department'
                    }
                ],
                lengthMenu: [
                    [10, 25, 100, -1],
                    [10, 25, 100, "All"]
                ],
                dom: 'Blfrtip',
                order: [
                    [7, "desc"]
                ],
                buttons: [{
                    extend: 'excelHtml5',
                    text: 'Download Excel',
                    className: 'btn btn-success',
                    exportOptions: {
                        columns: ':visible'
                    }
                }]
            });

            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
                table.ajax.reload();
            });
        });
    </script>
@endsection
