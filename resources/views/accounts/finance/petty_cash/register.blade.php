@extends('layout.finance_main')
@section('title', 'PETTY CASH REGISTER')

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
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            {{-- <h4 class="text-themecolor">Letter Of Indent</h4> --}}
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">PETTY CASH REGISTER</li>
                </ol>
            </div>
        </div>
    </div>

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
            <div class="p-3">
                <h2 class="text-center title" style="font-weight: 700;">ACCOUNTING MANAGEMENT SYSTEM</h2>

                <h3 class="text-center title font-weight-bold">PETTY CASH REGISTER</h3>
            </div>

            {{-- container --}}

            <div class="">

                {{-- <div class="nav nav-tabs" id="nav-tab" role="tablist"
                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                    <button class="nav-item nav-link active button" id="nav-home-tab" data-toggle="tab" href="#nav-home"
                        role="tab" aria-controls="nav-home" aria-selected="true">Create New</button>
                    <button class="nav-item nav-link button" id="nav-veiw-tab" data-toggle="tab" href="#nav-veiw"
                        role="tab" aria-controls="nav-veiw" aria-selected="true">Save as Draft</button>

                    <button class="button nav-link button">View</button>
                    <button class="button nav-link button">Edit</button>
                    <button class="button nav-link button">Delete</button>
                    <button class="button nav-link button">Print</button>
                    <button class="button nav-link button">Prepaid By</button>
                    <button class="button nav-link button">Verified By</button>
                    <button class="button nav-link button">Budget Proposed By</button>
                    <button class="button nav-link button">Submit</button>
                    <button id="submit_form" class="button nav-link button">Save</button>

                </div> --}}

                <form id="proposed_annual_budget" action="{{ route('pettyCashReimbursementAdvice-store') }}" method="POST">
                    @csrf
                    <div id="fileModal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal()">&times;</span>
                            <div id="fileViewer"></div>
                        </div>
                    </div>

                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    <input type="hidden" name="total_amount" id="total_amount" value='0'>
                    <input type="hidden" name="pab_no">

                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                        style="border-inline: 9px solid #16365c !important; } ">
                        <div class="row justify-content-center align-items-center g-2">
                            <div class="col-md-3">
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="mb-0 font-weight-bold">From date</label>
                                    <div class="input-group mb-0 form-input">
                                        <input type="date" name="from_date" id="from_date" placeholder="from_date"
                                            class="form-control " value="" style="height: 32px !important;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="mb-0 font-weight-bold">To date</label>
                                    <div class="input-group mb-0 form-input">
                                        <input type="date" name="to_date" id="to_date" placeholder="to_date"
                                            class="form-control " value="" style="height: 32px !important;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                            </div>

                            <div class="col-md-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company</h6>
                            </div>

                            <div class="col-md-3">
                                <select name="assign_company" id="check_assign_company"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($companies as $item)
                                        <option value="{{ $item->company_code }}">
                                            {{ $item->company_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-7">
                                <input type="text" style="text-align: left;" placeholder="Company Title"
                                    id="company_title" class="form-control" disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Project</h6>
                            </div>

                            <div class="col-sm-3">
                                <select name="assign_project" id="check_assign_project"
                                    class="form-control form_wrapper select2" required disabled>
                                    <option value="" disabled selected>Select</option>
                                </select>
                            </div>

                            <div class="col-md-7">
                                <input type="text" style="text-align: left;" placeholder="Project Title"
                                    id="project_title" class="form-control" readonly disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institue/Operating Unite</h6>
                            </div>

                            <div class="col-sm-3">
                                <select name="assign_institute" id="check_assign_institute"
                                    class="form-control form_wrapper select2" required disabled>
                                    <option value="" disabled selected>Select</option>
                                </select>
                            </div>

                            <div class="col-md-7">
                                <input type="text" style="text-align: left;" placeholder="Institute Title"
                                    id="institute_title" class="form-control" readonly disabled>
                            </div>

                            <div class="col-md-12">
                                <div class="col-md-12">
                                    <div class="form-group " style="text-align: right;">

                                        <a href="#myDataTable" class="mt-4 button" id="load_data">Load
                                            Data</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <button class="mt-4 mt-0 button" type="button" onclick="exportCSVExcel()">Excel Export</button>
                    {{-- <button class="mt-4 mt-0 button" type="button" onclick="exportPDF()">PDF Export</button> --}}

                    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>

                    <div class="table-responsive m-t-40">
                        <table id="myDataTable"
                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                            style="width:100%">
                            <thead style="color: white;background: #16365c;">
                                <tr>
                                    <th><a href="#myDataTable" class="button" onclick="getAll()">All</a></th>
                                    <th>S.No.</th>
                                    <th>PCV No.</th>
                                    <th>PCV Date</th>
                                    <th>Department / Cost Center</th>
                                    <th>Items code</th>
                                    <th>Title of items</th>
                                    <th>Measurement of Unit</th>
                                    <th>Quantity</th>
                                    <th>Per QTY budget</th>
                                    <th>Total Buget Amount</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>

                            <tbody>
                                <td align="center">
                                    <a href="#myDataTable" class="button" onclick="viewBills(0)">View Bill</a>
                                </td>
                                <td style="text-align:center;padding: 18px;">
                                    0

                                </td>
                                <td align="center">
                                    <p></p>
                                </td>
                                <td align="center">
                                    <p></p>
                                </td>
                                <td align="center">
                                    <p></p>
                                </td>

                                <td align="center">
                                    <p></p>
                                </td>

                                <td align="center">
                                    <p></p>
                                </td>

                                <td align="center">
                                    <p></p>
                                </td>

                                <td align="center">
                                    <p></p>
                                </td>

                                <td align="center">
                                    <p></p>
                                </td>

                                <td align="center">
                                    <p></p>
                                </td>


                                <td align="center">
                                    <p></p>
                                </td>

                                </td>
                            </tbody>

                            <tfoot style=" color: white; background: #16365c;">
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th>Total Amount</th>
                                    <th id="total"></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>

                        {{-- <button type="button" id="deleteSelected" class="btn btn-danger"><svg
                                xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                            </svg>Delete
                        </button> --}}

                    </div>

                </form>
            </div>
        </div>

        <script>
            let selectedFile = [];
            let filtereditems = [];
            let dynamicColumn = []
            const result = {};

            function handleFileSelect(rowIndex) {
                const fileInput = document.getElementById(`file${rowIndex}`);
                selectedFile[rowIndex] = fileInput.files[0];
            }

            function viewBills(rowIndex) {

                const modal = document.getElementById('fileModal');
                const fileViewer = document.getElementById('fileViewer');

                const fileName = selectedFile[rowIndex] || '1.dd';

                const baseUrl = "{{ asset('/public/petty_cash/voucher') }}" || 0;
                const fileUrl = `${baseUrl}/${fileName}` || '1.dd';

                if (fileName.endsWith('.jpg') || fileName.endsWith('.jpeg')) {
                    // Open image in modal
                    fileViewer.innerHTML = `<img src="${fileUrl}" alt="Image">`;

                    modal.style.display = 'block';
                } else if (fileName.endsWith('.pdf')) {
                    // Open image in modal
                    window.open(fileUrl, '_blank');

                } else {
                    fileViewer.innerHTML = `no file attached`;
                    modal.style.display = 'block';
                }
            }

            function getAll() {
                if (selectedFile.length !== 0) {
                    $.ajax({
                        type: 'POST',
                        url: '/acc/pettycash/mergepdf',
                        data: {
                            files: selectedFile
                        },
                        success: function(data) {
                            if (data?.status == false) {
                                fileViewer.innerHTML = `unexpected Exception `;

                                modal.style.display = 'block';
                            }
                            if (data?.status == true) {

                                const baseUrl = "{{ asset('/public/petty_cash/voucher') }}" || 0;
                                const fileUrl = `${baseUrl}/${data.path}` || '1.dd';

                                window.open(fileUrl, '_blank');
                            }
                        }
                    })
                }
            }

            function exportPDF() {
                var tableElement = document.getElementById("myDataTable");

                // Initialize jsPDF
                var doc = new jsPDF();

                // Set up the table columns
                var columns = [];
                var headerRow = tableElement.rows[0];
                for (var i = 1; i < headerRow.cells.length; i++) {
                    columns.push(headerRow.cells[i].innerText);
                }

                // Set up the table data
                var data = [];
                for (var i = 1; i < tableElement.rows.length; i++) {
                    var rowData = [];
                    var row = tableElement.rows[i];
                    for (var j = 1; j < row.cells.length; j++) {
                        rowData.push(row.cells[j].innerText);
                    }
                    data.push(rowData);
                }

                // Add table to PDF
                doc.autoTable({
                    head: [columns],
                    body: data
                });

                // Save PDF
                doc.save("petty_cash_register.pdf");
            }

            // Display image in modal
            function exportCSVExcel() {
                var tableElement = document.getElementById("myDataTable");

                // Get the number of columns in the first row
                var numColumns = tableElement.rows[0].cells.length;
                // alert(numColumns)
                var sourceData = "data:text/csv;charset=utf-8,";
                var i = 0;
                while (row = tableElement.rows[i]) {
                    var rowData = [];
                    // Start from the second cell to exclude the first column
                    for (var j = 1; j < numColumns; j++) {
                        rowData.push(row.cells[j].innerText);
                    }
                    sourceData += rowData.join(",") + "\r\n";
                    i++;
                }
                window.location.href = encodeURI(sourceData);
            }

            function closeModal() {
                const modal = document.getElementById('fileModal');

                // Close modal
                modal.style.display = 'none';
            }
        </script>

        <script>
            function getTotal(selected = 0, index = 0) {

                if (index) {
                    rowIndex = index
                } else {
                    var selectedValue = selected.value;

                    var rowIndex = selected.name.match(/\d+/)[0];
                }

                qty = $(`[name="items[${rowIndex}][total_qty]"]`).val()

                budget = $(`[name="items[${rowIndex}][per_qty_budget]"]`).val()

                if (qty && budget) {
                    total = parseInt(qty) * parseInt(budget)

                    $(`[name="items[${rowIndex}][total_budget_amount]"]`).val(total)
                    calculateTotalBudget()
                }
            }

            function calculateTotalBudget() {
                var totalBudget = 0;

                // Iterate through each row in the table body
                $('#myDataTable tbody tr').each(function() {
                    // Get the quantity and per quantity budget values for the current row
                    // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                    var Budget = parseFloat($(this).find('input[name^="items["][name$="[total_budget_amount]"]')
                        .val()) || 0;

                    // Calculate the row's total budget and add it to the overall total
                    var rowTotal = Budget;
                    totalBudget += rowTotal;
                });

                console.log(totalBudget, "total");
                // Update the total budget in the table footer
                // $('#totalInput1').text(totalBudget.toFixed(2));
                $('#total').html(totalBudget.toFixed(2));
                $('#total_amount').val(totalBudget.toFixed(2))
                $('#amount').val(totalBudget.toFixed(2))
            }

            function convertDateFormat(inputDate) {
                // Parsing the input date
                var dateObj = new Date(inputDate);

                // Extracting day, month, and year
                var day = dateObj.getDate();
                var month = dateObj.getMonth() + 1; // Months are zero-based
                var year = dateObj.getFullYear();

                // Formatting the date as DD/MM/YYYY
                var formattedDate = (day < 10 ? '0' : '') + day + '/' + (month < 10 ? '0' : '') + month + '/' +
                    year;
                return formattedDate;
            }
        </script>

        <script>
            let totalItems = 0;

            function columnExists(columnName) {
                return $("#myDataTable thead th:contains('" + columnName + "')").length > 0;
            }

            function addDynamicColumn() {
                Object.values(dynamicColumn).forEach((array) => {
                    totalItems += array.length;
                });

                var total = 0
                var index = $("#myDataTable thead th").length - 1;
                const lengthOfArray = Object.keys(dynamicColumn).length;
                Object.entries(dynamicColumn).forEach(([key, value]) => {

                    // console.log(`Key: ${key}`);
                    $("<th class=" + key + ">" + key + "</th>").insertAfter("#myDataTable thead th:eq(" + index +
                        ")");
                    console.log(key)
                    for (var i = 0; i < totalItems; i++) {
                        const className = key + "-" + i;
                        // alert(className);
                        $("<td class='" + className + "'>0</td>").insertAfter($("#myDataTable tbody tr:eq(" + i +
                            ") td:eq(" + index + ")"))

                    }

                    value.forEach((item, innerIndex) => {
                        total = total + parseInt(item.total_budget_amount)
                        var modifiedString = key.replace(/\s+/g, '.');
                        const className = modifiedString + "-" + item.rowIndex;
                        $("." + className).html(item.total_budget_amount);
                    });

                    $("<th>" + total + "</th>").insertAfter("#myDataTable tfoot th:eq(" + index + ")");
                    total = 0
                });

                dynamicColumn = []
            }
        </script>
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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>


        <script>
            $(document).ready(function() {

                selected_file = []
                rowIndex = 0;
                length = 1;
                var department = [];
                var items = [];
                var companies = @json($companies);
                var projects = @json($projects);
                var institutes = @json($institutes);
                var dataTable = $('#myDataTable').DataTable({

                    dom: 'r',
                    ordering: false,

                });

                $(document).on('click', 'button[name^="minus"]', function() {
                    var button = $(this);
                    var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                    var $input = $(`input[name="items[${inputId}][total_qty]"]`);

                    var $value = parseInt($input.val());
                    getTotal(0, inputId)
                    calculateTotalBudget()
                    if ($value > 0) {
                        $value = $value - 1;
                        $input.val($value);
                    }
                });


                //plus
                $(document).on('click', 'button[name^="plus"]', function() {
                    var button = $(this);
                    var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                    var $input = $(`input[name="items[${inputId}][total_qty]"]`);
                    getTotal(0, inputId)
                    calculateTotalBudget()
                    var $value = parseInt($input.val());
                    $value = $value + 1;
                    $input.val($value);
                });

                var todayDate = new Date().toISOString().split('T')[0];
                $('#date').val(todayDate);

                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('#check_assign_payment_mode').change(function() {

                    if ($(this).val() === 'online') {
                        $('#emp_label').show()
                        $('#code_title').show()
                        $('#assign_code').show()
                    } else {
                        // $('.hide-column').hide();
                        $('#emp_label').hide()
                        $('#code_title').hide()
                        $('#assign_code').hide()
                        $('.hide-input').hide()

                        $('#code_title').val('')
                        $('#assign_code').val("")
                        $(`#bank_title`).val("")
                        $(`#branch_code`).val("")
                        $(`#account_no`).val("")
                        // for (var i = 0; i < selectedFile.length; i++) {
                        //     $(`[name="items[${i}][bank_title]"]`).val()
                        //     $(`[name="items[${i}][branch_code]"]`).val()
                        //     $(`[name="items[${i}][account_no]"]`).val()

                        // }
                    }
                })

                $('#check_assign_company').change(function() {
                    var selectedCompanyCode = $(this).val();

                    const foundCompany = companies.find(item => item.company_code === selectedCompanyCode)
                    const compname = foundCompany ? foundCompany.company_name : null;
                    console.log(compname)
                    $('#company_title').val(compname)
                    if (selectedCompanyCode) {
                        $('#check_assign_institute').prop('disabled', false);

                        $('#check_assign_institute').empty();

                        var filteredinstitute = institutes.filter(function(institute) {
                            return institute.company_code === selectedCompanyCode;
                        });

                        if (filteredinstitute.length > 0) {
                            $('#check_assign_institute').append(
                                '<option value="" disabled selected>Select</option>');
                            $('#check_assign_institute').append('<option value=""   selected>Select</option>');

                            $.each(filteredinstitute, function(index, institute) {
                                $('#check_assign_institute').append('<option value="' + institute
                                    .institute_code + '">' +
                                    institute.institute_code +
                                    '</option>');
                            });

                            $('#institute_title').prop('disabled', false);
                        } else {

                            $('#check_assign_institute').append(
                                '<option value="" disabled selected>No data found</option>');

                            $('#institute_title').prop('disabled', true);
                        }
                    } else {
                        $('#check_assign_institute').prop('disabled', true);
                        $('#institute_title').prop('disabled', true);
                    }
                })

                $('#check_assign_project').change(function() {
                    var selectedprojectCode = $(this).val();

                    const foundproject = projects.find(item => item.project_code === selectedprojectCode)
                    const projectname = foundproject ? foundproject.project_name : null;
                    console.log(compname)
                    $('#project_title').val(projectname)
                })

                $('#check_assign_institute').change(function() {
                    var selectedinstituteCode = $(this).val();
                    const foundinstitute = institutes.find(item => item.institute_code ===
                        selectedinstituteCode)
                    const institutename = foundinstitute ? foundinstitute.institute_name : '';

                    $('#institute_title').val(institutename)

                    if (selectedinstituteCode) {

                        $('#check_assign_project').prop('disabled', false);
                        $('#check_assign_project').empty();

                        var filteredprojects = projects.filter(function(projects) {
                            return projects.institute_code === selectedinstituteCode;
                        });

                        if (filteredprojects.length > 0) {
                            $('#check_assign_project').append('<option value="" disabled>Select</option>');

                            $.each(filteredprojects, function(index, projects) {
                                $('#check_assign_project').append('<option value="' + projects
                                    .project_code + '" ' + (index === 0 ? 'selected' : '') + '>' +
                                    projects.project_code +
                                    '</option>');
                                if (index == 0) {
                                    $('#project_title').val(filteredprojects[0].project_name)
                                }
                            });

                            $('#project_title').prop('disabled', false);

                        } else {
                            $('#check_assign_project').append(
                                '<option value="" disabled selected>No data found</option>');
                            $('#project_title').prop('disabled', true);
                        }
                    }
                });

                $('#submit_form').click(function() {
                    console.log('you click submit');

                    $('#saved_as').val('active');
                    $('#proposed_annual_budget').submit();
                })
            })

            $('#load_data').on('click', function() {
                rowIndex = 0;
                filtered_institutes = []
                filtered_depart = []
                filtered_faculty = []
                filtered_projects = []
                total = 0
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();
                var company = $('#check_assign_company').val()
                console.log(company)
                var project = $('#check_assign_project').val()
                console.log(project)
                var institute = $('#check_assign_institute').val()
                console.log(institute)

                if (from_date && to_date && project && company && institute) {
                    $.ajax({
                        type: 'POST',
                        url: '/acc/pettycash/register/getData',
                        data: {
                            from_data: from_date,
                            to_date: to_date,
                            company: company,
                            project: project,
                            institute: institute
                        },
                        success: function(data) {
                            var startColumnIndexToRemove = 11;

                            $("#myDataTable thead th:gt(" + startColumnIndexToRemove + ")").remove();
                            $("#myDataTable tbody tr").each(function() {
                                $(this).find("td:gt(" + startColumnIndexToRemove + ")").remove();
                            });
                            $("#myDataTable tfoot th:gt(" + startColumnIndexToRemove + ")").remove()

                            $('#check_assign_payment_mode').prop('disabled', false);
                            console.log(data)
                            department = data.department;
                            items = data.all_items
                            console.log(items, 'abcd')
                            $('#myDataTable tbody').empty()

                            $.each(data.data, function(index, data) {

                                $.each(data.items, function(index, item) {
                                    var filtereditems = items.filter(function(
                                        items) {
                                        return items.item_code === item.item_code;
                                    });
                                    console.log(filtereditems, 'items for columns')

                                    selectedFile[rowIndex] = item.bill
                                    var newRow = '<tr>';
                                    // Step 1: Checkbox
                                    newRow += `  <td align="center">
                                <a href="#myDataTable" class="button" onclick="viewBills(${rowIndex})">View Bill</a>
                            </td>`
                                    newRow += `
                                                        <td style="text-align:center;padding: 18px;">
                                                           ${rowIndex}
                                                        </td>`;

                                    newRow += ` <td   align="center">
                                        ${data.pcv_no}
                                </td>`
                                    newRow += ` <td   align="center">`
                                    var date = convertDateFormat(data.pcv_date);
                                    newRow += `${date}
                                </td>`
                                    newRow += `
                                                        <td align="center">`

                                    var filtereddepartment = department.filter(function(
                                        department) {
                                        return department.company_code === company;
                                    });

                                    $.each(filtereddepartment, function(index, department) {
                                        console.log(department.department_code ===
                                            item.department_code, 'depart');
                                        if (department.department_code === item
                                            .department_code) {
                                            newRow +=
                                                `${department.department_name}`;
                                        }
                                    });

                                    `</td>`;
                                    //3

                                    newRow += `
                                                        <td align="center"  id="list_items_code">
                                                         ${item.item_code}
                                                        </td>`;
                                    //7
                                    newRow += `
                                                        <td align="center" >      `

                                    $.each(items, function(index, items) {
                                        if (items.item_code === item.item_code) {
                                            newRow += ` ${items.item}`

                                        }
                                    })

                                    newRow += `</td>`;
                                    //8
                                    newRow += `
                    <td align="center">
                        ${item.measurement_of_unit}
                    </td>`;
                                    //9

                                    //12
                                    newRow += `
                    <td align="center">
                        ${item.quantity}
        </div>
    </td>`;
                                    //13
                                    newRow += `
    <td align="center">
        ${item.per_qty_budget}
    </td>`;
                                    //14
                                    newRow += `
    <td align="center">
       ${item.total_budget_amount}
    </td>`;

                                    newRow += `
    <td align="center">
       ${item.remarks}
    </td>`;
                                    if (dynamicColumn[filtereditems[0].gl_acc_name]) {
                                        dynamicColumn[filtereditems[0].gl_acc_name].push({
                                            total_budget_amount: item
                                                .total_budget_amount,
                                            rowIndex: rowIndex,
                                        });
                                    } else {
                                        dynamicColumn[filtereditems[0].gl_acc_name] = [{
                                            total_budget_amount: item
                                                .total_budget_amount,
                                            rowIndex: rowIndex,
                                        }];
                                    }


                                    //     newRow += `  <td align="center">
                            //     <button class="button" onclick="viewBills(${rowIndex})">View Bill</button>
                            // </td>`
                                    // newRow += `  <td align="center">

                            // </td>`

                                    $('#myDataTable tbody').append(newRow);
                                    // addOrUpdateColumn(filtereditems[0].gl_acc_name, item
                                    //     .total_budget_amount, rowIndex);

                                    total = total + parseInt(item.total_budget_amount)
                                    $('.select2').select2();
                                    $('#amount').val(total)
                                    $('#total_amount').val(total)
                                    $('#total').html(total)
                                    rowIndex++;
                                })
                            })
                            // $('.hide-column').hide()
                            addDynamicColumn()
                            console.log(dynamicColumn)
                        }
                        // $('.hide-column').hide()
                    })
                    // $('.hide-column').hide()

                } else {
                    alert('select the all required field before load')
                    $('.hide-column').hide()
                }

                $('.hide-column').hide()
                $('#myDataTable tbody tr td.hide-column').hide();
            })
        </script>
    @endsection
