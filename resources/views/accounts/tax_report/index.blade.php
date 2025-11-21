@extends('layout.finance_main')
@section('title', 'Tax E payment Report')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">
    </head>
    </head>

    <style>

        tbody tr td{

            text-align: left;
            font-weight: 400
        }
        table tbody td:nth-child(7), table tbody td:nth-child(8){
    text-align: right; /* Right-align for the Tax Amount column (13th column) */
}
    </style>
    
    <div class="card">

        <div class="card-body">
            <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateModalLabel">Update Transactions</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="updateTransactionForm">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="transaction_ids">Transaction IDs (comma-separated)</label>
                                            <input type="text" class="form-control" id="transaction_ids" name="transaction_ids" required>
                                        </div>
                                    </div>
                                   
                                </div>
                            
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="psid">PSID (*)</label>
                                            <input type="text" class="form-control" id="psid" name="psid" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="cpr">CPR (*)</label>
                                            <input type="text" class="form-control" id="cpr" name="cpr" required>
                                        </div>
                                    </div>
                                  
                                </div>
                            
                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="city">City (*)</label>
                                            <input type="text" class="form-control" id="city" name="city" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="bank">Bank (*)</label>
                                            <input type="text" class="form-control" id="bank" name="bank" required>
                                        </div>
                                    </div>
                                    
                                </div>
                            
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="cheque_no">Cheque No</label>
                                            <input type="text" class="form-control" id="cheque_no" name="cheque_no" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payment_date">Payment Date (*)</label>
                                            <input type="date" class="form-control" id="payment_date" name="payment_date" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-end">
                                        <button type="button" id="submit_button" class="btn btn-primary w-100">Submit</button>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h1>Tax E-Payment Report</h1>
                <!-- Date Range Inputs -->
                <form id="filter-form">
                    <label for="from_date">From Date:</label>
                    <input class="form-control col-md-3" type="date" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                        id="from_date" name="from_date" required>

                    <label for="to_date">To Date:</label>
                    <input class="form-control  col-md-3" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                        type="date" id="to_date" name="to_date" required>

                    <button class="btn btn-primary" type="submit">Filter</button>
                </form>
                <div class="table-responsive m-t-40">
                    <!-- DataTable -->
                    <button class="btn btn-success" data-toggle="modal" data-target="#updateModal">Update PSID AND CPR</button>
                    <table id="tax-report-table"
                        class="display nowrap text-center table table-hover table-striped table-bordered"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Transaction ID</th>
                                <th>Transaction Date</th>
                                <th>Tax Year</th>
                                <th>Party Code</th>
                                <th>Party Name</th>
                                <th>Tax Payment Category</th>
                                <th>Tax Payment Nature</th>
                                <th>Head Tax Section</th>

                                <th>Tax Section</th>
                                <th>Tax Code</th>
                                <th>Tax Rate</th>
                                <th>Taxable Amount</th>
                                <th>Tax Amount</th>

                                <th>CNIC</th>
                                <th>NTN No</th>
                                <th>FTN No</th>
                                <th>City</th>
                                <th>Address</th>
                                <th>Cheque No</th>
                                <th>Clearing Date</th>
                            </tr>
                        </thead>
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
    <script src="https://cdn.datatables.net/colvis/1.1.2/js/dataTables.colVis.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.colVis.min.js"></script>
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
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
<script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

<!-- Include DataTables SearchPanes CSS and JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/searchpanes/2.2.0/css/searchPanes.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/searchbuilder/1.6.0/css/searchBuilder.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.1/css/dataTables.dateTime.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/colreorder/1.7.0/css/colReorder.dataTables.min.css">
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
<script src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
</script>
<!-- Clock Plugin JavaScript -->
<script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

<!-- Date Picker Plugin JavaScript -->
<script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<!-- Date range Plugin JavaScript -->
<script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>


<!-- start - This is for export functionality only -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/colreorder/1.7.0/js/dataTables.colReorder.min.js"></script>
    {{-- <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script> --}}
  
    <script>
      $(document).ready(function() {

        $('#submit_button').on('click', function(e) {
    e.preventDefault();
    let formData = $('#updateTransactionForm').serialize();

    $.ajax({
        url: '{{ route("psid.update") }}', // Your Laravel route
        type: 'POST',
        data: formData,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        success: function(response) {
            if (response.status) {
                alert('Transactions updated successfully!');
                $('#updateModal').modal('hide').removeClass('show');
                $('.modal-backdrop').remove();
                $('#tax-report-table').DataTable().ajax.reload();
            } else {
                alert(response.message); // Show alert if status is false
            }
        },
        error: function(xhr, status, error) {
            alert('Something went wrong. Please try again.');
        }
    });
});


    const table = $('#tax-report-table').DataTable({
        processing: true,
        serverSide: true,
        colReorder: true,  // Enable Column Reordering
        dom: 'Blfrtip',
        buttons: [
            'copy',
            {
                extend: 'excel',
                exportOptions: { columns: ':visible' }
            },
            {
                extend: 'colvis',
                collectionLayout: 'dt-button-collection',
                collectionTitle: 'Column visibility control'
            }
        ],
        lengthMenu: [
            [10, 25, 50, 100, 500, 1000, 5000, -1],
            [10, 25, 50, 100, 500, 1000, 5000, "All"]
        ],
        ajax: {
            url: '{{ route('transactions.data') }}',
            data: function(d) {
                d.from_date = $('#from_date').val();
                d.to_date = $('#to_date').val();
            }
        },
        columns: [
            { data: 'project', name: 'project' },
            { data: 'transaction_id', name: 'transaction_id' },
            { data: 'transaction_date', name: 'transaction_date' },
            { data: 'tax_year', name: 'tax_year' },
            { data: 'party_code', name: 'party_code', visible: false },
            { data: 'party_name', name: 'party_name' },
            { data: 'tax_payment_category', name: 'tax_payment_category', visible: false },
            { data: 'tax_payment_nature', name: 'tax_payment_nature', visible: false },
            { data: 'head_of_tax_section', name: 'head_of_tax_section', visible: false },
            { data: 'tax_section', name: 'tax_section' },
            { data: 'tax_code', name: 'tax_code', visible: false },
            { data: 'tax_rate', name: 'tax_rate', visible: false },
            { data: 'taxable_amount', name: 'taxable_amount' },
            { data: 'tax_amount', name: 'tax_amount' },
            { data: 'cnic', name: 'cnic', visible: false },
            { data: 'ntn_no', name: 'ntn_no', visible: false },
            { data: 'ftn_no', name: 'ftn_no', visible: false },
            { data: 'city', name: 'city', visible: false },
            { data: 'address', name: 'address', visible: false },
            { data: 'cheque_no_display', name: 'cheque_no_display', visible: false },
            { data: 'clearing_date', name: 'clearing_date', visible: false },
        ],
        initComplete: function() {
            $(".loader").hide();
        },
        drawCallback: function(settings) {
            if (settings.jqXHR == null) {
                $(".loader").show();
            } else {
                $(".loader").hide();
            }
        }
    });

    // Filter form submission
    $('#filter-form').on('submit', function(e) {
        e.preventDefault();
        table.ajax.reload();
    });
});

    </script>

@endsection
