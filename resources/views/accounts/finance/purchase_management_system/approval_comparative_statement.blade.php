@extends('layout.finance_main')
@section('title', 'APPROVAL CS')

@section('main')

    <style>
        div#ui-datepicker-div {
            width: 350px;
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

        li.select2-selection__choice {
            background: #01c0c8 !important;
        }

        .Btn {
            background: #333F4F;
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

        #submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submitBtn {
            background: #333F4F;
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

        .select2-container {
            margin-top: 5px;
        }

        .select2-container .select2-selection--single {
            height: 38px;
            line-height: 38px;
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

        .col-md-5 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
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
            min-width: 200px;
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

        input#selectAllCheckbox {
            background: white;
        }

        input#input20 {
            width: 100px !important;
        }

        input#result0 {
            width: 100px !important;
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

        .fixed-header .page-wrapper,
        .fixed-layout .page-wrapper {
            padding-top: 17px !important;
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

        .fileItem {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: center;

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

        .btn-clr {
            background-color: #333f4f;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        /* Custom Button Styles for Revert and Wait */
        .btn-purple {
            background-color: #9b59b6;
            border-color: #9b59b6;
        }

        .btn-teal {
            background-color: #1abc9c;
            border-color: #1abc9c;
        }

        /* Ensure contrast for light colors */
        .text-dark {
            color: #2c3e50;
        }

        .text-white {
            color: #fff;
        }
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                        <h4>HAMDARD UNIVERSITY</h4>
                        <h4>APPROVAL FOR COMPARATIVE STATEMENT</h4>
                    </div>
                </div>
            </div>

            {{-- container --}}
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


                </div>
            </div>

        </div>
    </div>

    <div class="card show_table">

        <div class="card-body">
            {{-- <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6> --}}
            <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-8">
                    <div class="form-group ">
                        <h5 class="card-title" style="margin-top: 12px; font-weight: 600;">Search Status:</h5>
                        <div class="input-group" style="flex-wrap: nowrap;">
                            <form action="{{ route('ComparativeStatementApproval') }}" method="GET"
                                style="display: contents;">
                                <select id="status-select" name="search_status[]"
                                    class="submitted form-control custom-select select2" required multiple
                                    style="border-color: #ced4da; border-left: 0; box-shadow: none; height: 50px;">
                                    <option value="" disabled>Choose Status</option>
                                    <option value="approved"
                                        {{ in_array('approved', $selectedStatuses ?? []) ? 'selected' : '' }}>
                                        Approved
                                    </option>
                                    <option value="hold"
                                        {{ in_array('hold', $selectedStatuses ?? []) ? 'selected' : '' }}>
                                        Hold
                                    </option>
                                    <option value="pending"
                                        {{ in_array('pending', $selectedStatuses ?? []) ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="rejected"
                                        {{ in_array('rejected', $selectedStatuses ?? []) ? 'selected' : '' }}>
                                        Rejected
                                    </option>
                                    <option value="revert"
                                        {{ in_array('revert', $selectedStatuses ?? []) ? 'selected' : '' }}>
                                        Revert
                                    </option>
                                    <option value="wait"
                                        {{ in_array('wait', $selectedStatuses ?? []) ? 'selected' : '' }}>
                                        Wait
                                    </option>
                                </select>
                                <button class="btn btn-success" type="submit">Search</button>
                            </form>
                        </div>

                        <div class="text-danger" id="error-message" style="font-size: 13px;"></div>
                    </div>
                </div>
                <div class="col-md-2"></div>
            </div>
            <div class="row">
                <div class="col-md-2"></div>

                <div class="col-md-8" style="margin-top: -28px;">
                    <button type="button" id="select-all-status" class="btn btn-info submitted" style="margin-top: 10px;">
                        Select All Status
                    </button>
                    <button type="button" id="unselect-all-status" class="btn btn-warning submitted"
                        style="margin-top: 10px; margin-left: 10px;">
                        Unselect All Status
                    </button>
                    <div id="status-count"
                        style="margin-top: 16px;font-weight: 500;margin-left: 275px;display: inline-flex;position: absolute;margin-bottom: 7px;">
                        Total Count Of CS: <span id="status-count-badge" class="badge badge-info">0</span>
                    </div>
                </div>
                <div class="col-md-2"></div>

            </div>

            <div class="table-responsive  scrollitm-t-40">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>View</th>
                            <th>CS No</th>
                            <th>Company Code</th>
                            <th>Compare Type</th>
                            <th>Faculties</th>
                            <th>Previous Step</th>
                            <th>Step</th>
                            <th>Current Employee Name</th>
                            <th>Status</th>


                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($results as $statement)
                            <tr>
                                <td><a href="/comparative/statement/print/{{ $statement->cs_no }}"
                                        class="btn btn-primary">view</a></td>
                                <td>{{ $statement->cs_no }}</td>
                                <td>{{ $statement->company_code }}</td>
                                <td>{{ $statement->compare_type }}</td>
                                <td style="color: blue">{{ $statement->faculty }}</td>

                                <td>
                                    @if ($statement->previous_step_status != 'N/A')
                                        <a style="background-color: #00c292" class="btn btn-success" href="">Approve
                                            by {{ $statement->previous_step_emp_name }}</a>
                                    @else
                                        N/A
                                    @endif
                                </td> <!-- Displayed as "Employee Name" -->
                                <td>{{ $statement->step }}</td>

                                <td>{{ $statement->current_step_emp_name }} </td>

                                <td>
                                    @php
                                        $status = ucfirst($statement->current_step_status);
                                        $statusClass = '';
                                        $statusTextColor = '';

                                        // Assign status classes based on the current status
                                        switch ($status) {
                                            case 'Pending':
                                                $statusClass = 'btn-warning'; // Light yellow/orange for pending
                                                $statusTextColor = 'text-dark'; // Dark text for better readability
                                                break;
                                            case 'Hold':
                                                $statusClass = 'btn-primary'; // Muted blue for hold
                                                $statusTextColor = 'text-white'; // White text for contrast
                                                break;
                                            case 'Approved':
                                                $statusClass = 'btn-success'; // Green for approved (success)
                                                $statusTextColor = 'text-white'; // White text for contrast
                                                break;
                                            case 'Rejected':
                                                $statusClass = 'btn-danger'; // Rich red for rejection
                                                $statusTextColor = 'text-white'; // White text for contrast
                                                break;
                                            case 'Revert':
                                                $statusClass = 'btn-purple'; // Soft purple for revert
                                                $statusTextColor = 'text-white'; // White text for contrast
                                                break;
                                            case 'Wait':
                                                $statusClass = 'btn-teal'; // Soft teal for wait
                                                $statusTextColor = 'text-white'; // White text for contrast
                                                break;
                                            default:
                                                $statusClass = 'btn-light'; // Default light color for unknown statuses
                                                $statusTextColor = 'text-dark'; // Dark text for default
                                                break;
                                        }
                                    @endphp
                                    <a class="btn {{ $statusClass }} {{ $statusTextColor }}"
                                        href="/comparative/statement/approve/{{ $statement->cs_no }}/{{ $statement->step }}">
                                        {{ $status }}
                                    </a>
                                </td>


                            </tr>
                        @endforeach



                    </tbody>

                </table>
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

    <!-- start - This is for export functionality only -->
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {

            const table = $('#example23').DataTable({
                ordering: true,
                dom: 'Blfrtip',

                initComplete: function() {
                    // Define column indices for filtering
                    const filterColumns = [1, 3,
                    4]; // Indices for 'CS No', 'Compare Type', 'Faculties', and 'Status'

                    this.api().columns(filterColumns).every(function(index) {
                        let column = this;

                        // Create Select2 filter
                        let select = $('<select class="select2"><option value="">' + $(column
                                .header()).text() + '</option></select>')
                            .appendTo($(column.header()).empty())
                            .on('change', function() {
                                const val = $.fn.dataTable.util.escapeRegex($(this).val());
                                column
                                    .search(val ? '^' + val + '$' : '', true, false)
                                    .draw();
                            });

                        // Initialize Select2
                        select.select2({
                            placeholder: 'Select an option',
                            width: '100%'
                        });

                        // Populate Select2 with unique values from the column
                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d +
                                '</option>');
                        });
                    });
                }
            });

            const table1 = $('#example23').DataTable();


            function updateRowCount() {
                const totalRowCount = table1.rows().count();
                $('#status-count-badge').text(totalRowCount);
            }

            updateRowCount();

            table1.on('draw', function() {
                updateRowCount();
            });

            $('#search-btn').on('click', function() {
                updateRowCount();
            });
        });

        function updateRowCount() {
            const rowCount = $('#example23 tbody tr:visible').length;
            $('#status-count-badge').text(rowCount);
        }

        $('#select-all-status').click(function() {
            const selectElement = $('#status-select');
            const allOptions = selectElement.find('option:not([disabled])');

            allOptions.each(function() {
                $(this).prop('selected', true);
            });

            selectElement.select2('destroy').select2();
        });
        $('#status-select').select2({
            placeholder: "Choose Status",
            allowClear: true,
            width: '100%'
        });
        $('#status-select').on('change', function() {
            $('.select2-search__fieldselect2-search__field').addClass('select-text');

        });
        $('.select2-search__field').addClass('select-text');
        $('.select2-search--inline').css({
            'height': '36px',
            'display': 'inline-flex',
            'position': 'unset',
            'margin-top': '-3px'
        });


        $('#unselect-all-status').click(function() {
            const selectElement = $('#status-select');
            const countBadge = $('#status-count-badge');

            selectElement.val([]);

            selectElement.select2('destroy').select2();

        });
    </script>


@endsection
