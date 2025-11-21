@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'REQUEST FOR QUOTATION')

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
            text-align: center;
        }

        .select2 {
            text-align: center;
            width: 100% !important;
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
            border: 1px solid black;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background-color: #007ee5;
            color: #fff;
            border: none !important;
            cursor: pointer;
            font-size: 20px;
            width: 30px;
            height: 30px;
            text-align: center;
            transition: background-color 0.2s;
        }

        .quantity button:hover {
            background-color: #01c0c8;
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

        /* .odd {
            display: none !important;
        } */

        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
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
            background-color: #007ee5;
            color: white;
            cursor: pointer;
            width: 35%;
        }

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
        }

        ::-webkit-scrollbar-thumb {
            background: #333f4f;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #333F4F;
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

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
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

        .form-box input:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            color: #333F4F;
        }

        .form-box input {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
            background: #fff !important;
        }

        .select2-container {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
        }

        .select2-container:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            border-radius: 5px;
            color: #333F4F;
        }

        .Btn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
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
    </style>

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
                            <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px" height="16px"
                                    role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>

    <div class="row">
        <div class="col-lg-12" style="padding-right: 0; padding-left: 0;">
            <div class="card">

                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">

                            <div class="form-head mb-2 text-center">
                                <div class="white-box p-1">
                                    <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                                    <h4 class="titlecomp" id="titlecomp"></h4>
                                    <h4>@yield('title')</h4>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                        <button class="btn btn-dropbox Btn" type="button" id="create_form">Create
                            New</button>
                        <button class="btn btn-dropbox Btn" type="submit" name="submit_type" value="save">Save</button>
                        <button type="submit" class="btn btn-dropbox Btn" name="submit_type" value="save_as_draft">Save as
                            Draft</button>
                        {{-- <button href="" type="button" class="btn btn-dropbox Btn"
                            value="save_as_draft">Listing</button> --}}
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="col-lg-2" style="padding-right: 0;">

            <div class="p-3" style="background: #333f4f;color: white;">
                <h4 class="text-center title font-weight-bold">Documents Attached:</h4>
            </div>
            <div id="cardContainer"></div>
        </div> --}}

        <div class="card show_table col-md-12">

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive  scrollitm-t-40">
                    <table id="table1" class="display nowrap text-center table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">

                        <thead>
                            <tr>
                                <th></th>
                                {{-- <th>S.No</th> --}}
                                <th>RFQ No</th>
                                <th>Date</th>
                                <th>Company</th>
                                <th>GL Account</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>

                            @php
                                $count = 1;
                                // $ttl_of_total_purchase_price = 0;
                            @endphp

                            @foreach ($lists as $key => $item)
                                @php
                                    // $ttl_of_total_purchase_price += $item->ttl_of_total_purchase_price;
                                @endphp

                                <tr>
                                    <td>
                                        <a href="/request/for/quotation/vendor/pdf/{{ $item->id }}" target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                           
                                        </a>
                                    </td>
                                    {{-- <td>{{ $loop->iteration }}</td> --}}
                                    
                                    <td>  {{$item->rfq_no}}</td>
                                    <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                                    <td>{{ $item->company_name }} - {{ $item->company_code }}</td>
                                    <td>{{ $item->gl_acc }} - {{ $item->gl_acc_code }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td>
                                        <span
                                            class="badge p-2 {{ $item->status == 'Active' ? 'badge-success' : 'badge-danger' }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>
                                    {{-- <td>
                                        <a href="/request/for/quotation/vendor/pdf/{{ $item->id }}">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>{{ $item->rfq_no }}
                                    </td> --}}
                                    <td>
                                        <a class="btn btn-outline-success"
                                            href="/request/for/quotation/pdf/{{ $item->rfq_no }}" type="button"
                                            target="_blank">View
                                        </a>
                                    </td>
                                    {{-- <td>
                                        @if ($item->status == 'Active')
                                            <span class="badge badge-success p-2">{{ $item->status }}</span>
                                        @else
                                            <span class="badge badge-danger p-2">{{ $item->status }}</span>
                                        @endif
                                    </td> --}}
                                    @php
                                        $count++;
                                    @endphp
                                </tr>
                            @endforeach

                        </tbody>

                        {{-- <tfoot style=" color: white; background: #333F4F;">
                            <tr>
                                <th colspan="5">Total</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot> --}}

                    </table>
                </div>
            </div>
        </div>

    </div>

@endsection



@section('script')

    {{-- <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script> --}}
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Include select2 CSS and JS files -->
    {{--    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    {{--
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script> --}}

    {{-- <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> --}}
    {{-- <scripttype="text/javascript"src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.22/pdfmake.min.js"></script> --}}
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js">
    

    // <!-- start - This is for export functionality only -->
     <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
     <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
     <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
     <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
 <script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
 <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
 <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    </script>


    <script type="text/javascript">
        $("#export_pdf").click(function() {
            html2canvas($('#loiDetailsTable')[0]).then(function(canvas) {
                var imgData = canvas.toDataURL('image/png');
                var imgWidth = 210; // A4 width in mm
                var pageHeight = 297; // A4 height in mm
                var imgHeight = canvas.height * imgWidth / canvas.width;
                var heightLeft = imgHeight;
                var doc = new pdfMake.createPdf({
                    pageSize: 'A4',
                    pageOrientation: 'landscape',
                    content: [{
                        image: imgData,
                        width: imgWidth,
                        height: imgHeight
                    }]
                });
                doc.download("table_data.pdf");
            });
        });
    </script>


    <script>
        $(document).ready(function() {

            $("#myButtonControlID").click(function(e) {
                // Add CSS styles to the HTML table to display gridlines
                $('div[id$=divTableDataHolder] table').css('border-collapse', 'collapse');
                $('div[id$=divTableDataHolder] th, div[id$=divTableDataHolder] td').css('border',
                    '1px solid #000');

                // Open the HTML content in a new Excel window
                var tableHtml = $('div[id$=divTableDataHolder]').html();
                var excelData = 'data:application/vnd.ms-excel,' + encodeURIComponent(tableHtml);
                window.open(excelData);

                e.preventDefault();
            });
        });
    </script>

    <script>
        // $(document).ready(function() {
        //     // responsive table

        //     $('#example23').DataTable({
        //         responsive: true,
        //         // dom: 'Bfrtip',
        //         // buttons: [
        //         //     'copy', 'csv', 'excel', 'pdf', 'print'
        //         // ]
        //     });
        //     // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
        //     //     'btn btn-primary mr-1');
        // });

        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });
        $(document).ready(function() {

            $('#create_form').click(function() {
                window.location.href = "{{ route('rfquo') }}";
            });

            $('#closeModalBtn').click(function() {
                $('#modal-xl').modal('hide');
            });

            function fetchData() {
                $.ajax({
                    url: '/get-request-for-purchase-data',
                    type: 'GET',
                    success: function(response) {
                        var titleData = response.titleData;

                        if (titleData) {
                            var cardHtml = `
                            <div class="card">
                                <h4 class="card-title" style="text-align: center; padding: 4px; margin-bottom: 4px; font-size: larger; margin-top: 4px; font-weight: 700;">
                                    LOI No: ${titleData.loi_no}
                                </h4>
                                <div class="card-body" style="border-top: 1px solid #9a9a9a; padding: 5px 8px 11px 8px;">
                                    <h5 style="color: #0074c7; margin-bottom: 4px;" class="card-title">Institute Name: </h5>
                                    <h6 class="card-title" style="margin-bottom: 0px;">${titleData.institute_name}</h6>
                                    <div style="text-align: center;">
                                        <span type="button" style="padding: 1px 12px 1px 12px;" class="btn btn-primary view-details-btn" data-loi="${titleData.loi_no}">View</span>
                                    </div>
                                </div>
                            </div>
                        `;
                            $('#cardContainer').append(cardHtml);
                        } else {
                            console.log("No data found.");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.status + ': ' + xhr.statusText);
                        console.error('Error:', error);
                        // alert('Error fetching document. Please try again later.');
                    }
                });
            }

            function fetchDetailsForLOINo(loiNo) {
                $.ajax({
                    url: '/get-details-for-loi-no',
                    type: 'post',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        loi_no: loiNo
                    },
                    success: function(response) {
                        var loiDetails = response.loiDetails;
                        var tbody = $('#loiDetailsTable tbody');
                        tbody.empty();

                        loiDetails.forEach(function(item) {
                            var verificationStatus = item.verification_by_store == 1 ?
                                'Verified' : 'Unverified';
                            var row = $('<tr>');

                            row.append(
                                $('<td>').text(item.loi_no || 'null'),
                                $('<td>').text(item.project_name || 'null'),
                                $('<td>').text(item.faculty_name || 'null'),
                                $('<td>').text(item.institute_name || 'null'),
                                $('<td>').text(item.department_name || 'null'),
                                $('<td>').text(item.description || 'null'),
                                $('<td>').text(item.item || 'null'),
                                $('<td>').text(item.item_code || 'null'),
                                $('<td>').text(item.measurement_name || 'null'),
                                $('<td>').text(item.fixed_assets_tag_no || 'null'),
                                $('<td>').text(item.brand || 'null'),
                                $('<td>').text(item.item_specification || 'null'),
                                $('<td>').text(item.total_qty || 'null'),
                                $('<td>').text(item.qty_available_in_store || 'null'),
                                $('<td>').text(item.required_qty || 'null'),
                                $('<td>').text(item.price_of_last_item_purchased || 'null'),
                                $('<td>').text(item.total_cost_by_last_item_purchased ||
                                    'null'),
                                $('<td>').text(item.budget_available || 'null'),
                                $('<td>').text(item.budget_status_by_item || 'null'),
                                $('<td>').text(verificationStatus),
                                $('<td>').text(item.approval_status_name || 'null'),
                                $('<td>').text(item.reject_reason || 'null')
                            );

                            tbody.append(row);
                        });

                        $('#modal-xl').modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.status + ': ' + xhr.statusText);
                        console.error('Error:', error);
                        alert('Error fetching data. Please try again later.');
                    }
                });
            }

            fetchData();

            $(document).on('click', '.view-details-btn', function() {
                var loiNo = $(this).data('loi');
                $('#modalLoiNo').text(loiNo);
                fetchDetailsForLOINo(loiNo);
            });
        });
    </script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            $('#table1').DataTable({
                ordering: true,
                dom: 'QBlfrtip',
       buttons: [
            {
                extend: 'colvis',
                collectionLayout: 'dt-button-collection fixed columns',
                collectionTitle: 'Column visibility control'
            }
        ],

                language: {
            searchBuilder: {
                title: {
                    0: 'Filter',
                    _: 'Filter (%d)'
                }
            },
            // dom: 'Bfrtip',
        },
        columnDefs: [{
            // searchBuilderTitle: 'Job',
            // targets: [1]
        }],

                initComplete: function() {
                    let myArray = ["SNO", "RFQ NO", "REQUEST DATE", "COMPANY", 'EXPENSE ACCOUNT', "DESCRIPTION", "STATUS","ACTION"];
                    let lastIndex = -1;
                    this.api().columns().every(function(index) {
                        if (myArray[index] == 'Action') {
                            return;
                        }
                        function removeBrTags(inputText) {
                            return inputText.replace(/<br>/g, '');
                        }
                        let column = this;
                        let select = $('<select class="select2"><option value="">' + myArray[index] + '</option></select>')
                            .appendTo($(column.header()).empty())
                            .on('change', function() {
                                let val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );
                                var cleanedText = removeBrTags(val);
                                column
                                    .search(cleanedText ? '^' + cleanedText + '$' : '', true, false)
                                    .draw();
                            });
                        $('.select2').select2({width: '100%'});
                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d + '</option>')
                        });
                    });
                }
            });
            updateTotals();
            $("#myDataTable tfoot tr th:nth-child(14)").text("");
            $("#myDataTable tfoot tr th:nth-child(15)").text("");
            $("#myDataTable tfoot tr th:nth-child(17)").text("");
            $("#myDataTable tfoot tr th:nth-child(18)").text("");
            $("#myDataTable tfoot tr th:nth-child(19)").text("");

            $('#group_acc_code').change(function(e) {
                e.preventDefault();
                var groupAccountCode = $(this).val();
                var loiNo = $('#loi').val();

                if (groupAccountCode === 'HUBGGA0006') {
                    $("#fixed_assets_th").show();
                    $("#fixed_assets_td").show();
                    $("#fixed_assets_tft_th").show();

                } else {
                    $("#fixed_assets_th").hide();
                    $("#fixed_assets_td").hide();
                    $("#fixed_assets_tft_th").hide();
                }

                var selectedGroupAccountCodes = ['BGCE0001'];
                var companyCode = $('#comp_code').val();

                var selectedOption = $(this).find(':selected');
                var groupTitle = selectedOption.text().trim().split('-')[0].trim();
                $('#group_title').val(groupTitle).prop('disabled', true);

                if (selectedGroupAccountCodes.includes(groupAccountCode)) {

                    $("#gl_hadig, #gl_acc_container, #gl_title_container").removeClass('d-none');

                    $("#gl_acc_code").select2({});

                    $.ajax({
                        url: "{{ route('letter-ofIndent-getDetailExpenseAccounts') }}",
                        method: "POST",
                        data: {
                            'company_code': companyCode,
                            'group_account_code': groupAccountCode,
                            'loi_no': loiNo
                        },
                        success: function(data) {
                            $("#gl_acc_code").html(data.glAccounts);
                            if (data.seletedname) {
                                $('#gl_title').val(data.seletedname).prop('disabled', true);

                            }
                        }
                    });
                } else {
                    $("#gl_hadig, #gl_acc_container, #gl_title_container").addClass('d-none');

                    // $("#gl_acc_code").select2('destroy');
                    $("#gl_acc_code").html('<option value="">--------- Select ---------</option>').trigger(
                        'change');

                }
            });

            $('#gl_acc_code').change(function() {
                var selectedOption = $(this).find(':selected');
                var groupTitle = selectedOption.text().trim().split('-')[0].trim();

                $('#gl_title').val(groupTitle).prop('disabled', true);
            });

            function selectAll(action) {
                const selectElements = document.querySelectorAll('.aprovl_code');

                selectElements.forEach((select) => {
                    if (action === 'approve') {
                        select.value = 'APPD';
                    } else if (action === 'reject') {
                        select.value = 'REJT';
                    }
                });
            }

            var previousData = {
                company_code: null,
                group_acc_id: null,
                gl_acc_id: null
            };

            var selectedLoiNos = [];

            function loadData() {

                var loiNo = $('#loi').val();

                count = $('.appendrowtable tbody tr').length - 1;

                if (selectedLoiNos.includes(loiNo)) {
                    swal.fire('Oops!', 'This loi_no has already been selected!', 'error');
                    return;
                } else {
                    $('#loadDataBtn').prop('disabled', false);
                }

                // Store previous data
                var prevCompCode = previousData.company_code;
                var prevGroupAccCode = previousData.group_acc_id;
                var prevGlAccCode = previousData.gl_acc_id;

                selectedLoiNos.push(loiNo);

                $.ajax({
                    url: "{{ route('fetchDataByRFPNo') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        'count': count,
                        rfp_no: loiNo
                    },

                    success: function(data) {

                        var changedValues = [];
                        if (prevCompCode !== null && prevCompCode !== data.letter_of_indent
                            .company_code) {
                            changedValues.push('Company');
                        }
                        if (prevGroupAccCode !== null && prevGroupAccCode !== data.letter_of_indent
                            .group_acc_id) {
                            changedValues.push('Expense Account');
                        }
                        if (prevGlAccCode !== null && prevGlAccCode !== data.letter_of_indent
                            .gl_acc_id) {
                            changedValues.push('Detail Expense Account');
                        }

                        if (changedValues.length > 0) {
                            var alertMessage =
                                'The following values have changed compared to previous loi_no selections: ' +
                                changedValues.join(', ') + '. Cannot load data.';

                            swal.fire({
                                title: 'Warning!',
                                text: alertMessage,
                                icon: 'warning',
                                confirmButtonText: 'OK'
                            });

                            // previousData.company_code = null;
                            // previousData.group_acc_id = null;
                            // previousData.gl_acc_id = null;
                            return;
                        }

                        previousData.company_code = data.letter_of_indent.company_code;
                        previousData.group_acc_id = data.letter_of_indent.group_acc_id;
                        previousData.gl_acc_id = data.letter_of_indent.gl_acc_id;

                        // Append rows only if there are no changed values
                        if (changedValues.length === 0) {
                            $('.appendrowtable tbody').append(data.append_row);

                            $('.appendrowtable tbody tr').each(function(index) {



                                $('#comp_code').val(data.letter_of_indent.company_code).trigger(
                                    'change');


                                var $selectProject = $('#proj_lst' + loiNo + index);
                                $selectProject.select2();
                                var projectId = data.letter_of_indent.products[index]
                                    .project_id;
                                if (projectId) {
                                    $selectProject.val(projectId).trigger('change');
                                } else {
                                    console.log('Project not found');
                                }

                                var $selectFaculty = $('#fac_lst' + loiNo + index);
                                $selectFaculty.select2();
                                var facultyId = data.letter_of_indent.products[index]
                                    .faculty_id;

                                if (facultyId) {
                                    $selectFaculty.val(facultyId).trigger('change');
                                } else {
                                    console.log('Faculty not found');
                                }

                                var $selectInstitute = $('#inst_lst' + loiNo + index);
                                $selectInstitute.select2();
                                var instituteId = data.letter_of_indent.products[index]
                                    .institute_id;

                                if (instituteId) {
                                    $selectInstitute.val(instituteId).trigger('change');
                                } else {
                                    console.log('Institute not found');
                                }

                                var $selectDepartment = $('#dpt_lst' + loiNo + index);
                                $selectDepartment.select2();
                                var departmentId = data.letter_of_indent.products[index]
                                    .department_id;

                                if (departmentId) {
                                    $selectDepartment.val(departmentId).trigger('change');
                                } else {
                                    console.log('Department not found');
                                }

                                $('#searchInput' + loiNo + index).autocomplete({
                                    source: data.suggestions,
                                    minLength: 1,
                                    select: function(event, ui) {
                                        var selectedItem = ui.item.value;
                                        var selectedItemId = data.itemDetails
                                            .find(item => item.item ===
                                                selectedItem).item_code;

                                        $.ajax({
                                            type: 'POST',
                                            url: "{{ route('letter-ofIndent-getMeasurementUnitCode') }}",
                                            data: {
                                                'selectedItem': selectedItem
                                            },
                                            dataType: 'json',
                                            success: function(
                                                response) {
                                                $('#itemCode' + loiNo +
                                                    index).val(
                                                    selectedItemId
                                                );

                                                $('#measurementUnitCode' +
                                                    loiNo +
                                                    index).val(
                                                    response
                                                    .measurement_unit_code
                                                );
                                            },
                                            error: function(xhr, status,
                                                error) {
                                                console.error(
                                                    error);
                                            }
                                        });
                                    }
                                });

                            });
                        }

                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            var readonlyState = {};

            function toggleReadonly() {

                $('tbody input.expened-text, tbody input.form-control, tbody input.input-box').each(function() {
                    var inputId = $(this).attr('id');
                    if (!(inputId in readonlyState)) {
                        readonlyState[inputId] = true;
                    }
                    $(this).prop('readonly', readonlyState[inputId]);
                });

                $('tbody .select2').each(function() {
                    var selectId = $(this).attr('id');
                    if (!(selectId in readonlyState)) {
                        readonlyState[selectId] = true;
                    }
                    $(this).prop('readonly', readonlyState[selectId]);
                });

                // Uncomment this block if you have checkboxes inside tbody
                // $('tbody .deleteRowbyCheckbox').each(function() {
                //     var checkboxId = $(this).attr('id');
                //     if (!(checkboxId in readonlyState)) {
                //         readonlyState[checkboxId] = true; // Initialize the state to true
                //     }
                //     $(this).prop('disabled', readonlyState[checkboxId]);
                // });
            }

            $('#loadDataBtn').on('click', function() {

                loadData();

                setTimeout(function() {
                    toggleReadonly();
                }, 1000);

                setTimeout(function() {
                    updateTotals();
                }, 1500);
            });


            $('#toggleEditModeBtn').on('click', function() {
                // Toggle the readonly state for all input fields and select2 elements
                for (var key in readonlyState) {
                    readonlyState[key] = !readonlyState[key];
                }
                toggleReadonly();
            });

            // Listen for changes in the select element
            $('#comp_code').change(function() {
                var selectedCompanyName = $(this).find(":selected").data('company-name');
                var selectedOption = $(this).find(':selected');
                updateDisabledInput(selectedOption, '#company_title');
                $('#titlecomp').val();
                $('#group_title').val('');
                $('#gl_title').val('');

                if ($(this).val() === '') {
                    $('.titlecomp').text('');
                } else {
                    $('.titlecomp').text(selectedCompanyName);
                }

                var companyCode = $(this).val();
                var loiNo = $('#loi').val();

                $.ajax({
                    url: "{{ url('/letter/indent/group-acc/by-company') }}",
                    method: "POST",
                    data: {
                        'company_code': companyCode,
                        'loi_no': loiNo
                    },
                    success: function(data) {
                        $("#group_acc_code").html(data.groupAccounts);
                        if (data.seletedvalue) {
                            $('#group_title').val(data.seletedvalue).prop('disabled', true);
                            var groupAccountCode = $("#group_acc_code").val();
                            var loiNo = $('#loi').val();

                            if (groupAccountCode === 'HUBGGA0006') {
                                $("#fixed_assets_th").show();
                                $("#fixed_assets_td").show();
                                $("#fixed_assets_tft_th").show();

                            } else {
                                $("#fixed_assets_th").hide();
                                $("#fixed_assets_td").hide();
                                $("#fixed_assets_tft_th").hide();
                            }
                            var selectedGroupAccountCodes = ['BGCE0001'];
                            var companyCode = $('#comp_code').val();
                            if (selectedGroupAccountCodes.includes(groupAccountCode)) {

                                $("#gl_hadig, #gl_acc_container, #gl_title_container")
                                    .removeClass('d-none');

                                $("#gl_acc_code").select2({});

                                $.ajax({
                                    url: "{{ route('letter-ofIndent-getDetailExpenseAccounts') }}",
                                    method: "POST",
                                    data: {
                                        'company_code': companyCode,
                                        'group_account_code': groupAccountCode,
                                        'loi_no': loiNo
                                    },
                                    success: function(data) {
                                        $("#gl_acc_code").html(data.glAccounts);
                                        if (data.seletedname) {
                                            $('#gl_title').val(data.seletedname)
                                                .prop('disabled', true);

                                        }
                                    }
                                });
                            } else {
                                $("#gl_hadig, #gl_acc_container, #gl_title_container").addClass(
                                    'd-none');

                                // $("#gl_acc_code").select2('destroy');
                                $("#gl_acc_code").html(
                                        '<option value="">--------- Select ---------</option>')
                                    .trigger(
                                        'change');
                            }
                        }
                    }
                });
            });

            function updateDisabledInput(selectedOption, inputFieldId) {
                var selectedText = selectedOption.text().trim();
                var companyName = selectedText.substring(selectedText.indexOf("(") + 1, selectedText.lastIndexOf(
                    ")"));
                $(inputFieldId).val(companyName).prop('disabled', true);
            }

            function ApprovalStatusOptions() {
                $.ajax({
                    url: "{{ route('letter-ofIndent-get-approval-status') }}",
                    type: 'GET',
                    success: function(response) {
                        $('#appvl_code').empty();
                        $('#appvl_code').append(response);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            ApprovalStatusOptions();

            function calculateDifferenceAndUpdate() {
                const budgetShort1Element = document.querySelector("#myDataTable tfoot tr th:nth-child(18)");
                const budgetShort2Element = document.querySelector("#myDataTable tfoot tr th:nth-child(19)");
                const result2Input = document.getElementById('result2');

                function calculateDifference() {
                    const budgetShort1Text = budgetShort1Element.textContent.trim();
                    const budgetShort2Text = budgetShort2Element.textContent.trim();

                    const budgetShort1 = parseFloat(budgetShort1Text);
                    const budgetShort2 = parseFloat(budgetShort2Text);

                    // Calculate difference and update input field
                    if (!isNaN(budgetShort1) && !isNaN(budgetShort2)) {
                        const difference = budgetShort2 - budgetShort1;
                        result2Input.value = difference < 0 ? difference : "";
                    } else {
                        result2Input.value = "";
                    }
                }

                calculateDifference();

                const observer = new MutationObserver(calculateDifference);
                const config = {
                    childList: true,
                    subtree: true,
                    characterData: true
                };
                observer.observe(budgetShort1Element, config);
                observer.observe(budgetShort2Element, config);
            }

            // Call the function whenever necessary
            calculateDifferenceAndUpdate();

            function updateBudgetStatus() {
                const budgetValue1 = parseFloat(document.querySelector("#myDataTable tfoot tr th:nth-child(18)")
                    .textContent
                    .trim());
                const budgetValue2 = parseFloat(document.querySelector("#myDataTable tfoot tr th:nth-child(19)")
                    .textContent
                    .trim());
                const inputBudgetStatus = document.getElementById('budgetStatus');

                if (budgetValue1 === 0 && budgetValue2 === 0) {
                    inputBudgetStatus.value = '';
                } else if (!isNaN(budgetValue1) && !isNaN(budgetValue2)) {
                    if (budgetValue1 > budgetValue2) {
                        inputBudgetStatus.value = 'Not Available';
                    } else {
                        inputBudgetStatus.value = 'Available';
                    }
                } else {
                    inputBudgetStatus.value = '';
                }
            }

            updateBudgetStatus();

            function observeBudgetValues() {
                const targetNode1 = document.querySelector("#myDataTable tfoot tr th:nth-child(18)");
                const targetNode2 = document.querySelector("#myDataTable tfoot tr th:nth-child(19)");

                const observer = new MutationObserver(updateBudgetStatus);
                const config = {
                    childList: true,
                    subtree: true,
                    characterData: true
                };

                observer.observe(targetNode1, config);
                observer.observe(targetNode2, config);
            }

            observeBudgetValues();

            function updateResult(inputId) {
                const value1 = parseInt(document.getElementById('input1' + inputId).value) || 0;
                const value2 = parseInt(document.getElementById('input2' + inputId).value) || 0;
                const value3 = parseInt(document.getElementById('input3' + inputId).value) || 0;
                const result = value1 - value2;
                // alert(result);
                if (result < 0) {
                    $('#result' + inputId).val(value1);
                } else {
                    $('#result' + inputId).val(result);
                }

                const input4 = document.getElementById('input4' + inputId);
                input4.value = value1 * value3;

                updateTotals();
            }

            function checkAvailability($id) {
                // alert($id);
                const input4 = parseInt(document.getElementById('input4' + $id).value) || 0;
                const input5 = parseInt(document.getElementById('input5' + $id).value) || 0;
                const input6 = document.getElementById('input6' + $id);

                if (input4 > input5) {
                    input6.value = 'Not Available';
                } else {
                    input6.value = 'Available';
                }
            }

            function updateTotals() {
                let totalInput1 = 0;
                let totalInput2 = 0;
                let totalInput3 = 0;
                let totalInput4 = 0;
                let totalInput5 = 0;

                // Update totals based on input field values
                $("#myDataTable tbody tr").each(function() {
                    totalInput1 += parseInt($(this).find(".input1").val()) || 0;
                    totalInput2 += parseInt($(this).find(".input2").val()) || 0;
                    totalInput3 += parseInt($(this).find(".input3").val()) || 0;
                    totalInput4 += parseInt($(this).find(".input4").val()) || 0;
                    totalInput5 += parseInt($(this).find(".input5").val()) || 0;
                });

                // Set the values of hidden inputs with the calculated totals
                document.getElementById("totalInput11").value = totalInput1;
                document.getElementById("totalInput22").value = totalInput2;
                document.getElementById("totalInput33").value = totalInput3;
                document.getElementById("totalInput44").value = totalInput4;
                document.getElementById("totalInput55").value = totalInput5;

                // Update the total values in the table footer
                $("#myDataTable tfoot tr th:nth-child(14)").text(totalInput1);
                $("#myDataTable tfoot tr th:nth-child(15)").text(totalInput2);
                $("#myDataTable tfoot tr th:nth-child(17)").text(totalInput3);
                $("#myDataTable tfoot tr th:nth-child(18)").text(totalInput4);
                $("#myDataTable tfoot tr th:nth-child(19)").text(totalInput5);
            }

            // Update totals after keyup events on specified input fields
            $(document).on('keyup', '.input1, .input2, .input3, .input4, .input5', function(e) {
                updateTotals();
                calculateDifferenceAndUpdate();
            });

            $(document).on('keyup', '.input1, .input2, .input3, .input5', function(e) {
                $id = $(this).attr('inputattr');

                updateResult($id);
                checkAvailability($id);
            });

            $(document).on('keyup', '.input4, .input5', function(e) {
                $id = $(this).attr('inputattr');
                checkAvailability($id);
            });

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();

                $('#SelectAllRow').prop('checked', false);

                updateTotals();
            });

            // document.getElementById('selectAllCheckbox').addEventListener('change', function() {
            //     const checkboxes = document.querySelectorAll('.row-checkbox');
            //     checkboxes.forEach(function(checkbox) {
            //         checkbox.checked = document.getElementById('selectAllCheckbox').checked;
            //     });
            // });

            $('#example23').DataTable({
             
            });

            $('#searchInput').on('keyup', function() {
                var selectedItem = $(this).val().trim();
                if (selectedItem === '') {
                    $('#measurementUnitCode').val('');
                }
            });

            $('#project_code').change(function() {

                var p_code = $(this).val();

                $.ajax({
                    url: "{{ url('/letter/indent/getinstitutebyproject') }}",
                    method: "POST",
                    data: {
                        'p_code': p_code
                    },
                    success: function(data) {
                        $("#i_code").html(data.institute);
                    }
                });
            });

            $('#faculty_code').change(function() {

                var f_code = $(this).val();

                $.ajax({
                    url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                    method: "POST",
                    data: {
                        'f_code': f_code
                    },
                    success: function(data) {
                        $("#dept_code").html(data.dept);
                    }
                });
            });

            $('#i_code').change(function() {
                var selectedOption = $(this).find(':selected');
                var instituteCode = selectedOption.val();

                $.ajax({
                    url: "{{ url('/letter/indent/getfacultybyinstitute') }}",
                    method: "POST",
                    data: {
                        'institute_code': instituteCode
                    },

                    success: function(data) {
                        $("#faculty_code").html(data.faculty);

                        var selectedFacultyOption = $("#faculty_code").find(':selected');
                        var selectedFacultyCode = selectedFacultyOption.val();

                        $('#faculty_title').val(selectedFacultyOption.text().trim().split('-')[
                            0].trim()).prop('disabled', true);

                        if (selectedFacultyCode !== '') {
                            $.ajax({
                                url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                                method: "POST",
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    'f_code': selectedFacultyCode
                                },
                                success: function(deptData) {
                                    $(".dept_listing").html(deptData.dept);

                                }
                            });
                        } else {
                            $("#dept_code").html('<option value="">Select Department</option>');
                        }
                    }
                });
            });
        });
    </script>

@endsection
