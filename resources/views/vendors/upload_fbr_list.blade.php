@extends('layout.finance_main')
@section('title', 'FBR List of Active vendor')

@section('main')
    <style>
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

        /* button.btn.btn-info {
                                                                                                                                                    padding-left: 9.2px;
                                                                                                                                                    padding-right: 9px;
                                                                                                                                                } */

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
            background-color: #000000;
            border-color: #000000;
        }

        button:disabled,
        button[disabled] {
            background-color: #bfbebed0;
            border-color: #bfbebed0;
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
            font-size: 12px;
            border-collapse
        }

        tbody tr td {
            font-size: 12px;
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
            max-width: 800px;
            background-color: #fefefe;
            padding: 20px;
            position: relative;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            color: #aaa;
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

        table thead tr th {
            background: #333f4f;
            color: #fff;
            /* position: sticky; */
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }

        #vendor_div,
        #employee_div {
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        div#employee_div span.select2 {
            width: 100% !important;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">FBR List Upload of Active vendors</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">FBR List of Active vendor</li>
                </ol>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="loader"></div>

                <div class="col-md-8">
                    @if (session('success'))
                        <div style="color: green;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div style="color: red;">
                            {{ session('error') }}
                        </div>
                    @endif
                    <h4> Active vendors file</h4>


                </div>
                <div class="col-md-4">

                    <form id="uploadForm" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="file" accept=".xlsx,.xls" required>
                        <button type="submit">Upload</button>
                    </form>

                    <div id="result"></div>
                </div>


            </div>
            <div class="row">
                <div class="loader"></div>

                <div class="col-md-8">
                    @if (session('success'))
                        <div style="color: green;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div style="color: red;">
                            {{ session('error') }}
                        </div>
                    @endif
                    <h4> Or Add active vendor</h4>


                </div>



                <div id="result"></div>
            </div>


        </div>
        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
            style="border-inline: 9px solid #16365c !important; }">
            <div class="row justify-content-center align-items-center g-2">


                @php
                    $vendors = DB::table('acc_vendor_profile')->get();
                    $employee = DB::table('employees')
                        ->where('emp_status', 'Active')
                        ->select('employees.emp_id', 'employees.emp_name')
                        ->get();
                @endphp
                <form id="AddForm" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <!-- Vendor Dropdown -->
                                <div id="vendor_div" class="input-group mb-0 form-input">
                                    <select class="form-select custom-select select2 dept_listing submitted"
                                        style="text-align:center;" id="titleOfVendor" name="vendor_id">
                                        <option value="">---------Select Vendors---------</option>
                                        @foreach ($vendors as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->vendor_company_name }}-( {{ $item->id }} )
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Employee Dropdown -->
                                <div id="employee_div" class="input-group mb-0 form-input d-none">
                                    <select class="form-select custom-select select2 submitted" style="text-align:center;"
                                        id="emp_code" name="emp_id">
                                        <option value="">---------Select employees---------</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->emp_id }}">
                                                {{ $item->emp_name }}-( {{ $item->emp_id }} )
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="col-md-12">
                        <div class="form-group">


                            <div class="input-group mb-0 form-input ">
                                <input placeholder="Enter cnic / ntn number" required type="text" name="ntn_number"
                                    class="expened-text">
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">


                            <div class="input-group mb-0 form-input ">
                                <select class="form-select custom-select select2 dept_listing submitted"
                                    style="text-align:center;" required name="category">
                                    <option value="">--------Select Category---------</option>
                                    <option value="WIT">WITHHOLDING INCOME TAX</option>
                                    <option value="SST">SINDH SALES TAX</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">

                        <button type="submit" class="btn btn-outline-success">ADD</button>
                        <button type="button" class="btn btn-primary togglebutton" id="toggleButton">Show Employee
                            Dropdown</button>

                </form>

            </div>
        </div>
    </div>
    </div>

    </div>


@endsection
@section('script')
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let showEmployeeDropdown = true;

        document.getElementById("toggleButton").addEventListener("click", function() {
            if (showEmployeeDropdown) {
                $('#employee_div').removeClass('d-none').fadeIn();
                $('#vendor_div').fadeOut(function() {
                    $(this).addClass('d-none');
                });

                $('#titleOfVendor').val(null).trigger('change');
                $('#toggleButton').text('Show Vendor Dropdown');
            } else {
                $('#employee_div').fadeOut(function() {
                    $(this).addClass('d-none');
                });
                $('#vendor_div').removeClass('d-none').fadeIn();

                $('#emp_code').val(null).trigger('change');
                $('#toggleButton').text('Show Employee Dropdown');
            }
            showEmployeeDropdown = !showEmployeeDropdown;
        });


        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#uploadForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission

                var formData = new FormData(this);

                $.ajax({
                    url: '{{ route('uploadfbractive') }}', // Your route to handle the upload
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('.loader').show();
                    },
                    complete: function() {
                        $('.loader').hide();
                    },
                    success: function(response) {
                        if (response.status) {
                            $('#result').html('<div style="color: green;">' + response.message +
                                '</div>');
                        } else {
                            $('#result').html('<div style="color: red;">' + response.message +
                                '</div>');
                        }
                    },
                    error: function(xhr) {
                        $('#result').html(
                            '<div style="color: red;">An error occurred. Please try again.</div>'
                        );
                    }
                });
            });
            $('#AddForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission

                var formData = new FormData(this);

                $.ajax({
                    url: '{{ route('addfbractive') }}', // Your route to handle the upload
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('.loader').show();
                    },
                    complete: function() {
                        $('.loader').hide();
                    },
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                showConfirmButton: true,
                                confirmButtonColor: '#3085d6',
                                timer: 3000
                            }).then(() => {
                                window.location.href = '/upload/fbr/status';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message,
                                showConfirmButton: true,
                                confirmButtonColor: '#d33',
                                timer: 3000
                            });
                        }
                    },

                    error: function(xhr) {
                        $('#result').html(
                            '<div style="color: red;">An error occurred. Please try again.</div>'
                        );
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops !An Error Occured While Submitting...',
                            text: response.message,
                            showConfirmButton: true,
                            confirmButtonColor: '#d33',
                            timer: 3000
                        });
                    }
                });
            });
        });
    </script>
@endsection
