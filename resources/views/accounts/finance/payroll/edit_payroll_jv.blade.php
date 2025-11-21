@extends('layout.finance_main')
@section('title', 'Petty Cash Voucher')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11"> --}}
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

        button.btn.btn-info {

            /* padding-left: 9.2px;
                                                                                                                                                                                                                                                                                                                                                                                                                                padding-right: 9px; */
        }

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
            /* max-width: 8.5%; */
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
            /* max-width: 8%; */
        }

        .col-sm-2 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
            /* max-width: 8%; */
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
            text-align: center;
            width: 100% !important;
            min-width: 200px !important;
            max-width: 100% !important;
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

            font-size: 10px;

        }



        tbody tr td {

            font-size: 10px;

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

        .progress {
            height: 20px;
            margin-bottom: 20px;
            overflow: hidden;
            background-color: #f5f5f5;
            border-radius: 4px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        }
    </style>


    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            {{-- <h4 class="text-themecolor">Letter Of Indent</h4> --}}
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Payroll to Journal Voucher</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">

        <div class="card-body">
            <div class="p-3">
                <h2 class="text-center title" style="font-weight: 700;">ACCOUNTING MANAGEMENT SYSTEM</h2>
                <h3 class="text-center title font-weight-bold">HAMDARD UNIVERSITY </h3>
                <h3 class="text-center title font-weight-bold">Edit data to Payroll JV</h3>
            </div>
            {{-- <form action="/import-excel" method="post" enctype="multipart/form-data">
                @csrf
                <input type="file" name="excel_file" accept=".xlsx, .xls">
                <button type="submit">Import Data</button>
            </form> --}}
            {{-- container --}}
            <div class="loader"></div>
            <div class="">
                <div class="loader"></div>
                <div style="text-align: center; margin-top: 25px;" class="col-md-12">
                    <input type="month" id="month" name="month" value="{{ date('Y-m') }}" required>
                    <button id="process" style="width: 110px" type="button"class="btn btn-primary col-md-6">Edit
                        Payroll</button>
                    <button id="cross" style="width: 35px ; display:none"
                        type="button"class="btn btn-danger col-md-6">X</button>
                </div>
                <div class="table-responsive m-t-40">
                    <div class="row ml-3">
                        <button type="button" id="add_new_row" class="btn btn-primary submitted">Add Rows</button>
                        <button type="button" id="deleteSelected" class="btn btn-danger submitted"><svg
                                xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16" height="16"
                                fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                            </svg>Delete
                        </button>
                    </div>
                    <table id="myDataTable"
                        class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                        style="width:100%">
                        <thead style="    color: white;
                        background: #16365c;">
                            <tr>
                                <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>
                                <th>Project</th>
                                <th>Institute</th>
                                <th>Department / Cost Center</th>
                                <th>Sub GL Account</th>
                                <th>Debit Amount</th>
                                <th>Credit Amount</th>

                                <th>Detail Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align:center;padding: 18px;">
                                    <input type="checkbox" class="deleteRowbyCheckbox submitted">
                                </td>

                                <td align="center">
                                    <select class="form-select custom-select select2  submitted" style="text-align:center;"
                                        name="items[0][project_id]">
                                        <option value="">Select</option>
                                        @foreach ($projects as $key => $value)
                                            <option value="{{ $value->project_code }}">{{ $value->project_code }} -
                                                {{ $value->project_name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2  submitted" style="text-align:center;"
                                        name="items[0][institute_id]" disabled>
                                        <option value="">Select</option>
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2  submitted" style="text-align:center;"
                                        name="items[0][department_id]" disabled>
                                        <option value="">Select</option>
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2  submitted" style="text-align:center;"
                                        name="items[0][sub_gl_acc]" disabled>
                                        <option value="">Select</option>
                                        @foreach ($sub_gl as $key => $value)
                                            <option value="{{ $value->sub_gl_acc_code }}">{{ $value->sub_gl_acc }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td align="center">
                                    <input type="text" name="items[0][debit_amount]"  class="expened-text">
                                </td>
                                <td align="center">
                                    <input type="text" name="items[0][credit_amount]"  class="expened-text">
                                </td>
                                <td align="center">
                                    <input type="text" name="items[0][description]"  class="expened-text">
                                </td>

                            </tr>
                        </tbody>
                        <tfoot style=" color: white; background: #16365c;">
                            <tr>
                                <th>Total</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th id="totalInput2"></th>
                                <th></th>
                                <th></th>

                            </tr>
                        </tfoot>
                    </table>



                </div>
            </div>
        </div>
    </div>
@endsection


@section('script')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            rowIndex = 0;
            var projects = @json($projects);
            var institutes = @json($institutes);
            var department = @json($department);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#process').click(function() {
                $.ajax({
                    type: "GET",
                    url: '/EditPayrollTransaction/' + $('#month').val() + '',
                    beforeSend: function() {
                        $('.loader').show();
                    },
                    complete: function() {
                        $('.loader').hide();
                    }, // serializes the form's elements.
                    success: function(data) {
                        if (data.status == false) {
                            if (Array.isArray(data.message)) {
                                var string = data.message.join('\n');

                            } else {
                                var string = data.message
                            }
                            swal.fire('error',
                                string, "error");
                        }
                        if (data.status == true) {

                            swal.fire('Operation Sucessfull',
                                "Done", "sucesss");
                            $('#process').prop('disabled', true);
                            $('#cross').show()


                        }
                    }
                })
            });

            $(document).on('change', 'select[name^="items"][name$="[project_id]"]', function() {
                var selectcode = $(this).val();
                var select = $(this);
                var rowIndex = select.attr('name').match(/\[(.*?)\]/)[1];
                var filtered = institutes.filter(function(institutes) {
                    return institutes.project_code === selectcode;
                });
                // console.log(filtered)
                if (filtered) {
                    $(`[name="items[${rowIndex}][institute_id]"]`).prop('disabled', false);
                    $(`[name="items[${rowIndex}][institute_id]"]`).empty();

                    $(`[name="items[${rowIndex}][institute_id]"]`).append(
                        '<option value="" >Select</option>');

                    $.each(filtered, function(index, ins) {
                        $(`[name="items[${rowIndex}][institute_id]"]`).append(
                            '<option data-faculty="' + ins.faculty_code + '" value="' + ins
                            .institute_code + '"  > ' + ins.institute_code + ' - ' + ins
                            .institute_name + '</option>');

                    });
                }

            });

            $(document).on('change', 'select[name^="items"][name$="[institute_id]"]', function() {
                var selectedOption = $(this).find('option:selected');
                var facultyCode = selectedOption.data('faculty');
                // alert(facultyCode)
                var select = $(this);
                var rowIndex = select.attr('name').match(/\[(.*?)\]/)[1];
                var filtered = department.filter(function(department) {
                    return department.faculty_code === facultyCode;
                });

                console.log(filtered)
                if (filtered) {
                    $(`[name="items[${rowIndex}][department_id]"]`).prop('disabled', false);
                    $(`[name="items[${rowIndex}][department_id]"]`).empty();

                    $(`[name="items[${rowIndex}][department_id]"]`).append(
                        '<option value="" >Select</option>');

                    $.each(filtered, function(index, dep) {
                        $(`[name="items[${rowIndex}][department_id]"]`).append(
                            '<option  value="' + dep
                            .department_code + '"  > ' + dep.department_code + ' - ' + dep
                            .department_name + '</option>');

                    });
                }

            });

            $(document).on('change', 'select[name^="items"][name$="[department_id]"]', function() {

                var select = $(this);
                var rowIndex = select.attr('name').match(/\[(.*?)\]/)[1];
                $(`[name="items[${rowIndex}][sub_gl_acc]"]`).prop('disabled', false);


            });


            $(document).on('click', '#add_new_row', function() {
                addNewRow();
                addNewRow();
                addNewRow();
                addNewRow();
                addNewRow();
            });
            $(document).on('input', 'input[name^="items"][name$="[debit_amount]"]', function() {
    // Get the current value of the input field
    var value = $(this).val();

    // Remove any non-numeric characters
    var newValue = value.replace(/[^0-9.]/g, '');

    // Update the input field with the sanitized value
    $(this).val(newValue);
});
$(document).on('input', 'input[name^="items"][name$="[credit_amount]"]', function() {
    // Get the current value of the input field
    var value = $(this).val();

    // Remove any non-numeric characters
    var newValue = value.replace(/[^0-9.]/g, '');

    // Update the input field with the sanitized value
    $(this).val(newValue);
});
            function addNewRow() {
                rowIndex++;
                var newRow = '<tr>';
                // Step 1: Checkbox
                newRow += `
    <td style="text-align:center;padding: 18px;">
        <input type="checkbox" class="deleteRowbyCheckbox submitted">
    </td>`;
                newRow += `
    <td align="center">
                                    <select class="form-select custom-select select2  submitted" style="text-align:center;"
                                        name="items[${rowIndex}][project_id]">
                                        <option value="">Select</option>
                                        @foreach ($projects as $key => $value)
                                            <option value="{{ $value->project_code }}">{{ $value->project_code }} -
                                                {{ $value->project_name }}</option>
                                        @endforeach
                                    </select>
                                </td>`;
                newRow += `
                <td align="center">
                                    <select class="form-select custom-select select2  submitted" style="text-align:center;"
                                        name="items[${rowIndex}][institute_id]" disabled>
                                        <option value="">Select</option>
                                    </select>
                                </td>`;
                newRow += `
                <td align="center">
                                    <select class="form-select custom-select select2  submitted" style="text-align:center;"
                                        name="items[${rowIndex}][department_id]" disabled>
                                        <option value="">Select</option>
                                    </select>
                                </td>`;
                newRow += `
                <td align="center">
                                    <select class="form-select custom-select select2  submitted" style="text-align:center;"
                                        name="items[${rowIndex}][sub_gl_acc]" disabled>
                                        <option value="">Select</option>
                                        @foreach ($sub_gl as $key => $value)
                                        <option value="{{ $value->sub_gl_acc_code }}">{{ $value->sub_gl_acc }}</option>
                                    @endforeach
                                    </select>
                                </td>`;
                newRow += `
                <td align="center">
                                    <input type="text" name="items[${rowIndex}][debit_amount]"  class="expened-text">
                                </td>`;
                newRow += `
                <td align="center">
                                    <input type="text" name="items[${rowIndex}][debit_amount]"  class="expened-text">
                                </td>`;
                newRow += `
                                <td align="center">
                                    <input type="text" name="items[${rowIndex}][description]"  class="expened-text">
                                </td>`;
                // Close the <tr> tag
                newRow += '</tr>';


                $('#myDataTable tbody').append(newRow);



                // Recalculate total budget after adding a new row
                $('.select2').select2();
                console.log($('.select2').select2())
            }
        })
    </script>
@endsection
