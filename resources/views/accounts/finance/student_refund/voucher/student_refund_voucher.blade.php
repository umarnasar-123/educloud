@extends('layout.finance_main')
@section('title', 'JOURNAL VOUCHER')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
        div#ui-datepicker-div {
            width: 350px;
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

        .t-Region-headerItems--title h2 {
            border-bottom-right-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }

        .font-weight-bold {
            font-weight: 600 !important;
        }

        .dataTables_scrollHeadInner table {
            width: 100% !important;
            max-width: 100% !important;
        }

        #example23_filter input.form-control.form-control-sm {
            border: 1px solid black;
        }

        table#example23 {
            width: 100% !important;
        }

        .dataTables_scrollHeadInner {
            width: 100% !important;
        }

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-2 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-md-3 {
            padding-bottom: 4px;
        }

        .col-sm-3 {
            padding-bottom: 4px;
        }

        .col-md-8 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .col-md-11 {
            max-width: 91%;
        }

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
        }

        .checkbox-th {
            display: flex;
            align-items: center;
        }

        .checkbox-th .line {
            flex-grow: 1;
            border-bottom: 1px solid #ccc;
            margin: 0 10px;
        }

        .checkbox-th input[type="checkbox"] {
            margin-right: 5px;
        }

        .form-input {
            width: 85%;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: left;
        }

        .select2 {
            text-align: left;
        }

        .button {
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: .875rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            color: #fff;
            background-color: #03a9f3;
            border-color: #03a9f3;
        }

        th {
            background-color: #333f4f !important;
        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;
        }

        .checkbox-wrapper {
            --borderColor: #16365c;
            --borderWidth: 0.1em !important;
            margin-block-end: 0.3em !important;
            margin-inline-start: 0.1em !important;
        }

        input#selectAllCheckbox {
            background: white;
        }

        .checkbox-wrapper input[type=checkbox] {
            -webkit-appearance: none;
            appearance: none;
            vertical-align: middle;
            background: transparent;
            font-size: 1.8em;
            border-radius: 0.125em;
            display: inline-block;
            border: var(--borderWidth) solid var(--borderColor);
            width: 0.75em;
            aspect-ratio: 1;
            position: relative;
        }

        .checkbox-wrapper input[type=checkbox]:before,
        .checkbox-wrapper input[type=checkbox]:after {
            content: "";
            position: absolute;
            background: var(--borderColor);
            width: calc(var(--borderWidth) * 3);
            height: var(--borderWidth);
            top: 50%;
            left: 10%;
            transform-origin: left center;
        }

        .checkbox-wrapper input[type=checkbox]:before {
            transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(0);
            transition: transform 200ms ease-in 200ms;
        }

        .checkbox-wrapper input[type=checkbox]:after {
            width: calc(var(--borderWidth) * 5);
            transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(0);
            transform-origin: left center;
            transition: transform 200ms ease-in;
        }

        .checkbox-wrapper input[type=checkbox]:checked:before {
            transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(1);
            transition: transform 200ms ease-in;
        }

        .checkbox-wrapper input[type=checkbox]:checked:after {
            width: calc(var(--borderWidth) * 5);
            transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(1);
            transition: transform 200ms ease-out 200ms;
        }

        .checkbox-wrapper input[type=checkbox]:focus {
            outline: calc(var(--borderWidth) / 2) dotted rgba(0, 0, 0, 0.25);
        }

        .quantity {
            display: inline-flex;
            border: 2px solid #3498db;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background-color: #333f4f;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 20px;
            width: 30px;
            height: 30px;
            text-align: center;
            transition: background-color 0.2s;
        }

        .quantity button:hover {
            background-color: #2980b9;
        }

        .input-box {
            width: 45px;
            text-align: left;
            border: none;
            padding: 8px 10px;
            font-size: 16px;
            outline: none;
            height: 30px;
            padding: 0px;
        }

        /* Hide the number input spin buttons */
        .input-box::-webkit-inner-spin-button,
        .input-box::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .input-box[type="number"] {
            -moz-appearance: textfield;
            text-align: center !important;
        }

        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 5px 5px;
            font-size: 10px;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .expened-text:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        input#input20 {
            width: 100px !important;
        }

        input#result0 {
            width: 100px !important;
        }

        .formbold-btn {
            text-align: left;
            font-size: 16px;
            border-radius: 6px;
            padding: 14px 32px;
            border: none;
            font-weight: 600;
            background-color: #6a64f1;
            color: white;
            cursor: pointer;
            width: 45%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .table thead tr th {
            font-size: 10px;
        }

        tbody tr td {
            font-size: 10px;
        }

        .fixed-header .page-wrapper,
        .fixed-layout .page-wrapper {
            padding-top: 17px !important;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.8);
        }

        .modal-content {
            margin: 5% auto;
            width: 80%;
            max-width: 900px;
            background-color: #fefefe;
            padding: 20px;
            position: relative;
        }

        .close {
            position: absolute;
            top: 0px;
            right: 5px;
            color: #0b0909;
            font-size: 25px;
            font-weight: bold;
            cursor: pointer;
        }

        /* Image styles */
        #fileViewer img {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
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
        </div>
    </div>
    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Acounting Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>@yield('title')</h4>
                    </div>
                </div>
            </div>
            <div class="nav nav-tabs" id="nav-tab" role="tablist"
            style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
          
            <button type="submit" id="save" value="save" class="btn btn-primary">Save</button>
            <a  target="_blank" href="{{route('transaction')}}" class="btn btn-primary">Lisitng</a>

          
        </div>
     
            <form id="student_refund">
            <div class="container mt-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white" style="background-color: #333f4f !important;">
                        <h4 class="mb-0">
                            {{ isset($refundType) ? 'EDIT STUDENT REFUND JOURNAL VOUCHER' : 'CREATE STUDENT REFUND JOURNAL VOUCHER' }}
                        </h4>
                    </div>
                    <div class="loader"></div>
                  
                    <div class="card-body">
                     
                            @csrf
                            <div class="row">
                                <div class="row mb-3 align-items-center col-md-6">
                                    <label for="sub_gl_debit" class="col-md-5 col-form-label font-weight-bold">Student
                                        Refund JV NO:</label>
                                    <div class="col-md-5">

                                        <input type="text" name="srjv_no" id="srjv_no" placeholder="AUTO GENERATED ID"
                                            disabled class="form-control"
                                            value="{{ old('srjv_no', $refundType->refund_type ?? '') }}">

                                        @error('srjv_no')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                </div>
                                <div class="row mb-3 align-items-center col-md-6">
                                    <label for="transaction_date"
                                        class="col-md-5 col-form-label font-weight-bold">Transaction Date:</label>
                                    <div class="col-md-5">

                                        <input type="date" name="transaction_date" id="transaction_date"
                                            class="form-control"
                                            value="{{ old('transaction_date', $refundType->refund_type ?? '') }}">

                                        @error('transaction_date')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                </div>
                                <div class="row mb-3 align-items-center col-md-6">
                                    <label for="sub_gl_debit" class="col-md-5 col-form-label font-weight-bold">Company
                                        :</label>
                                    <div class="col-md-5">



                                        <select class="form-select select2" id="company_code" name="company_code">
                                            <option value="">--- Select ---</option>
                                            @foreach ($company as $type)
                                                <option value="{{ $type->company_code }}"
                                                    {{ old('company_code', $refundType->company_code ?? '') == $type->company_code ? 'selected' : '' }}>
                                                    {{ $type->company_code }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('company_code')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                </div>
                                <input type="hidden" id="ledger_type" name="ledger_type" value="">
                                <div class="row mb-3 align-items-center col-md-6">
                                    <label for="sub_gl_debit" class="col-md-5 col-form-label font-weight-bold">Refund
                                        Types:</label>
                                    <div class="col-md-5">



                                        <select class="form-select select2" id="refund_types" name="refund_types">
                                            <option value="">--- Select ---</option>
                                            @foreach ($refundTypes as $type)
                                                <option value="{{ $type->id }}"
                                                    {{ old('refund_types', $refundType->refund_types_id ?? '') == $type->id ? 'selected' : '' }}>
                                                    {{ $type->refund_type }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('refund_types')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                </div>
                                <div class="row mb-3 align-items-center col-md-6">
                                    <label for="student_id" class="col-md-5 col-form-label font-weight-bold">Student
                                        ID:</label>
                                    <div class="col-md-5">



                                        <input style="border: 2px solid black" type="text" name="student_id" id="student_id"
                                        class="form-control"
                                        value="{{ old('student_id', $refundType->student_id ?? '') }}">

                                        @error('student_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                </div>
                                <div class="row mb-23 align-items-center col-md-6">
                                    <label for="pay_to" class="col-md-5 col-form-label font-weight-bold">Pay to:</label>
                                    <div class="col-md-5">



                                        <input style="border: 2px solid black" type="text" name="pay_to" id="pay_to"
                                        class="form-control"
                                        value="{{ old('pay_to', $refundType->student_id ?? '') }}">

                                        @error('pay_to')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>
                                  

                                </div>

                                <div class="row mb-23 align-items-center col-md-6">
                                    <label for="pay_to" class="col-md-3 col-form-label font-weight-bold">All Documents:</label>
                                    <div class="col-md-7">



                                        <input style="border: 2px solid black" type="file" name="file[]" id="file" class="form-control" multiple>

                                        @error('file')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>
                                    <div class="col-md-2">
                                        <button id="load_data" style="align-items:right" type="button"
                                            class="btn btn-primary">
                                            load
                                        </button>
                                    </div>

                                </div>
                                {{-- <div class="row mb-3 align-items-center col-md-6">
                                    <div class="col-md-10">
                                    </div>
                                    
                                </div> --}}

                            </div>
                            <!-- Company Selection -->


                            <!-- Refund Type -->


                            <!-- Action Buttons -->
                            {{-- <div class="row">
                                <div class="col-md-12 text-end">
                                    <a href="{{ route('refund_types_assign_subgl.index') }}" class="btn btn-secondary me-2">Back</a>
                                    <button type="submit" class="btn btn-primary">
                                        {{ isset($refundType) ? 'Update' : 'Assign' }}
                                    </button>
                                </div>
                            </div> --}}
                  
                    </div>
                </div>
            </div>
           

                <div class="table-responsive  scrollitm-t-40">
                    <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>SUB GL</th>
                                <th>INSTITUTE</th>
                                {{-- <th>DEPARTMENT</th> --}}
                                <th>STUDENT ID </th>
                                <th>STUDENT NAME</th>
                                <th>DEBIT</th>
                                <th>CREDIT</th>
                                <th>DESCRIPTION</th>


                            </tr>
                        </thead>
                        <tbody id="body">



                        </tbody>
                        <tfoot>
                            <th colspan="5" style="color: white">Total</th>
                            <th id="debit" style="color: white"></th>
                            <th id="credit" style="color: white"></th>
                            <th></th>
                        </tfoot>


                    </table>
                </div>

            </form>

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.8/sweetalert2.all.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2();

            // Dynamically update the company title based on selection
            $('#company_code').change(function() {
                var selectedOption = $(this).find(':selected');
                var companyName = selectedOption.data(
                    'company-name'); // Get company name from data attribute
                $('#company_title').val(companyName);
            });

            // Set the company name when editing (on page load)
            $('#company_code').trigger('change');

            $("#save").click(function() {
                $('#saved_as').val('active');
                var formData = new FormData($("#student_refund")[0]);
                var url = "{{ route('student_refund_voucher.store') }}";

                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,

                    beforeSend: function() {
                        $('.loader').show();
                    },

                    complete: function() {
                        $('.loader').hide();
                    },

                    success: function(data) {
                        if (!data.status) {
                            if (Array.isArray(data.message)) {
                                var string = data.message.join('\n');

                            } else {
                                var string = data.message
                            }
                            swal.fire('error',
                                string, "error");
                        }
                        if (data.status) {

                            swal.fire('Operation Successful',
                                data.message, "success");
                            $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            $('.submitted').prop('disabled', true);
                            $('#srjv_no').val(data.id)
                        }
                    }
                });

                return false;
            });

            $('#load_data').on('click', function() {
                rowIndex = 0;
                var student_id = $('#student_id').val();
                var refund_types = $('#refund_types').val();
                var company_code = $('#company_code').val()


                console.log(company_code)
                if (company_code && refund_types && student_id) {


                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        type: 'POST',
                        url: 'student_refund_voucher_get',
                        data: {
                            student_id: student_id,
                            refund_types: refund_types,
                            company_code: company_code
                        },

                        beforeSend: function() {
                            $('.loader').show();
                        },

                        complete: function() {
                            $('.loader').hide();
                        },
                        success: function(data) {
                            if (data.status) {
                                $('#ledger_type').val(data.ledger_type)
                                $('#body').html('')
                                var html = '';
                                var debit = 0;
                                var credit = 0;
                                console.log(data.array)
                                for (let index = 0; index < data.array.length; index++) {

                                    html += `
                                    <tr>
                                        <td   align="center">
                                    <strong>${index + 1}</strong>
                                </td>
                                <td   align="center">
                                    <input type="hidden" name="items[${index}][sub_gl_acc_code]" readonly class="expened-text" value="${data.array[index].sub_gl_acc_code}">

                                    <strong style="font-weight:500">${data.array[index].sub_gl_acc} </strong>
                                </td>  
                                  <td   align="center">
                                    <strong style="font-weight:500">${data.array[index].institute_code} </strong>

                                    <input type="hidden" name="items[${index}][institute_code]" readonly class="expened-text" value="${data.array[index].institute_code}">
                                </td>  
                               
                                 <td  align="center">
                                    <strong style="font-weight:500">${data.array[index].student_id} </strong>

                                    <input type="hidden" name="items[${index}][student_id]" readonly class="expened-text" value="${data.array[index].student_id}">
                                </td> 
                                 <td   align="center">
                                    <strong style="font-weight:500">${data.array[index].student_name} </strong>

                                    <input type="hidden" name="items[${index}][student_name]" readonly class="expened-text" value="${data.array[index].student_name}">
                                </td>
                                  <td   align="center">
                                    <input type="text" name="items[${index}][debit_amount]" readonly class="expened-text" value="${data.array[index].debit_amount}">
                                </td>
                                  <td   align="center">
                                    <input type="text" name="items[${index}][credit_amount]" readonly class="expened-text" value="${data.array[index].credit_amount}">
                                </td>
         <td align="center">
    <textarea required name="items[${index}][description]" placeholder="Description for line item .............................................................................................................................." class="expened-text submitted" rows="4" cols="50">${data.array[index].description}</textarea>
</td>

                                </tr>
                                        `
                                    debit += parseFloat(data.array[index].debit_amount)
                                    credit += parseFloat(data.array[index].credit_amount)

                                }
                                
                                $('#body').html(html)
                                $('#debit').html(debit)
                                $('#credit').html(credit)


                            } else {
                                $('.loader').hide();
                                swal.fire('error',
                                    data.msg, "error");
                            }

                        }
                    })
                }
            })
        });
    </script>
@endsection
