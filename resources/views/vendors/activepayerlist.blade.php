@extends('layout.finance_main')
@section('title', 'SRB & FBR ACTIVE PAYER LIST')
@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
        i.fas.fa-print.mr-4:hover {
            color: #333f4f !important;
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
            min-width: 200px;
            max-width: 100% !important;
        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;
        }

        .checkbox-wrapper {
            --borderColor: #333f4f;
            --borderWidth: 0.1em !important;
            margin-block-end: 0.3em !important;
            margin-inline-start: 0.1em !important;
        }

        input#selectAllCheckbox {
            background: white;
        }

        .quantity {
            display: inline-flex;
            border: 1px solid black;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background: #333f4f;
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

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            /* border-radius: 10px; */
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
            /* box-shadow: 10px 10px 5px #333F4F; */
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
            /* border-radius: 10px !important; */
        }

        /*
                                                                                                tr td:nth-child(4) {
                                                                                                    text-align: left;
                                                                                                } */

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
            background: #333f4f;
            color: white;
            cursor: pointer;
            width: 35%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .vertical-responsive-container {
            display: flex;
            flex-direction: column;
            height: 100%;
            max-height: 100%;
        }

        .vertical-responsive-content {
            flex-grow: 1;
            overflow-y: auto;
            /* Enable vertical scrolling if content overflows */
        }

        .fileItem {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .fileName {
            overflow: hidden;
            white-space: normal;
            word-wrap: break-word;
            margin-right: 10px;
        }

        .p-info {
            margin-bottom: 5px;
            font-weight: 500;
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

        .table thead tr th {
            font-size: 12px;
        }

        tbody tr td {
            font-size: 12px;
        }

        .btn.toggled {
            background-color: #004085;
            /* Darker primary color for toggled state */
            border-color: #004085;
            color: white;
        }

        .btn.active {
            background-color: #003366;
            /* Even darker color when active */
            border-color: #003366;
        }

        .btn:not(.toggled) {
            background-color: #007bff;
            /* Default primary color */
            border-color: #007bff;
            color: white;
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
    <div class="form-head mb-2 text-center">
        <div class="white-box p-1">
            <h4>ACCOUNTS & FINANCE MANAGEMENT SYSTEM</h4>
            <h4 class="titlecomp" id="comp_title"></h4>
            <h4>@yield('title')</h4>
        </div>
    </div>

    <div class="nav nav-tabs" id="nav-tab" role="tablist"
        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
        {{-- <button class="btn btn-dropbox " type="button" id="create_form">Upload File or Add Active Vendor</button> --}}
        <button id="fbr" type="button" class="toggle btn btn-primary Btn toggled">FBR Active Payer Listing</button>
        <button id="srb" type="button" class="toggle btn btn-primary Btn">SRB Active Payer Listing</button>

    </div>


    <div class="card show_table">

        <div class="card-body">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive  scrollitm-t-40">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Sr No.</th>
                            <th>NTN / CNIC</th>
                            <th>Name</th>
                            <th>Created at</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $count = 1;
                        @endphp

                        @foreach ($fbrList as $key => $item)
                            <tr>
                                <td>{{ $count }}</td>
                                <td>{{ $item->sr_no }}</td>
                                <td>{{ $item->ntn }}</td>
                                <td>
                                    @php
                                        $empName = null;
                                        if (preg_match('/^10\d{0,5}$/', $item->sr_no)) {
                                            $employee = DB::table('employees')
                                                ->where('emp_id', $item->sr_no)
                                                ->first();
                                            $empName = $employee ? $employee->emp_name : null;
                                        }
                                    @endphp

                                    {{ $empName ?? $item->vendor_company_name }}
                                </td>
                                <td>
                                    @if ($item->created_at)
                                        {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i:s') }}
                                    @else
                                        null
                                    @endif
                                </td>
                                @php $count++; @endphp
                            </tr>
                        @endforeach


                    </tbody>

                    <tfoot style=" color: white; background: #333F4F;">
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </div>
    </div>

    <div class="card show_srb_table" style="display: none">

        <div class="card-body">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive  scrollitm-t-40">
                <table id="example24" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Sr No.</th>
                            <th>NTN / CNIC</th>
                            <th>Business Name</th>
                            <th>Created at</th>
                            <th>Created by</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $count = 1;
                        @endphp

                        @foreach ($srbList as $key => $item)
                            <tr>
                                <td>{{ $count }}</td>
                                <td>{{ $item->sr_no }}</td>
                                <td>{{ $item->ntn }}</td>
                                <td>
                                    @php
                                        $empName = null;
                                        if (preg_match('/^10\d{0,5}$/', $item->sr_no)) {
                                            $employee = DB::table('employees')
                                                ->where('emp_id', $item->sr_no)
                                                ->first();
                                            $empName = $employee ? $employee->emp_name : null;
                                        }
                                    @endphp

                                    {{ $empName ?? $item->vendor_company_name }}
                                </td>
                                <td>
                                    @if ($item->created_at)
                                        {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i:s') }}
                                    @else
                                        null
                                    @endif
                                </td>
                                <td>
                                    @if ($item->created_by)
                                        {{ $item->emp_name ?? 'Unknown' }}- ({{ $item->created_by }})
                                    @else
                                        null
                                    @endif
                                </td>
                                @php $count++; @endphp
                            </tr>
                        @endforeach


                    </tbody>

                    <tfoot style=" color: white; background: #333F4F;">
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </div>
    </div>

@endsection


@section('script')

    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Include select2 CSS and JS files -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <script>
        jQuery('button#fbr').click(function() {
            jQuery('.show_srb_table').hide();

            jQuery('.show_table').show();
        });

        jQuery('button#srb').click(function() {
            jQuery('.show_srb_table').show();

            jQuery('.show_table').hide();
        });

        $('#create_form').click(function() {
            window.location.href = "{{ route('upload_fbr_status') }}";
        });

        $(document).ready(function() {

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip', // Define the placement of the buttons
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('#example24').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });


            $('#fbr').toggleClass('active', $('#fbr').hasClass('toggled'));

            $('.toggle').on('click', function() {
                $('.toggle').removeClass('toggled active');

                $(this).addClass('toggled active');
            });
        });
    </script>

@endsection
