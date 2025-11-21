@extends('layout.finance_main')
@section('title', 'ITEM REQUISITION')

@section('main')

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

    <style>
        div#ui-datepicker-div {
            width: 350px;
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
            min-width: 300px;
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
    </style>

    <div class="card">

        <div class="card-body">

            <div class="form-head mb-2 text-center">
                <div class="white-box p-1">
                    <h4>Finance Management System</h4>
                    <h4>Hamdard University</h4>
                    <h4 id="heading">Request to Create Item</h4>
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
                                    <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px"
                                            height="16px" role="img" aria-label="Danger:">
                                            <use xlink:href="#exclamation-triangle-fill" />
                                        </svg>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    {{-- <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                        <div>
                            Item is Already Created !
                        </div>
                    </div> --}}
                </div>
            </div>

            {{-- <form method="POST" id="myForm" enctype="multipart/form-data" action="{{ route('submit-wtr') }}"> --}}
            <form id="requestToCreateItem">
                @csrf

                <div class="">

                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                        style="gap: 3px; display: grid !important;
                        grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;
                        border-block-start: 2px solid #343a40;padding-top: 10px;padding-bottom: 2%;">
                        <button type="button" id="create_form" class="button nav-link button">Create New</button>
                        <button type="submit" class="btn btn-dropbox btn-clr" id="save" name="submit_type"
                            value="save">Save</button>
                        <button type="button" class="btn btn-dropbox btn-clr" id="view"
                            class="btn btn-dropbox btn-clr">Listing</button>
                    </div>

                    <div class="form">

                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <div class="table-responsive m-t-40">
                            <div align="right">
                                <button id="add_new_row" type="button" class="btn btn-primary submitted">
                                    <i class="fa fa-plus"></i> Add Row
                                </button>
                            </div>
                            <table id="example30"
                                class="display nowrap table table-hover table-responsive table-striped table-bordered"
                                style="width:100%">
                                <thead style="color: white;background: #16365c;">
                                    <tr>
                                        <th style="text-align:center;">
                                            <input type="checkbox" id="SelectAllRow">
                                        </th>
                                        <th>Item Name</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="text-align:center;padding: 18px;">
                                            <input type="checkbox" class="deleteRowbyCheckbox">
                                        </td>
                                        <td align="center">
                                            <input type="text" placeholder="Enter Item Name"
                                                class="expened-text submitted capitalize check_item" name="item[0][item]"
                                                data-row-index="0">
                                            <div class="row">
                                                <span id="duplicate_error_0" class="alert alert-danger"
                                                    style="display:none;color:red;width: 320px;">This Item is Already
                                                    Created!</span>
                                            </div>
                                        </td>
                                        <td align="center">
                                            <input type="text" name="item[0][description]"
                                                placeholder="Enter Description" class="expened-text submitted capitalize">
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot style="color: white;background: #16365c;">
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>


                            <button type="button" id="deleteSelected" class="btn btn-dribbble submitted"><svg
                                    xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                    height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path
                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                    <path
                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                </svg>Delete
                            </button>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card show_table" style="display: none">

        <div class="card-body">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive  scrollitm-t-40">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Item Name</th>
                            <th>Description</th>
                            <th>Requested At</th>
                            <th>Request Status</th>
                            @if (
                                $data_item->contains(function ($item) {
                                    return !is_null($item->remarks) && $item->remarks !== '';
                                }))
                                <th>Remarks In Case Of Rejection</th>
                            @endif


                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($data_item as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->item }}</td>
                                <td>{{ $item->description }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->requested_at)->format('d-m-Y H:i:s') }}</td>
                                <td>
                                    <span class="badge status status-{{ $item->id }}"
                                        style="font-size: 11.5px; color:#fff; background-color: 
                                        {{ 
                                            $item->status == 'Rejected' ? '#f44336' : 
                                            ($item->status == 'Created' ? '#4caf50' : 
                                            ($item->status == 'Reverted' ? '#ff9800' : '#2196f3')) 
                                        }}">
                                        {{ $item->status }}
                                    </span>
                                </td>

                                @if (
                                    $data_item->contains(function ($item) {
                                        return !is_null($item->remarks) && $item->remarks !== '';
                                    }))
                                    <td>{{ $item->remarks }}</td>
                                @endif

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection


