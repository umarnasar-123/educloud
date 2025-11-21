{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Utility Register Bill')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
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
            top: 2px;
            right: 4px;
            color: #333F4F;
            font-size: 25px;
            font-weight: bold;
            cursor: pointer;
        }

        #fileViewer iframe {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
        }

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
        }

        .select2 {
            text-align: center;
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

        .button:hover {
            background: #fff;
            color: #03a9f3;
            border: 2px solid #03a9f3;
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
            text-align: center;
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
            text-align: center;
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
            font-size: 11px;
        }

        tbody tr td {
            font-size: 11px;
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

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }
    </style>


    {{-- <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Letter Of Indent</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Utility Register Bill</li>
                </ol>
            </div>
        </div>
    </div> --}}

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

    <div class="card mt-lg-n5">
        <div class="card-body">
            {{-- <div class="p-3">
                <h2 class="text-center title" style="font-weight: 700;">UTILITY MANAGEMENT SYSTEM</h2>
                <h3 class="text-center title font-weight-bold">Utility Register View Bill</h3>
            </div> --}}

            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Utility Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>@yield('title')</h4>
                    </div>
                </div>
            </div>


            <div id="fileModal" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeModal()">&times;</span>
                    <div id="fileViewer"></div>
                </div>
            </div>
        </div>
        <div class="tab-content mt-4" id="nav-tabContent">

            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="row mb-3">
                    <div class="col-md-4 d-flex align-items-center">
                    </div>
                </div>
                @php
                    $files = [];
                @endphp
                <table class="table table-striped" id="myDataTable">

                    <thead class="bg-dark text-white fw-normal">

                        <th class="fw-normal">UFA No.</th>

                        {{-- <th class="fw-normal">Billing Month</th> --}}

                        <th class="fw-normal">Post Date</th>

                        <th class="fw-normal">Consumer No.</th>

                        <th class="fw-normal">Measurement Of Unit</th>

                        <th class="fw-normal">Total Qty</th>

                        <th class="fw-normal">Per Unit Price</th>

                        <th class="fw-normal">Total Unit Amount</th>

                        <th class="fw-normal">Other Charges</th>

                        <th class="fw-normal">Adv Income Tax</th>

                        <th class="fw-normal">Total Bill Amount</th>

                        <th class="fw-normal"> <a href="#" class="button" onclick="getAll()">All</a></th>

                    </thead>

                    <tbody>

                        @forelse ($utility_register_bill as $key => $item)
                            <tr>
                                <td>{{ $item->id }}</td>

                                @php

                                    $count_qty = DB::table('um_financial_advices_item')
                                        ->where('ufa_id', $item->id)
                                        ->sum('total_qty');
                                    $um_financial_advices_data = DB::table('um_financial_advices')
                                        ->where('id', $item->ufa_id)
                                        ->first();

                                    $um_financial_advices_item = DB::table('um_financial_advices_item')
                                        ->where('ufa_id', $item->ufa_id)
                                        ->first();
                                    $files[$key] = $um_financial_advices_item->upload_file;
                                    $price_per_unit = DB::table('um_financial_advices_item')
                                        ->where('ufa_id', $item->id)
                                        ->sum('price_per_unit');
                                    $unit_amount = DB::table('um_financial_advices_item')
                                        ->where('ufa_id', $item->id)
                                        ->sum('total_unit_amount');
                                    $bill_amount = DB::table('um_financial_advices_item')
                                        ->where('ufa_id', $item->id)
                                        ->sum('total_bill_amount');

                                @endphp

                                {{-- <td>{{ date('M-y', strtotime($um_financial_advices_data->billing_month)) }}</td> --}}

                                <td>{{ date('d-M-y', strtotime($um_financial_advices_data->posting_date)) }}</td>

                                <td>{{ $item->consumer_no }}</td>

                                <td>{{ $item->measurement_unit }}</td>

                                <td>{{ number_format($item->total_qty) }}</td>

                                <td>{{ number_format($item->price_per_unit) }}</td>

                                <td>{{ number_format($item->total_unit_amount) }}</td>

                                <td>{{ number_format($item->other_charges) }}</td>

                                <td>{{ number_format($item->adv_income_tax) }}</td>

                                <td>{{ number_format($item->total_bill_amount) }}</td>

                                <td>
                                    <a href="#myDataTable" class="button"
                                        onclick="viewBill('{{ $um_financial_advices_item->upload_file }}')">view</a>
                                    {{-- <a style="font-size: 10px" href="#" class="button nav-link button"
                                            onclick="openModal('{{ asset('public/utility/financial_advice_bill/' . $item->upload_file) }}')">View
                                            Bill
                                        </a> --}}
                                </td>
                            </tr>

                        @empty
                            {{-- <tr>
                                        <td colspan="11">No data found</td>
                                    </tr> --}}
                        @endforelse

                    </tbody>

                    <tfoot>

                        <tr>
                            <th></th> <!-- Placeholder for Utility Financial Advice ID -->

                            {{-- <th></th> <!-- Placeholder for Billing Month --> --}}

                            <th></th> <!-- Placeholder for Posting Date -->

                            <th></th> <!-- Placeholder for Consumer No -->

                            <th></th> <!-- Placeholder for Measurement Of Unit -->

                            <th></th> <!-- Placeholder for Total Qty -->

                            <th></th> <!-- Placeholder for Price Per Unit -->

                            <th></th> <!-- Placeholder for Total Unit Amount -->

                            <th></th><!-- Placeholder for Other Charges -->

                            <th></th><!-- Placeholder for Adv Income Tax -->

                            <th></th> <!-- Placeholder for Total Bill Amount -->

                            <th></th> <!-- Placeholder for View Bill -->
                        </tr>

                    </tfoot>

                </table>
            </div>

        </div>
    </div>
    </div>

    <script>
        let selectedFile = [];

        function viewBill(asset) {

            const fileModal = document.getElementById('fileModal');
            const fileViewer = document.getElementById('fileViewer');
            const baseUrl = "{{ asset('/public/utility/financial_advice_bill') }}" || 0;
            const fileUrl = `${baseUrl}/${asset}` || '1.dd';
            // alert(fileUrl)
            if (asset.endsWith('.pdf')) {
                // Open PDF in new tab
                window.open(fileUrl, '_blank');
                return; // Exit function for PDF files
            } else {
                alert('File type not supported. Please select a JPG, JPEG, or PDF file.');
                return; // Exit function for unsupported file types
            }

            fileModal.style.display = 'block';

        }

        function openModal(file) {
            // document.getElementById("fileViewer").innerHTML = '<iframe src="' + fileUrl +
            //     '" width="100%" height="100%"></iframe>';

            // // Show the modal
            // document.getElementById("fileModal").style.display = "block";
            const modal = document.getElementById('fileModal');
            const fileViewer = document.getElementById('fileViewer');
            const urlSegments = file.split("/");

            // Get the last segment (which is the filename with extension)
            const fileName = urlSegments[urlSegments.length - 1];
            // const fileName = selectedFile[rowIndex];
            // alert(fileName)
            // const baseUrl = "{{ asset('/public/petty_cash/voucher') }}";
            // const fileUrl = `${baseUrl}/${fileName}`;
            const fileUrl = file
            // alert(fileUrl)
            if (fileName.endsWith('.jpg') || fileName.endsWith('.jpeg')) {
                // Open image in modal
                fileViewer.innerHTML = `<img src="${fileUrl}" alt="Image">`;

                modal.style.display = 'block';
            } else if (fileName.endsWith('.pdf')) {
                // Open image in modal

                window.open(fileUrl, '_blank');

            } else {
                fileViewer.innerHTML = `<h3>no file attached</h3>`;

                modal.style.display = 'block';
            }
        }

        function getAll() {
            const modal = document.getElementById('fileModal');
            const fileViewer = document.getElementById('fileViewer');
            var files = @json($files)

            console.log(files)
            if (files.length !== 0) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: '/acc/utility_register/mergepdf',
                    data: {
                        files: files
                    },
                    success: function(data) {
                        if (data?.status == false) {
                            fileViewer.innerHTML = `unexpected Exception `;

                            modal.style.display = 'block';
                        }
                        if (data?.status == true) {

                            const baseUrl = "{{ asset('/public/utility/financial_advice_bill') }}" || 0;
                            const fileUrl = `${baseUrl}/${data.path}` || '1.dd';

                            window.open(fileUrl, '_blank');
                        }
                    }
                })
            }
        }


        function closeModal() {
            const fileModal = document.getElementById('fileModal');
            fileModal.style.display = 'none';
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">

    <script>
        var table = $('#utility_register_bill_DataTable').DataTable({

            responsive: false,

            scrollY: 'calc(75vh - 200px)',

            scrollX: true,

            fixedHeader: true,

            dom: 'lBfrtip',

            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, 'All']
            ],

            buttons: [{
                extend: 'excel',
                text: 'Download In Excel',
                exportOptions: {
                    columns: ':visible:not(.no-export)'
                }
            }],

            columnDefs: [{
                type: 'date',
                targets: 0
            }],

            order: [
                [0, 'asc']
            ]
        });

        $(document).ready(function() {
            var utility_register_bill = @json($utility_register_bill);

            document.getElementById('showBillButton').addEventListener('click', function() {
                var billSection = document.querySelector('.bill-sec');
                billSection.style.display = (billSection.style.display === 'none') ? 'block' : 'none';
            });
        });
    </script>

@endsection
