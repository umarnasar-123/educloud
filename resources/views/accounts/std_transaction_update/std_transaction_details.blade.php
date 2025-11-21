@extends('layout.main')
@section('title', 'Student Transactions Details')

@section('main')

    <style>
        table {
            table-layout: fixed;
            width: 100%;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .text-nowrap {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        thead th {
            position: sticky;
            top: 0;
            z-index: 2;
        }

        #transaction thead tr th {
            border: 1px solid #fff !important;
            background: #333f4f !important;
            color: #fff !important;
            font-size: 10px !important;
            padding: 5px;
            font-weight: 600;
        }

        #transaction tbody tr td {
            border: 1px solid #333F4F !important;
            font-size: 9px;
            padding: 5px;
            font-weight: 600;
        }

        #transaction tfoot tr td {
            border: 1px solid #fff !important;
            background: #333f4f !important;
            color: #fff !important;
            font-size: 10px !important;
            padding: 5px;
            font-weight: 600;
        }

        .Btn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 2s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        .Btn {
            background: #333F4F;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .emp_img:hover {
            transform: scale(1.5);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: .3s ease-in !important;
        }

        .hod_img:hover {
            transform: scale(1.5);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: .3s ease-in !important;
        }

        label {
            font-weight: 600 !important;
        }

        .btn-clr {
            background-color: #00C292;
            color: #fff;
            transition: all 2s ease;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: all 2s ease;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 #00C292, 0 17px 50px 0 #00C292;
        }

        .btn-facebook:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid rgba(59 89 152);
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(59 89 152), 0 17px 50px 0 rgba(59 89 152);
        }

        .btn-linkedin:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid rgba(0 123 182);
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0 123 182), 0 17px 50px 0 rgba(0 123 182);
        }

        .card1:hover {
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
        }

        .showloader {
            display: block !important;
        }

        .loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .loader2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 10px solid #f3f3f3;
            border-top: 10px solid #00C292;
            border-radius: 50%;
            width: 80px;
            height: 80px;
            animation: spin 2s linear infinite;
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

    <div id="loader" class="loader-container2">
        <div class="loader2"></div>
    </div>

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>

        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Accounts</a></li>
                    <li class="breadcrumb-item"><a href="#">@yield('title')</a></li>

                </ol>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-lg-12 ">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                        style="border-bottom: 10px solid #343A40 !important;">

                        <div class="col-md-12">
                            <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                style="background-color: #343A40;">Student Transactions</h6>
                        </div>

                        <table class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                            width="100%">
                            <thead>
                                <tr>
                                    {{-- <th>S.No.</th> --}}
                                    <th>Transaction ID</th>
                                    <th>Transaction Date</th>
                                    <th>Voucher Type</th>
                                    <th>Issued Voucher No.</th>
                                    <th class="text-nowrap">Transaction Narration</th>
                                    <th>Ledger Type</th>
                                    <th>Student ID</th>
                                </tr>
                            </thead>

                            <tbody>
                                {{-- @foreach ($results as $key => $result) --}}
                                <tr>
                                    {{-- <td>{{ ++$key }}</td> --}}
                                    <td>{{ $result->transaction_id }}</td>
                                    <td>{{ \Carbon\Carbon::parse($result->transaction_date)->format('d-M-y') }}</td>
                                    <td>{{ $result->voucher_type }}</td>
                                    <td>{{ $result->issued_voucher_no }}</td>
                                    <td class="text-nowrap">{{ $result->transaction_narration ?? '' }}</td>
                                    <td>{{ $result->ledger_type ?? '' }}</td>
                                    <td>{{ $result->student_id }}</td>
                                </tr>
                                {{-- @endforeach --}}
                            </tbody>

                        </table>

                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                        style="border-bottom: 10px solid #343A40 !important;">

                        <div class="col-md-12">
                            <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                style="background-color: #343A40;">@yield('title')</h6>
                        </div>


                        <div style="margin-left: 0%;" class="row transaction_detail">
                            <div class="col-md-9">
                                <div class="table-responsive">
                                    <table id="transaction" class="" style="width:100%">
                                        <thead
                                            style="color: white;background-color: #16365c; position: sticky !important; top: 0px;">
                                            <tr>
                                                <th style="width: 50px;" class="header_sticky text-nowrap"></th>
                                                <th class="header_sticky text-nowrap">Detail Account</th>
                                                <th class="header_sticky text-nowrap">Student ID</th>
                                                <th class="header_sticky text-nowrap">DR</th>
                                                <th class="header_sticky text-nowrap">CR</th>
                                                <th class="header_sticky text-nowrap">Detail Narration</th>
                                            </tr>
                                        </thead>
                                        @php
                                            $total_dr = 0;
                                            $total_cr = 0;
                                        @endphp

                                        <tbody id="transaction-body">
                                            @foreach ($transaction_detils_by_id as $key => $value)
                                                <tr data-rowid="{{ $value->row_id }}">
                                                    <td>
                                                        <input type="checkbox" class="row-checkbox">
                                                    </td>
                                                    <td style="display: none;">
                                                        <input type="hidden" name="transaction_id[]" id="transaction_id"
                                                            value="{{ $value->transaction_id }}">
                                                        <input type="hidden" name="row_id[]" id="row_id"
                                                            value="{{ $value->row_id }}">

                                                    </td>
                                                    <td>
                                                        @php
                                                            $get_acc_title = DB::table('detail_chart_of_accounts')
                                                                ->where('detail_account_id', $value->detail_account_id)
                                                                ->first();
                                                        @endphp

                                                        {{ $value->detail_account_id }} -
                                                        {{ $get_acc_title->detail_account_title }}
                                                    </td>
                                                    <td>
                                                        <input class="text-nowrap" type="text" name="student_id[]"
                                                            value="{{ $value->student_id }}">
                                                    </td>
                                                    <td>
                                                        <input class="text-nowrap dr-field" type="number" name="dr[]"
                                                            value="{{ $value->dr }}">
                                                    </td>
                                                    <td>
                                                        <input class="text-nowrap cr-field" type="number" name="cr[]"
                                                            value="{{ $value->cr }}">
                                                    </td>
                                                    <td>
                                                        <input style="width: 195px;" class="text-nowrap" type="textarea"
                                                            name="detail_narration[]"
                                                            value="{{ $value->detail_narration ?? '' }}">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot id="transaction">
                                            <tr>
                                                <td>Total</td>
                                                <td></td>
                                                <td></td>
                                                <td id="total-dr">{{ $total_dr }}</td>
                                                <td id="total-cr">{{ $total_cr }}</td>
                                                <td></td>
                                            </tr>
                                            <tr style="background: #fff;">
                                                <td colspan="6">
                                                    {{-- <button type="button" class="btn btn-success" id="add-row">
                                                        Add Row
                                                    </button> --}}
                                                    <button type="button" class="btn btn-danger" id="remove-rows">
                                                        Remove Selected Rows
                                                    </button>
                                                    <button type="button" class="btn btn-primary" id="submit-transaction">
                                                        Submit
                                                    </button>

                                                </td>
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="row align-items-center m-1">
                                    <div class="col-12 mb-3">
                                        <label for="from_date" class="form-label">Transaction Date</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control trancastion_class_date"
                                                value="{{ date('d-M-y', strtotime($result->transaction_date)) }}"
                                                name="transaction_date" id="transaction_date_change" required>

                                            <input type="hidden" value="{{ $result->transaction_id }}"
                                                id="transaction_id_date_change">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" id="transaction_date_sec" class="btn btn-clr w-100">
                                            Apply
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </div>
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
            <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="http://localhost:8080/public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js"></script>
            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <script>
                $(document).ready(function() {
                    const maxRows = 50;

                    // Function to calculate totals
                    function calculateTotals() {
                        let totalDr = 0;
                        let totalCr = 0;

                        $('#transaction-body .dr-field').each(function() {
                            totalDr += parseFloat($(this).val()) || 0;
                        });

                        $('#transaction-body .cr-field').each(function() {
                            totalCr += parseFloat($(this).val()) || 0;
                        });

                        $('#total-dr').text(totalDr.toFixed(2));
                        $('#total-cr').text(totalCr.toFixed(2));
                    }

                    // Add row button click event
                    $('#add-row').on('click', function() {
                        const rowCount = $('#transaction-body tr').length;

                        if (rowCount >= maxRows) {
                            Swal.fire('Error', 'You cannot add more than 50 rows.', 'error');
                            return;
                        }

                        const lastRow = $('#transaction-body tr:last');
                        console.log('Last Row:', lastRow.html()); // Log the last row to confirm it is selected

                        // Exclude checkboxes from the check
                        const isRowFilled = lastRow.find('input:not([type="checkbox"]), textarea').toArray().some(
                            function(input) {
                                const value = $(input).val().trim();
                                console.log('Field value:', value); // Log each field's value to verify
                                return value !== ''; // Return true if at least one field is not empty
                            });

                        console.log('Is Row Filled:', isRowFilled); // Log the final result

                        if (!isRowFilled) {
                            Swal.fire('Error',
                                'Please fill in at least one field in the last row before adding a new one.',
                                'error');
                            return;
                        }

                        const newRow = `
                            <tr>
                                <td>
                                    <input type="checkbox" class="row-checkbox">
                                </td>
                                <td>
                                    <input class="text-nowrap" type="text" name="detail_account_id[]" value="">
                                </td>
                                <td>
                                    <input class="text-nowrap" type="text" name="student_id[]" value="">
                                </td>
                                <td>
                                    <input class="text-nowrap dr-field" type="number" name="dr[]" value="">
                                </td>
                                <td>
                                    <input class="text-nowrap cr-field" type="number" name="cr[]" value="">
                                </td>
                                <td>
                                    <input class="text-nowrap" type="textarea" name="detail_narration[]" value="">
                                </td>
                            </tr>
                        `;
                        $('#transaction-body').append(newRow);
                    });

                    // Remove rows button click event
                    $('#remove-rows').on('click', function() {
                        const selectedRows = $('#transaction-body .row-checkbox:checked').closest('tr');
                        const rowIds = selectedRows.map(function() {
                            return $(this).data('rowid'); // Assuming each row has a data-rowid attribute.
                        }).get(); // Collect the row IDs as an array.

                        if (rowIds.length === 0) {
                            Swal.fire('Error', 'No rows selected to remove.', 'error');
                            return;
                        }

                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'Do you want to remove the selected rows?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, remove them!',
                            cancelButtonText: 'No, keep them'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Send the AJAX request to the server.
                                $.ajax({
                                    url: '/transaction-detail/delete', // Replace with your controller route.
                                    method: 'POST',
                                    data: {
                                        rowIds: rowIds,
                                        _token: $('meta[name="csrf-token"]').attr(
                                            'content') // CSRF token for Laravel.
                                    },
                                    success: function(response) {
                                        if (response.success) {
                                            selectedRows
                                                .remove(); // Remove rows from the table.
                                            calculateTotals();
                                            Swal.fire('Removed!',
                                                'Selected rows have been removed.',
                                                'success');
                                        } else {
                                            Swal.fire('Error', response.message ||
                                                'An error occurred.', 'error');
                                        }
                                    },
                                    error: function() {
                                        Swal.fire('Error',
                                            'Failed to remove rows. Please try again.',
                                            'error');
                                    }
                                });
                            }
                        });
                    });

                    // Recalculate totals when Dr or Cr fields are changed
                    $('#transaction-body').on('input', '.dr-field, .cr-field', function() {
                        calculateTotals();
                    });

                    // Initial calculation of totals
                    calculateTotals();







                    $('#submit-transaction').click(function() {
                        // Collect data from each row
                        var transactionData = [];

                        $('#transaction-body tr').each(function() {
                            var row = $(this);
                            var rowData = {
                                transaction_id: row.find('input[name="transaction_id[]"]')
                                    .val(), // Add transaction_id here
                                row_id: row.find('input[name="row_id[]"]').val(),
                                student_id: row.find('input[name="student_id[]"]').val(),
                                dr: row.find('input[name="dr[]"]').val(),
                                cr: row.find('input[name="cr[]"]').val(),
                                detail_narration: row.find('input[name="detail_narration[]"]').val()
                            };
                            transactionData.push(rowData);
                        });

                        // Show SweetAlert for confirmation
                        Swal.fire({
                            title: 'Are you sure you want to update?',
                            text: 'This will update the Transaction Details.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, Update It!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // If user confirms, submit the data via AJAX
                                $.ajax({
                                    url: '/submit-transaction', // The URL where you want to submit data
                                    type: 'POST',
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        transaction_details: transactionData // Pass the collected data
                                    },
                                    success: function(response) {
                                        // Show success SweetAlert after successful submission
                                        Swal.fire(
                                            'Updated!',
                                            'Your Transaction Details have been updated successfully.',
                                            'success'
                                        );
                                    },
                                    error: function(xhr, status, error) {
                                        // Show error SweetAlert if something goes wrong
                                        Swal.fire(
                                            'Error!',
                                            'There was an error updating the Transaction Details.',
                                            'error'
                                        );
                                    }
                                });
                            }
                        });
                    });








                    $('#transaction_date_sec').on('click', function(e) {
                        e.preventDefault();

                        var transactionDate = $('#transaction_date_change').val();
                        var transactionId = $('#transaction_id_date_change').val();

                        // Check if date is changed
                        if (transactionDate === "") {
                            Swal.fire('Error', 'Please Select A Transaction Date!', 'error');
                            return;
                        }

                        $.ajax({
                            url: '{{ route('updateTransactionDate') }}',
                            type: 'POST',
                            data: {
                                transaction_date: transactionDate,
                                transaction_id: transactionId,
                                _token: '{{ csrf_token() }}' // CSRF token for Laravel
                            },
                            success: function(response) {
                                if (response.status == 'success') {
                                    Swal.fire('Success', 'Transaction Date Updated Successfully!',
                                        'success');
                                } else {
                                    Swal.fire('Error', 'No changes were made or something went wrong.',
                                        'error');
                                }
                            },
                            error: function(xhr, status, error) {
                                Swal.fire('Error', 'Something went wrong. Please try again!', 'error');
                            }
                        });
                    });

                    $(".trancastion_class_date").datepicker({
                        dateFormat: "dd-M-y", // Format for display
                        changeMonth: true, // Allow month selection
                        changeYear: true, // Allow year selection
                        yearRange: "1900:2100" // Optional: Adjust the range of years
                    });
                });
            </script>

        @endsection