@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="capitalizeInput.js"></script>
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
    <!-- end - This is for export functionality only -->
    <!-- select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function setupCapitalization() {
                const capitalizeInputs = document.querySelectorAll('.capitalize');

                capitalizeInputs.forEach(input => {
                    input.removeEventListener('input',
                        capitalize); // Remove existing event listener to prevent duplicates
                    input.addEventListener('input', capitalize);
                });
            }

            function capitalize(event) {
                const input = event.target;
                const value = input.value;
                if (value.length > 0) {
                    input.value = value.charAt(0).toUpperCase() + value.slice(1);
                }
            }

            setupCapitalization(); 
            
            $(document).ready(function() {
                var rowIndex = 0;

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                function debounce(func, delay) {
                    let debounceTimer;
                    return function() {
                        const context = this;
                        const args = arguments;
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(() => func.apply(context, args), delay);
                    };
                }

                function checkduplicatedata() {
                    var rowIndex = $(this).data('row-index');
                    var item = $(this).val().trim().toLowerCase();
                    var errorSpan = $('#duplicate_error_' + rowIndex);

                    if (!item) {
                        errorSpan.hide();
                        return; // Don't make an AJAX request if the input is empty
                    }

                    $.ajax({
                        url: "{{ url('/check-itemrequisitiondata') }}",
                        method: "POST",
                        data: {
                            'item': item
                        },
                        success: function(data) {
                            if (data.response.duplicate_error === 1) {
                                errorSpan.show();
                            } else {
                                errorSpan.hide();
                            }

                            updateButtonState();
                        },
                        error: function() {
                            console.error('Error occurred during duplicate check');
                        }
                    });
                }

                $(document).on('keyup', '.check_item', debounce(checkduplicatedata, 200));

                function updateButtonState() {
                    var isDuplicate = false;

                    $('.check_item').each(function() {
                        var rowIndex = $(this).data('row-index');
                        var errorSpan = $('#duplicate_error_' + rowIndex);

                        if (errorSpan.is(':visible')) {
                            isDuplicate = true;
                            return false; // Exit the loop early if a duplicate is found
                        }
                    });

                    if (isDuplicate) {
                        $('#save').attr('disabled', true);
                        $('#add_new_row').attr('disabled', true);
                    } else {
                        $('#save').attr('disabled', false);
                        $('#add_new_row').attr('disabled', false);
                    }
                }


                function addNewRow() {
                    rowIndex++;

                    var newRow = '<tr>';
                    newRow += `<td style="text-align:center;padding: 18px;">`;
                    newRow += ` <input type="checkbox" class="deleteRowbyCheckbox">`;
                    newRow += `</td>`;

                    newRow += `<td align="center">`;
                    newRow +=
                        ` <input type="text" placeholder="Enter Item Name" class="expened-text submitted capitalize check_item" required name="item[${rowIndex}][item]" data-row-index="${rowIndex}">`;
                    newRow += ` <div class="row">
                        <span id="duplicate_error_${rowIndex}" class="alert alert-danger" style="display:none;color:red;width: 320px;">This Item is Already Created!</span>
                    </div>`;
                    newRow += `</td>`;

                    newRow += `<td align="center">`;
                    newRow +=
                        `<input type="text" placeholder="Enter Description" class="expened-text submitted capitalize" name="item[${rowIndex}][description]">`;
                    newRow += `</td>`;

                    newRow += '</tr>';

                    $('#example30 tbody').append(newRow);

                    setupCapitalization(); // Set up event listeners for the new row
                    $('.select2').select2();
                }

                $('#add_new_row').on('click', function() {
                    addNewRow();
                });

                $('#SelectAllRow').on('change', function() {
                    if ($(this).is(':checked')) {
                        $('.deleteRowbyCheckbox').prop('checked', true);
                    } else {
                        $('.deleteRowbyCheckbox').prop('checked', false);
                    }
                });

                $('#deleteSelected').on('click', function() {
                    const selectedRows = $('.deleteRowbyCheckbox:checked');
                    selectedRows.closest('tr').remove();
                    $('#SelectAllRow').prop('checked', false);

                    if ($('#example30 tbody tr').length === 0) {
                        addNewRow();
                    }
                });
            });


        });
        //submit form
        //-----------------------------------------------------------------------
        $("#save").click(function() {
            $('#saved_as').val('active');
            var formData = new FormData($("#requestToCreateItem")[0]);
            var url = "{{ route('itemrequisition-store') }}"; // the script where you handle the form input.

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false, // Important! Prevent jQuery from automatically processing the data
                contentType: false,

                beforeSend: function() {
                    $('.loader').show();
                },

                complete: function() {
                    $('.loader').hide();
                }, // serializes the form's elements.

                success: function(data) {
                    if (!data.status) {
                        let errorMessages = Array.isArray(data.message) ? data.message.join('<br>') :
                            data.message;

                        Swal.fire({
                            title: 'Error',
                            html: errorMessages,
                            icon: 'error'
                        });
                    }

                    if (data.status) {
                        Swal.fire({
                            title: 'Operation Successful',
                            text: data.message,
                            icon: 'success'
                        });
                        $('#save').prop('disabled', true);
                        $('#print').prop('disabled', false);
                        $('.submitted').prop('disabled', true);
                    }
                },

                error: function(response) {
                    if (response.status === 422) {
                        let errors = response.responseJSON.message;
                        let errorMessages = errors.join('<br>');

                        Swal.fire({
                            title: 'Validation Error!',
                            html: errorMessages,
                            icon: 'error'
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'An unexpected error occurred.',
                            icon: 'error'
                        });
                    }
                }
            });

            return false; // avoid to execute the actual submit of the form.
        });


        //-----------------------------------------------------------------------

        // function print_pdf() {

        //     var wtr_no = $('#wtr_no').val();
        //     // alert(wtr_no);

        //     var url = '/withholdingtaxrate/pdf/' + wtr_no;

        //     console.log(url)
        //     $.ajax({
        //         type: "GET",
        //         url: url,
        //         xhrFields: {
        //             responseType: 'blob' // Set response type to blob
        //         },

        //         beforeSend: function() {
        //             $('.loader').show();
        //         },

        //         complete: function() {
        //             $('.loader').hide();
        //         }, // serializes the form's elements.

        //         success: function(data) {
        //             swal.fire('Withholding Tax Rate Downloaded',
        //                 data.message, "success");
        //             var blob = new Blob([data], {
        //                 type: 'application/pdf'
        //             });
        //             var link = document.createElement('a');
        //             link.href = window.URL.createObjectURL(blob);
        //             link.download = 'wtr.pdf';
        //             // Append the link to the document body and trigger the click event to initiate download
        //             document.body.appendChild(link);
        //             link.click();
        //             // Remove the link from the document body
        //             document.body.removeChild(link);
        //             console.log(data)
        //         }
        //     })
        // }

        $('#create_form').click(function() {
            window.location.href = "{{ route('itemrequisition-create') }}";
        });

        $("#view").click(function() {
            if ($('#view').html() == 'Form') {

                $('.show_table').hide()
                $('#print').show()
                $('#save_as_draft').show()
                $('#save').show()
                $('#create_form').show()
                $('.form').show()
                $('#view').text('Listing')
                $('#heading').text('Request to Create Item')
            } else {
                $('.form').hide()
                $('#print').hide()
                $('#save_as_draft').hide()
                $('#save').hide()
                $('#create_form').hide()
                $('#print').hide()
                $('.show_table').show()
                $('#view').text('Form')
                $('#heading').text('Listing Of Requested Item')
            }
        })


        // responsive table

        $(document).ready(function() {
            var table = $('#example23').DataTable({
                responsive: true,
                dom: 'Blfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                orderCellsTop: true,
                fixedHeader: true
            });
        });




        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        function measureTextWidth(input) {
            const style = window.getComputedStyle(input, null);
            const text = input.value || input.placeholder;
            const element = document.createElement('canvas');
            let context = element.getContext("2d");
            context.font = style.font;
            const width = context.measureText(text).width;
            return (
                parseInt(style.borderLeftWidth) +
                parseInt(style.paddingLeft) +
                Math.ceil(width) +
                1 +
                parseInt(style.paddingRight) +
                parseInt(style.borderRightWidth)
            );
        }

        function handleInputChange(event) {
            const input = event.target;
            input.style.width = measureTextWidth(input) + 'px';
        }

        function handleItemSelection(event) {
            const input = event.target;
            input.style.width = measureTextWidth(input) + 'px';
        }

        document.addEventListener('input', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });

        document.addEventListener('change', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });

        document.addEventListener('click', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleItemSelection(event);
            }
        });

        document.addEventListener('keyup', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });

        document.addEventListener('blur', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });

        document.addEventListener('focus', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });
    </script>

@endsection
