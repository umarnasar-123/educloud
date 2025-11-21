@extends('layout.finance_main')
@section('title', 'REQUEST FOR ADVANCE ADJUSTMENT')

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #333f4f;
            --secondary-color: #2d3744;
            --accent-color: #e74c3c;
            --light-gray: #f8f9fa;
            --dark-gray: #343a40;
            --border-radius: 6px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card {
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            border: none;
        }

        .form-head {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-bottom: 2rem;
        }

        .form-head h4 {
            margin: 0.5rem 0;
            font-weight: 600;
        }

        .form-control {
            border-radius: var(--border-radius);
            border: 1px solid #ced4da;
            transition: border-color 0.3s, box-shadow 0.3s;
            height: calc(2.25rem + 8px);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: var(--border-radius);
            padding: 8px 20px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            border-radius: var(--border-radius);
        }

        .btn-success {
            border-radius: var(--border-radius);
        }

        .table {
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }

        .table tbody tr:nth-child(even) {
            background-color: var(--light-gray);
        }

        .file-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .file-preview {
            position: relative;
            width: 120px;
            height: 120px;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }

        .file-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .file-preview .file-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px;
            font-size: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-preview .file-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            font-size: 2rem;
            color: var(--dark-gray);
            background-color: var(--light-gray);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .action-buttons .btn {
            margin-right: 5px;
            padding: 5px 10px;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-color);
        }

        .input-group-text {
            background-color: var(--light-gray);
            border-radius: var(--border-radius) 0 0 var(--border-radius);
        }

        .select2-container--default .select2-selection--single {
            height: calc(2.25rem + 8px);
            border-radius: var(--border-radius);
            border: 1px solid #ced4da;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: calc(2.25rem + 6px);
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(2.25rem + 6px);
        }

        .alert {
            border-radius: var(--border-radius);
        }
    </style>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                @if (session()->has('status'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session()->get('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session()->get('errors') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="form-head mb-4 text-center">
                <h4>Accounting Management System</h4>
                <h4>Hamdard University</h4>
                <h4>@yield('title')</h4>
            </div>

            <div class="card-body">
                <div class="d-flex justify-content-between mb-4">
                    <div>
                        <a href="{{ route('advance_payment.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2 mr-3""></i>Create New
                        </a>
                    </div>
                    <div>
                        <button id="save" class="btn btn-primary me-2"
                            @if (isset($data->id)) style="display:none;" @endif>
                            <i class="fas fa-save me-2 mr-3"></i>Save
                        </button>
                        <button id="update" class="btn btn-primary"
                            @if (!isset($data->id)) style="display:none;" @endif>
                            <i class="fas fa-sync-alt me-2"></i>Update
                        </button>
                    </div>
                </div>

                <form id="advance_payment_form" class="needs-validation" novalidate>
                    @csrf
                    <input type="hidden" id="id" name="id" value="{{ isset($data->id) ? $data->id : '' }}">

                    <div class="row ">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="rfaa_no" class="form-label">RFAA NO:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                    <input type="text" id="rfaa_no" name="rfaa_no"
                                        value="{{ isset($data->rfap_no) ? $data->rfap_no : 'AUTO GENERATED ID' }}"
                                        placeholder="AUTO GENERATED ID" class="form-control" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="rfap_no" class="form-label">Load Existing RFAP:</label>
                                <div class="input-group">
                                    <select id="rfap_no" name="rfap_no" class="form-control select2">
                                        <option value="">--- Select RFAP ---</option>
                                        @foreach ($data as $adjust)
                                            <option value="{{ $adjust->rfap_no }}">{{ $adjust->rfap_no }}</option>
                                        @endforeach
                                    </select>
                                    <button id="load" type="button" class="btn btn-primary">
                                        <i class="fas fa-search me-1"></i> Load
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date" class="form-label">Invoice Date:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                    @php
                                        if (isset($data->rfap_date)) {
                                            $Date = $data->rfap_date
                                                ? \DateTime::createFromFormat('Y-m-d H:i:s', $data->rfap_date)
                                                : null;
                                            $Date = $Date ? $Date->format('Y-m-d') : '';
                                        }
                                    @endphp
                                    <input type="date" id="date" name="date"
                                        value="{{ isset($Date) ? $Date : '' }}" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date" class="form-label">Invocie NO:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="far fa-invoice-alt"></i></span>
                                    <input type="text" id="invoice_no" name="invoice_no" value=""
                                        placeholder="enter invoice no" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row ">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="company_code" class="form-label">Company:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                                    <select id="company_code" name="company_code" class="form-control select2" required>
                                        <option value="">--- Select Company ---</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="emp_code" class="form-label">Employee:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
                                    <select id="emp_code" name="emp_code" class="form-control select2" required>
                                        <option value="">--- Select Employee ---</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="advance_account" class="form-label">Advance Account:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-wallet"></i></span>
                                    <input type="text" id="advance_account" name="advance_account"
                                        class="form-control" readonly>
                                    <input type="hidden" id="advance_account_id" name="advance_account_id"
                                        class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row ">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="advance_amount" class="form-label">Advance Amount:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                    <input type="number" id="advance_amount" name="advance_amount" value="0"
                                        class="form-control" min="0" step="0.01" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="expense_amount" class="form-label">Expensed Amount:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-receipt"></i></span>
                                    <input type="number" id="expense_amount" name="expense_amount" value="0"
                                        class="form-control" min="0" step="0.01" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="balance_amount" class="form-label">Balance Amount:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calculator"></i></span>
                                    <input type="number" id="balance_amount" name="balance_amount" value="0"
                                        class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row ">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="attachments" class="form-label">Upload Supporting Documents:</label>
                                <div class="custom-file">
                                    <input type="file" id="attachments" name="attachments[]" class="form-control"
                                        multiple>
                                </div>

                                <div id="file_preview" class="file-preview-container mt-3"></div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row ">
                        <div class="col-md-12">
                            <h5 class="section-title">Adjustment Items</h5>
                            <button type="button" id="add_row" class="btn btn-success mb-3">
                                <i class="fas fa-plus-circle me-2"></i> Add Row
                            </button>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="item_table">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th width="15%">Institute</th>
                                            <th width="15%">Department</th>
                                            <th width="15%">Item</th>
                                            <th width="8%">Qty</th>
                                            <th width="12%">Unit Price</th>
                                            <th width="12%">Total Amount</th>
                                            <th width="15%">Description</th>
                                            <th width="8%">Action</th>
                                        </tr>
                                    </thead>
                                    @php
                                        $institute = DB::table('acc_institute')
                                            ->select('institute_code', 'faculty_code')
                                            ->get();
                                        $department = DB::table('acc_department')->get();
                                        $items = DB::table('acc_items')
                                            ->where('manual_fa_flag', 'Y')
                                            ->orwhere('inventory_flag', 'Y')
                                            ->get();
                                    @endphp
                                    <tbody id="item_table_body">
                                        <tr>
                                            <td>
                                                <select class="form-control select2 institute" name="institute[]"
                                                    required>
                                                    <option value="">Select Institute</option>
                                                    @foreach ($institute as $ins)
                                                        <option data-faculty="{{ $ins->faculty_code }}"
                                                            value="{{ $ins->institute_code }}">
                                                            {{ $ins->institute_code }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control select2 department" name="department[]"
                                                    required>
                                                    <option value="">Select Department</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control select2" name="item[]" required>
                                                    <option value="">Select Item</option>
                                                    @foreach ($items as $item)
                                                        <option value="{{ $item->item_code }}">{{ $item->item }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="qty[]" class="form-control qty"
                                                    value="0" min="0" required>
                                            </td>
                                            <td>
                                                <input type="number" name="unit_price[]" class="form-control unit_price"
                                                    value="0" min="0" step="0.01" required>
                                            </td>
                                            <td>
                                                <input type="number" name="total_amount[]"
                                                    class="form-control total_amount" value="0" readonly>
                                            </td>
                                            <td>
                                                <input type="text" name="description[]" class="form-control">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove_row">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="5" class="text-end"><strong>Grand Total:</strong></td>
                                            <td>
                                                <input type="text" id="grand_total" class="form-control fw-bold"
                                                    readonly>
                                            </td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2

            // Form submission handlers
            $('#save, #update').click(function(e) {
                e.preventDefault();

                // Validate form before submission
                if (!validateForm()) {
                    return false;
                }

                // Prepare form data including file attachments
                let formData = new FormData($('#advance_payment_form')[0]);

                // Add only valid, non-empty items to formData
                let itemIndex = 0;
                $('#item_table_body tr').each(function() {
                    let row = $(this);
                    let institute = row.find('.institute').val();
                    let department = row.find('.department').val();
                    let item = row.find('select[name="item[]"]').val();

                    // Only include rows that have values in required fields
                    if (institute && department && item) {
                        formData.append(`items[${itemIndex}][institute]`, institute);
                        formData.append(`items[${itemIndex}][department]`, department);
                        formData.append(`items[${itemIndex}][item]`, item);
                        formData.append(`items[${itemIndex}][qty]`, row.find('.qty').val());
                        formData.append(`items[${itemIndex}][unit_price]`, row.find('.unit_price')
                            .val());
                        formData.append(`items[${itemIndex}][total_amount]`, row.find(
                            '.total_amount').val());
                        formData.append(`items[${itemIndex}][description]`, row.find(
                            'input[name="description[]"]').val());
                        itemIndex++;
                    }
                });

                // Determine if this is a save or update

                let url =
                    '{{ route('advance_adjustment.store') }}';
                let method = 'POST';

                // Show loading indicator
                let submitButton = $(this);
                let originalText = submitButton.html();
                submitButton.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled',
                    true);

                // AJAX submission
                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        submitButton.html(originalText).prop('disabled', false);

                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonColor: '#3085d6',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        '{{ route('advance_adjustment.create') }}';
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message,
                                confirmButtonColor: '#3085d6',
                            });
                        }
                    },
                    error: function(xhr) {
                        submitButton.html(originalText).prop('disabled', false);

                        let errorMessage = 'An error occurred while processing your request.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += value + '<br>';
                            });
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            html: errorMessage,
                            confirmButtonColor: '#3085d6',
                        });
                    }
                });
            });

            // Form validation function
            function validateForm() {
                let isValid = true;
                let errorMessages = [];

                // Reset validation styles
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                // Validate main form fields
                if (!$('#date').val()) {
                    $('#date').addClass('is-invalid');
                    errorMessages.push('Date is required');
                    isValid = false;
                }

                if (!$('#company_code').val()) {
                    $('#company_code').addClass('is-invalid');
                    errorMessages.push('Company is required');
                    isValid = false;
                }

                if (!$('#emp_code').val()) {
                    $('#emp_code').addClass('is-invalid');
                    errorMessages.push('Employee is required');
                    isValid = false;
                }

                if (!$('#advance_account').val()) {
                    $('#advance_account').addClass('is-invalid');
                    errorMessages.push('Advance account is required');
                    isValid = false;
                }

                let advanceAmount = parseFloat($('#advance_amount').val());
                if (isNaN(advanceAmount)) {
                    $('#advance_amount').addClass('is-invalid');
                    errorMessages.push('Advance amount must be a valid number');
                    isValid = false;
                }

                let expenseAmount = parseFloat($('#expense_amount').val());
                if (isNaN(expenseAmount)) {
                    $('#expense_amount').addClass('is-invalid');
                    errorMessages.push('Expense amount must be a valid number');
                    isValid = false;
                }

                // Validate at least one attachment
                if ($('#attachments')[0].files.length === 0) {
                    $('#attachments').addClass('is-invalid');
                    errorMessages.push('At least one supporting document is required');
                    isValid = false;
                }

                // Validate items
                let itemRows = $('#item_table_body tr');
                if (itemRows.length === 0) {
                    errorMessages.push('At least one item is required');
                    isValid = false;
                }

                itemRows.each(function(index) {
                    let row = $(this);

                    if (!row.find('.institute').val()) {
                        row.find('.institute').addClass('is-invalid');
                        errorMessages.push(`Row ${index + 1}: Institute is required`);
                        isValid = false;
                    }

                    if (!row.find('.department').val()) {
                        row.find('.department').addClass('is-invalid');
                        errorMessages.push(`Row ${index + 1}: Department is required`);
                        isValid = false;
                    }

                    if (!row.find('select[name="item[]"]').val()) {
                        row.find('select[name="item[]"]').addClass('is-invalid');
                        errorMessages.push(`Row ${index + 1}: Item is required`);
                        isValid = false;
                    }

                    let qty = parseFloat(row.find('.qty').val());
                    if (isNaN(qty) || qty <= 0) {
                        row.find('.qty').addClass('is-invalid');
                        errorMessages.push(`Row ${index + 1}: Quantity must be greater than 0`);
                        isValid = false;
                    }

                    let unitPrice = parseFloat(row.find('.unit_price').val());
                    if (isNaN(unitPrice) || unitPrice <= 0) {
                        row.find('.unit_price').addClass('is-invalid');
                        errorMessages.push(`Row ${index + 1}: Unit price must be greater than 0`);
                        isValid = false;
                    }

                    let description = row.find('input[name="description[]"]').val();
                    if (!description || description.length < 1 || description.length > 100) {
                        row.find('input[name="description[]"]').addClass('is-invalid');
                        errorMessages.push(
                            `Row ${index + 1}: Description must be between 1-100 characters`);
                        isValid = false;
                    }
                });

                // Show all validation errors at once
                if (!isValid) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        html: errorMessages.join('<br>'),
                        confirmButtonColor: '#3085d6',
                    });
                }

                return isValid;
            }
            $('.select2').select2({
                width: '100%',
                placeholder: "Select an option",
                allowClear: true
            });

            // File preview handler
            $('#attachments').on('change', function() {
                $('#file_preview').empty();
                const files = this.files;

                if (files.length > 0) {
                    Array.from(files).forEach(file => {
                        let fileType = file.type;
                        let filePreview = $('<div class="file-preview"></div>');

                        if (fileType.startsWith('image/')) {
                            let reader = new FileReader();
                            reader.onload = function(e) {
                                filePreview.append(
                                    `<img src="${e.target.result}">
                                     <div class="file-info">${file.name}</div>`
                                );
                            };
                            reader.readAsDataURL(file);
                        } else {
                            let iconClass = 'fa-file';
                            if (fileType.includes('pdf')) iconClass = 'fa-file-pdf';
                            else if (fileType.includes('word')) iconClass = 'fa-file-word';
                            else if (fileType.includes('excel')) iconClass = 'fa-file-excel';

                            filePreview.append(
                                `<div class="file-icon">
                                    <i class="fas ${iconClass}"></i>
                                 </div>
                                 <div class="file-info">${file.name}</div>`
                            );
                        }

                        $('#file_preview').append(filePreview);
                    });
                }
            });

            // Calculate row total
            function calculateRowTotal(row) {
                let qty = parseFloat(row.find('.qty').val()) || 0;
                let unitPrice = parseFloat(row.find('.unit_price').val()) || 0;
                let total = qty * unitPrice;
                row.find('.total_amount').val(total.toFixed(2));
            }

            // Calculate grand total
            function calculateGrandTotal() {
                let total = 0;
                $('.total_amount').each(function() {
                    total += parseFloat($(this).val()) || 0;
                });
                $('#grand_total').val(total.toFixed(2));
            }

            // Calculate balance
            function calculateBalance() {
                let advance = parseFloat($('#advance_amount').val()) || 0;
                let expense = parseFloat($('#expense_amount').val()) || 0;
                let balance = advance - expense;
                $('#balance_amount').val(balance.toFixed(2));
            }

            // Event handlers
            $(document).on('input', '.qty, .unit_price', function() {
                let row = $(this).closest('tr');
                calculateRowTotal(row);
                calculateGrandTotal();
            });

            $(document).on('click', '.remove_row', function() {
                $(this).closest('tr').remove();
                calculateGrandTotal();
            });

            $('#advance_amount, #expense_amount').on('input', calculateBalance);

            // Cache all departments from Blade
            let allDepartments = @json($department);

            // Handle institute change to filter departments by faculty code
            $(document).on('change', '.institute', function() {
                let row = $(this).closest('tr');
                let facultyCode = $(this).find('option:selected').data('faculty');
                let departmentSelect = row.find('.department');

                departmentSelect.empty().append('<option value="">Select Department</option>');

                allDepartments.forEach(dept => {
                    if (dept.faculty_code == facultyCode) {
                        departmentSelect.append(
                            `<option value="${dept.department_code}">${dept.department_name}</option>`
                        );
                    }
                });

                departmentSelect.trigger('change');
            });

            // Track last selected institute and department
            let lastInstitute = '';
            let lastFaculty = '';
            let lastDept = '';

            // Store values on change
            $(document).on('change', '.institute', function() {
                lastInstitute = $(this).val();
                lastFaculty = $(this).find('option:selected').data('faculty');
            });

            $(document).on('change', '.department', function() {
                lastDept = $(this).val();
            });

            // Add new row and pre-fill last institute/department
            $('#add_row').click(function() {
                let newRow = $(`<tr>
                    <td>
                        <select class="form-control select2 institute" name="institute[]" required>
                            <option value="">Select Institute</option>
                            @foreach ($institute as $ins)
                            <option data-faculty="{{ $ins->faculty_code }}" value="{{ $ins->institute_code }}">
                                {{ $ins->institute_code }}
                            </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select class="form-control select2 department" name="department[]" required>
                            <option value="">Select Department</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control select2" name="item[]" required>
                            <option value="">Select Item</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->item_code }}">{{ $item->item }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" name="qty[]" class="form-control qty" value="0" min="0" required>
                    </td>
                    <td>
                        <input type="number" name="unit_price[]" class="form-control unit_price" value="0" min="0" step="0.01" required>
                    </td>
                    <td>
                        <input type="number" name="total_amount[]" class="form-control total_amount" value="0" readonly>
                    </td>
                    <td>
                        <input type="text" name="description[]" class="form-control">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm remove_row">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>`);

                $('#item_table_body').append(newRow);
                $('.select2').select2(); // Re-initialize for new elements

                // Auto-select previous institute
                let instituteSelect = newRow.find('.institute');
                if (lastInstitute) {
                    instituteSelect.val(lastInstitute).trigger('change');
                }

                // Wait a bit to let change trigger then select department
                setTimeout(() => {
                    if (lastDept) {
                        newRow.find('.department').val(lastDept).trigger('change');
                    }
                }, 100);
            });

            // Load button click handler
            $('#load').click(function(e) {
                e.preventDefault();
                let selectedRfap = $('#rfap_no').val();
                if (!selectedRfap) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: 'Please select an RFAP No',
                        confirmButtonColor: '#3085d6',
                    });
                    return;
                }

                $.ajax({
                    url: '{{ route('advance_payment.get_by_rfap') }}',
                    method: 'GET',
                    data: {
                        rfap_no: selectedRfap
                    },
                    beforeSend: function() {
                        // Show loading indicator
                        $('#load').html(
                            '<i class="fas fa-spinner fa-spin"></i> Loading...');
                    },
                    success: function(response) {
                        $('#load').html('<i class="fas fa-search me-1"></i> Load');

                        if (response.success && response.data) {
                            let data = response.data;

                            $('#rfap_no').val(data.rfap_no).trigger('change');
                            // $('#date').val(data.rfap_date.split(" ")[
                            //     0]); // Format YYYY-MM-DD
                            $('#company_code').html(
                                `<option value="${data.company_code}" selected>${data.company_code}</option>`
                            ).trigger('change');
                            $('#emp_code').html(
                                `<option value="${data.emp_id}" selected>${data.emp_id}</option>`
                            ).trigger('change');
                            $('#advance_account').val(data.sub_gl_acc).trigger('change');
                            $('#advance_account_id').val(data.sub_gl_acc_code).trigger(
                                'change');

                            $('#advance_amount').val(data.advance_amount);

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'RFAP data loaded successfully',
                                confirmButtonColor: '#3085d6',
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'RFAP data not found!',
                                confirmButtonColor: '#3085d6',
                            });
                        }
                    },
                    error: function(xhr) {
                        $('#load').html('<i class="fas fa-search me-1"></i> Load');
                        console.error(xhr.responseText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error occurred while fetching RFAP data.',
                            confirmButtonColor: '#3085d6',
                        });
                    }
                });
            });

            // Form validation
            (function() {
                'use strict';
                window.addEventListener('load', function() {
                    var forms = document.getElementsByClassName('needs-validation');
                    var validation = Array.prototype.filter.call(forms, function(form) {
                        form.addEventListener('submit', function(event) {
                            if (form.checkValidity() === false) {
                                event.preventDefault();
                                event.stopPropagation();
                            }
                            form.classList.add('was-validated');
                        }, false);
                    });
                }, false);
            })();
        });
    </script>
@endsection
