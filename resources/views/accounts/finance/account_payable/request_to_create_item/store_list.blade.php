@extends('layout.finance_main')
@section('title', 'STORE ITEM REQUISITION')

@section('main')

    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
        .swal2-icon-content {
            display: none !important;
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

        .edit-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #007bff;
        }

        span.select2.select2-container {
            width: 260px !important;
        }

        .select2.select2-container {
            width: 100% !important;
        }

        .select2.select2-container .select2-selection {
            border: 1px solid #ccc;
            -webkit-border-radius: 3px;
            -moz-border-radius: 3px;
            border-radius: 3px;
            height: 34px;
            margin-bottom: 15px;
            outline: none !important;
            transition: all .15s ease-in-out;
        }

        .select2.select2-container .select2-selection .select2-selection__rendered {
            color: #333;
            line-height: 32px;
            padding-right: 33px;
        }

        .select2.select2-container .select2-selection .select2-selection__arrow {
            background: #f8f8f8;
            border-left: 1px solid #ccc;
            -webkit-border-radius: 0 3px 3px 0;
            -moz-border-radius: 0 3px 3px 0;
            border-radius: 0 3px 3px 0;
            height: 32px;
            width: 33px;
        }

        .select2.select2-container.select2-container--open .select2-selection.select2-selection--single {
            background: #f8f8f8;
        }

        .select2.select2-container.select2-container--open .select2-selection.select2-selection--single .select2-selection__arrow {
            -webkit-border-radius: 0 3px 0 0;
            -moz-border-radius: 0 3px 0 0;
            border-radius: 0 3px 0 0;
        }

        .select2.select2-container.select2-container--open .select2-selection.select2-selection--multiple {
            border: 1px solid #34495e;
        }

        .select2.select2-container .select2-selection--multiple {
            height: auto;
            min-height: 34px;
        }

        .select2.select2-container .select2-selection--multiple .select2-search--inline .select2-search__field {
            margin-top: 0;
            height: 32px;
        }

        /* .select2.select2-container .select2-selection--multiple .select2-selection__rendered {
                                                      display: block;
                                                      padding: 0 4px;
                                                      line-height: 29px;
                                                    } */

        .select2.select2-container .select2-selection--multiple .select2-selection__choice {
            background-color: #f8f8f8;
            border: 1px solid #ccc;
            -webkit-border-radius: 3px;
            -moz-border-radius: 3px;
            border-radius: 3px;
            margin: 4px 4px 0 0;
            padding: 0 6px 0 22px;
            height: 24px;
            line-height: 24px;
            font-size: 12px;
            position: relative;
        }

        .select2.select2-container .select2-selection--multiple .select2-selection__choice .select2-selection__choice__remove {
            position: absolute;
            top: 0;
            left: 0;
            height: 22px;
            width: 22px;
            margin: 0;
            text-align: center;
            color: #e74c3c;
            font-weight: bold;
            font-size: 16px;
        }

        .select2-container .select2-dropdown {
            background: transparent;
            border: none;
            margin-top: -5px;
        }

        .select2-container .select2-dropdown .select2-search {
            padding: 0;
        }

        .select2-container .select2-dropdown .select2-search input {
            outline: none !important;
            border: 1px solid #34495e !important;
            border-bottom: none !important;
            padding: 4px 6px !important;
        }

        .select2-container .select2-dropdown .select2-results {
            padding: 0;
        }

        .select2-container .select2-dropdown .select2-results ul {
            background: #fff;
            border: 1px solid #34495e;
        }

        .select2-container .select2-dropdown .select2-results ul .select2-results__option--highlighted[aria-selected] {
            background-color: #3498db;
        }

        .revert-remarks-box {
            padding: 10px 15px;
            /* Add some padding for space inside the box */
            background-color: #fffbe6;
            /* Light yellow background to make it stand out */
            border: 2px solid #ffcc00;
            /* Add a bold border to highlight the remarks */
            border-radius: 8px;
            /* Rounded corners for a modern look */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* Subtle shadow for depth */
            color: #333;
            /* Darker text color for readability */
            font-weight: 600;
            /* Bold font to emphasize the text */
            font-size: 13px;
            /* Ensure the text is legible */
            text-align: left;
            /* Align text to the left */
            max-width: 500px;
            /* Limit the width to keep it contained */
            margin: 5px auto;
            /* Center it and add some spacing */
        }

        .revert-remarks-box:hover {
            background-color: #fffae6;
            /* Slightly darken background on hover */
            border-color: #ffb700;
            /* Change border color to make it more prominent */
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2);
            /* Increase shadow on hover */
            transition: all 0.3s ease-in-out;
            /* Smooth transition for the hover effect */
        }




        /* Basic modal styling */
        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            z-index: 1050;
            /* On top */
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: rgba(0, 0, 0, 0.5);
            /* Black background with opacity */
            transition: opacity 0.3s ease;
        }

        /* Modal Dialog */
        .modal-dialog {
            max-width: 600px;
            /* Adjust width */
            margin: auto;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Modal Content */
        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            /* Rounded corners */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            /* Shadow effect */
        }

        /* Modal Header */
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #dee2e6;
        }

        .modal-title {
            font-size: 20px;
            font-weight: bold;
        }

        .close {
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
        }

        /* Modal Body */
        .modal-body {
            max-height: 300px;
            /* Limit modal height */
            overflow-y: auto;
            /* Scrollable content */
        }

        /* Modal Footer */
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            border-top: 1px solid #dee2e6;
        }

        /* Buttons */
        .btn-secondary {
            padding: 10px 15px;
            background-color: #6c757d;
            border: none;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }



        #openModalBtn {
            background-color: #007bff;
            color: white;
            padding: 5px 10px;
            line-height: 12px;
            font-size: 12px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            margin-left: 5px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        #openModalBtn:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        #openModalBtn:active {
            background-color: #003f7f;
            transform: scale(1);
        }

        .badge {
            display: inline-block;
            padding: 0.5em 1em;
            font-size: 12px;
            font-weight: bold;
            border-radius: 20px;
            text-align: center;
            text-transform: uppercase;
        }
    </style>

    <div class="card">


        <div class="card-body">

            <div class="form-head mb-2 text-center">
                <div class="white-box p-1">
                    <h4>Finance Management System</h4>
                    <h4>Hamdard University</h4>
                    <h4>Store Item Requisitions</h4>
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
                </div>
            </div>
            <div id="myModal" class="modal">
                <div class="modal-dialog modal-dialog-centered ">
                    <div class="modal-content">
                    </div>
                </div>
            </div>

            <div class="card show_table">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive scrollitm-t-40">
                        <table id="example23"
                            class="display nowrap text-center table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Head Of Item</th>
                                    <th>Head Of Item Type</th>
                                    <th>Select Group Of Item</th>
                                    <th>Select UOM</th>
                                    <th>Select Pack Size</th>
                                    <th>Item Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                    <th>Requested At</th>
                                    <th>Requested By</th>
                                    {{-- <th>Reason for Revert</th> --}}
                                    {{-- <th>Rejected At</th>
                                    <th>Rejected By</th>
                                    <th>Item Created At</th>
                                    <th>Item Created By</th> --}}
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($filtered_created_item as $key => $item)
                                    <tr>
                                        <form id="requestToCreateItemform-{{ $item->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            @if (
                                                (isset($item->status) && $item->status == 'Reverted') ||
                                                    (isset($item->group_of_item_code) && $item->group_of_item_code !== null))
                                                @php
                                                    try {
                                                        $head_of_itemmm = DB::table('acc_head_of_items')
                                                            ->where('head_of_item_code', $item->head_of_item_code)
                                                            ->value('head_of_item');

                                                        if (!$head_of_itemm) {
                                                            $head_of_itemm = 'N/A';
                                                        }

                                                        $head_of_item_typee = DB::table('acc_head_of_items_type')
                                                            ->where(
                                                                'head_of_item_type_code',
                                                                $item->head_of_item_type_code,
                                                            )
                                                            ->value('head_of_item_type');

                                                        if (!$head_of_item_typee) {
                                                            $head_of_item_typee = 'N/A';
                                                        }
                                                    } catch (\Exception $e) {
                                                        $head_of_itemm = 'Error retrieving head of item';
                                                        $head_of_item_typee = 'Error retrieving head of item type';
                                                    }
                                                @endphp

                                                <td>
                                                    <input type="text" class="form-control submitted-{{ $item->id }}"
                                                        value="{{ $head_of_itemm }}"
                                                        name="product[{{ $key }}][head_of_item]" readonly
                                                        style="min-width: 200px">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control"
                                                        value="{{ $head_of_item_typee }}" readonly style="min-width: 200px"
                                                        name="product[{{ $key }}][head_of_item_type]">
                                                </td>
                                            @elseif(isset($item->status) && $item->status == 'Pending')
                                                <td><input type="text" class="form-control" readonly
                                                        style="min-width: 200px"
                                                        name="product[{{ $key }}][head_of_item]"></td>
                                                <td><input type="text" class="form-control" readonly
                                                        style="min-width: 200px"
                                                        name="product[{{ $key }}][head_of_item_type]"></td>
                                            @endif

                                            <td>
                                                @if ((isset($item->status) && $item->status == 'Pending') || $item->status == 'Reverted')
                                                    <div class="input-group"
                                                        style="position: relative;display: inline-block;font-size: 13px;color: white;">
                                                        <select name="product[{{ $key }}][group_of_item_code]"
                                                            class="form-control submitted-{{ $item->id }} select2"
                                                            required onchange="handleSelectChange(this)">
                                                            <option value="">Select</option>
                                                            @foreach ($group_of_item as $val)
                                                                <option value="{{ $val->group_of_item_code }}"
                                                                    @if ($val->group_of_item_code === $item->group_of_item_code) selected @endif>
                                                                    {{ $val->group_of_item_code . ' (' . $val->group_of_item . ')' }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        @if ($item->status == 'Reverted' || $item->group_of_item_code !== null)
                                                            <div class="d-none">
                                                                <input type="text" name="requestToCreateItem"
                                                                    value="1">
                                                                <input type="text"
                                                                    value="{{ $item->head_of_item_code }}"
                                                                    class="form-control submitted-{{ $item->id }} "
                                                                    name="product[{{ $key }}][head_of_item_code]">
                                                                <input type="text" name="reject" id="store_reject">
                                                                <input type="text"
                                                                    value="{{ $item->head_of_item_type_code }}"
                                                                    class="form-control submitted-{{ $item->id }}"
                                                                    name="product[{{ $key }}][head_of_item_type_code]">
                                                            </div>
                                                        @elseif(isset($item->status) && $item->status == 'Pending')
                                                            <div class="d-none">
                                                                <input type="text" name="requestToCreateItem"
                                                                    value="1">
                                                                <input type="text"
                                                                    class="form-control submitted-{{ $item->id }} "
                                                                    name="product[{{ $key }}][head_of_item_code]">
                                                                <input type="text" name="reject" id="store_reject">
                                                                <input type="text"
                                                                    class="form-control submitted-{{ $item->id }}"
                                                                    name="product[{{ $key }}][head_of_item_type_code]">
                                                            </div>
                                                        @endif
                                                        <button class="badge badge-cyan openModalButton"
                                                            data-id="{{ $key }}" type="button">Edit</button>

                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <select name="product[{{ $key }}][measurement_of_unit_code]"
                                                    class="form-control submitted-{{ $item->id }} select2 measurement-dropdown"
                                                    style="width: 150px !important;"
                                                    data-item-status="{{ $item->status }}"
                                                    {{ $item->status == 'Reverted' || $item->group_of_item_code ? '' : 'disabled' }}>


                                                    <option value="">Select</option>

                                                    @if ($item->status == 'Reverted' || $item->group_of_item_code !== null)
                                                        @foreach ($mou as $val)
                                                            <option value="{{ $val->measurement_of_unit_code }}"
                                                                @if ($val->measurement_of_unit_code === $item->measurement_of_unit_code) selected @endif>
                                                                {{ $val->measurement_of_unit_code . ' (' . $val->measurement_of_unit . ')' }}
                                                            </option>
                                                        @endforeach
                                                    @endif

                                                </select>
                                            </td>
                                            <td>
                                                @if (
                                                    (isset($item->status) && $item->status == 'Pending') ||
                                                        (isset($item->group_of_item_code) && $item->group_of_item_code !== null))
                                                    <select name="product[{{ $key }}][pack_size]"
                                                        class="form-control submitted-{{ $item->id }} select2"
                                                        style="width: 80px !important;">
                                                        <option value="">Select</option>
                                                        @if ($item->status == 'Reverted' || $item->group_of_item_code !== null)
                                                            @foreach ($ps as $val)
                                                                <option value="{{ $val->pack_size }}"
                                                                    @if ($val->pack_size === $item->pack_size) selected @endif>
                                                                    {{ $val->pack_size }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->status == 'Pending' || $item->status == 'Reverted')
                                                    <div class="input-group" style="position: relative;">
                                                        <input type="text"
                                                            class="form-control item-name-{{ $item->id }}"
                                                            name="product[{{ $key }}][item]" required
                                                            style="min-width: 200px; opacity: inherit; padding-right: 30px;"
                                                            readonly value="{{ $item->item }}">
                                                        <i class="fas fa-edit edit-icon"
                                                            onclick="toggleEditItemName({{ $item->id }})"
                                                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
                                                    </div>
                                                @else
                                                    {{ $item->item }}
                                                @endif

                                            </td>
                                            <td>
                                                @if ((isset($item->status) && $item->status == 'Pending') || $item->status == 'Reverted')
                                                    <input type="text" class="form-control"
                                                        style="min-width: 140px;opacity: inherit;" readonly
                                                        value="{{ $item->description }}">
                                                @else
                                                    {{ $item->description }}
                                                @endif
                                            </td>
                                            @php
                                                $empName = '';
                                                if ($item->status == 'Reverted' && !empty($item->reverted_by)) {
                                                    $employee = \App\Models\Employee::where(
                                                        'emp_id',
                                                        $item->reverted_by,
                                                    )->first();
                                                    if ($employee) {
                                                        $empName = $employee->emp_name;
                                                    }
                                                    // dd($empName);
                                                }
                                            @endphp

                                            <td>
                                                <span class="badge status status-{{ $item->id }}"
                                                    style="font-size: 11.5px; color:#fff; background-color: 
                                                        {{ $item->status == 'Rejected'
                                                            ? '#f44336'
                                                            : ($item->status == 'Created'
                                                                ? '#4caf50'
                                                                : ($item->status == 'Reverted'
                                                                    ? '#ff9800'
                                                                    : '#2196f3')) }}">
                                                    {{ $item->status }} @if ($item->reverted_by)
                                                        <br>By {{ $empName }}
                                                    @endif
                                                </span>
                                            </td>



                                            <td>
                                                @if ((isset($item->status) && $item->status == 'Pending') || $item->status == 'Reverted')
                                                    <button type="button" style="font-size: 10px; padding:5px;"
                                                        class="btn btn-primary add-item-button-{{ $item->id }}"
                                                        onclick="addItem({{ $item->id }})">Approve</button>

                                                    <a style="font-size: 10px; padding:5px; color:#fff"
                                                        onclick="rejectItem({{ $item->id }})"
                                                        class="btn btn-dribbble reject-button reject-button-{{ $item->id }}">Reject</a>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->requested_at)
                                                    {{ \Carbon\Carbon::parse($item->requested_at)->format('d-m-Y H:i:s') }}
                                                @endif
                                            </td>
                                            <td>
                                                {{ $item->requested_by }}
                                                @if ($item->requested_by)
                                                    -({{ $item->requested_emp }})
                                                @endif
                                            </td>
                                            {{-- <td>
                                                @if ($item->status == 'Reverted')
                                                    <div class="revert-remarks-box revert-remarks-{{ $item->id }}">
                                                        {!! nl2br(e(wordwrap($item->revert_remarks, 70, "\n", true))) !!}
                                                    </div>
                                                @else
                                                @endif
                                            </td> --}}


                                            {{-- <td class="rejected-at-{{ $item->id }}">
                                            @if ($item->rejected_at)
                                                {{ \Carbon\Carbon::parse($item->rejected_at)->format('d-m-Y H:i:s') }}
                                            @endif
                                        </td>
                                        <td class="rejected-by-{{ $item->id }}">
                                            {{ $item->rejected_by }}
                                            @if ($item->rejected_by)
                                                -({{ $item->rejected_emp }})
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->item_created_at)
                                                {{ \Carbon\Carbon::parse($item->item_created_at)->format('d-m-Y H:i:s') }}
                                            @endif
                                        </td>
                                        <td>
                                            {{ $item->item_created_by }}
                                            @if ($item->item_created_by)
                                                -({{ $item->created_emp }})
                                            @endif
                                        </td> --}}
                                        </form>
                                    </tr>
                                @endforeach
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
    {{-- {{ dd($head_of_item) }} --}}


@endsection


@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css">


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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        // function openModal(rowIndex) {
        //     const modal = document.getElementById('myModal');
        //     modal.style.display = 'block';

        // }

        // document.querySelectorAll('.openModalButton').forEach(button => {
        //     button.addEventListener('click', () => {
        //         const rowIndex = button.id.split('-')[1];
        //         openModal(rowIndex);
        //     });
        // });

        // const closeModalBtn = document.getElementById('closeModalBtn');
        // const closeFooterBtn = document.getElementById('closeFooterBtn');
        // const modal = document.getElementById('myModal');

        // closeModalBtn.addEventListener('click', () => {
        //     modal.style.display = 'none';
        // });

        // closeFooterBtn.addEventListener('click', () => {
        //     modal.style.display = 'none';
        // });

        // window.onclick = function(event) {
        //     if (event.target == modal) {
        //         modal.style.display = 'none';
        //     }
        // }
    </script>

    <script>
        $(document).ready(function() {
            $(".js-select2").select2({
                closeOnSelect: false
            });
            //         setTimeout(function() {
            //     location.reload();
            // }, 900000);



        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function toggleEditItemName(itemId) {
            let inputField = document.querySelector(`.item-name-${itemId}`);
            inputField.readOnly = !inputField.readOnly;
            if (!inputField.readOnly) {
                inputField.focus();

                inputField.addEventListener('keydown', function(event) {
                    if (event.key === 'Enter') {
                        inputField.readOnly = true;
                    }
                });

                inputField.addEventListener('blur', function() {
                    inputField.readOnly = true;
                });
            }
        }

        function addItem(itemId) {
            let id = itemId;
            var formId = '#requestToCreateItemform-' + id;
            var formData = new FormData($(formId)[0]);
            formData.append('item_id', id);

            var url = "{{ route('itemrequisition-storesubmit') }}";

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
                success: function(response) {
                    console.log(response);
                    if (!response.status) {
                        let errorMessages = Array.isArray(response.message) ? response.message.join('<br>') :
                            response.message;
                        Swal.fire({
                            title: 'Error',
                            html: errorMessages,
                            icon: 'error'
                        });
                    }
                    if (response.status == true) {
                        Swal.fire({
                            title: 'Operation Successful',
                            text: response.message,
                            icon: 'success'
                        });

                        $(".submitted-" + id).prop('disabled', true);

                        $('#requestToCreateItemform-' + id).closest('tr').find('.status-' + id)
                            .text('Approved')
                            .removeClass('bg-primary')
                            .addClass('bg-success');

                        $('.add-item-button-' + id).hide();
                        $('.reject-button-' + id).hide();
                        $('.revert-remarks-' + id).hide();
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
            return false;
        }

        function rejectItem(rowTd) {
            let id = rowTd;
            let statusElement = $(document).find(".status-" + id);
            var store_reject = $("#store_reject").val();

            if (statusElement.hasClass("Rejected")) {
                Swal.fire({
                    title: 'Item is Already Rejected!',
                    icon: 'info',
                    timer: 1400,
                    showConfirmButton: false
                });
                return;
            }

            Swal.fire({
                title: 'Are You Sure You Want to Reject Item?',
                input: 'text',
                inputPlaceholder: 'Enter Your Remarks',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Remarks are required!';
                    }
                    if (/^\d+$/.test(value)) {
                        return 'Only non-numeric characters are allowed!';
                    }
                    return null;
                },
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                dangerMode: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('item-reject') }}",
                        data: {
                            rowTd: rowTd,
                            storeReject: store_reject,
                            reason: result.value,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status) {

                                // Update status to 'Rejected'
                                $(document).find(".status-" + id).removeClass("badge badge-light")
                                    .addClass("badge bg-danger").removeClass("Pending").addClass(
                                        "Rejected").text("Rejected");
                                $(document).find(".remarks-" + id).text(response.data.remarks);
                                // Hide the buttons
                                $(document).find(".add-item-button-" + id).hide();
                                $(document).find(".reject-button-" + id).hide();
                                $(document).find(".revert-remarks-" + id).hide();

                                $(document).find(".submitted-" + id).prop('disabled', true);

                                Swal.fire({
                                    title: 'Item Rejected Successfully!',
                                    icon: 'success',
                                    timer: 1100,
                                    showConfirmButton: false
                                });
                            } else {
                                Swal.fire({
                                    title: 'Oops!',
                                    text: response.message,
                                    icon: 'error'
                                });
                            }
                        },
                        error: function(error) {
                            Swal.fire({
                                title: 'Oops!',
                                text: 'An Error Occurred While Rejecting Item!',
                                icon: 'error'
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Item is not Rejected!',
                        icon: 'info',
                        timer: 1400,
                        showConfirmButton: false
                    });
                }
            });
        }





        var company_list = @json($company_list);
        var head_of_item = @json($head_of_item);
        var head_of_item_type = @json($head_of_item_type);
        var group_of_item = @json($group_of_item);
        var sub_gl = @json($sub_gl);
        var mou = @json($mou);
        var ps = @json($ps);

        $(document).on('click', '#update_btn', function(e) {
            e.preventDefault();

            const requiredFields = ['#c_assign_company', '#c_head_of_item_code', '#c_head_of_item_type_code',
                '#c_group_of_item', '#c_group_of_item_code'
            ];
            const allFilled = requiredFields.every(field => $(field).val() !== '');

            if (!allFilled) {
                swal.fire('Error', 'Please fill all required fields.', "error");
                return; // Prevent further execution if fields are not filled
            }

            var compCode = $('#c_assign_company').val();
            var headItem = $('#c_head_of_item_code').val();
            var headItemType = $('#c_head_of_item_type_code').val();
            var groupCode = $('#c_group_of_item').val();
            var itemId = $('#group_id').val();

            // Disable the button and fields while processing
            $(this).prop('disabled', true);
            requiredFields.forEach(field => $(field).prop('disabled', true));

            var formData = new FormData($("#group_of_item_edit")[0]);
            formData.append('assign_company', compCode);
            formData.append('head_of_item_code', headItem);
            formData.append('head_of_item_type_code', headItemType);
            formData.append('group_of_item', groupCode);
            formData.append('id', itemId);

            var url = "{{ route('upd-group-item') }}";
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('.loader').show(); // Show loader
                },
                complete: function() {
                    $('.loader').hide(); // Hide loader
                },
                success: function(data) {
                    if (!data.status) {
                        let message = Array.isArray(data.message) ? data.message.join('\n') : data
                            .message;
                        swal.fire('Error', message, "error");

                        // Re-enable button and fields in case of error
                        $(this).prop('disabled', false);
                        requiredFields.forEach(field => $(field).prop('disabled', false));
                    } else {
                        swal.fire('Operation Successful', data.message, "success").then(() => {
                            $('#myModal').modal('hide');
                            location.reload(); // Reload the page
                        });
                    }
                },
                error: function(xhr) {
                    console.log(xhr, "Error Check");
                    swal.fire('Error', 'An unexpected error occurred.', "error");

                    // Re-enable button and fields in case of error
                    $(this).prop('disabled', false);
                    requiredFields.forEach(field => $(field).prop('disabled', false));
                }
            });
        });



        function openModal(itemId) {
            var groupOfItemCode = $(`[name="product[${itemId}][group_of_item_code]"]`).val();
            console.log(groupOfItemCode);
            if (!groupOfItemCode) {
                alert("Please select a Group of Item Code first then you can edit!");
                return;
            }

            var selected_item = group_of_item.find(item => item.group_of_item_code === groupOfItemCode);
            if (!selected_item) {
                alert("Invalid Group of Item Code selected.");
                return;
            }

            const modalHtml = `
        <div class="modal-header">
            <h5 class="modal-title" style="text-align:center;">Edit Group Of Item</h5>
            <button type="button" class="close" id="closeModalBtn">&times;</button>
        </div>
        <form id="group_of_item_edit" action="" method="POST">
            <div class="d-none">
           <input type="" class="form-control" readonly id="group_id" name="group_id" value="${selected_item.id}">
          </div>
           <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="font-weight-bold">Select Company Code</label>
                            <div class="input-group mb-3">
                                <select name="assign_company" id="c_assign_company" class="form-control select2" required>
                                    ${company_list.map(item => `
                                                    <option value="${item.company_code}" ${selected_item.assign_company === item.company_code ? 'selected' : ''}>
                                                        ${item.company_code} (${item.company_name})
                                                    </option>
                                                `).join('')}
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="font-weight-bold">Select Head Of Item Code</label>
                            <div class="input-group mb-3">
                                <select name="head_of_item_code" id="c_head_of_item_code" class="form-control select2" required>
                                    ${head_of_item.map(item => `
                                                    <option value="${item.head_of_item_code}" ${selected_item.head_of_item_code === item.head_of_item_code ? 'selected' : ''}>
                                                        ${item.head_of_item_code} (${item.head_of_item})
                                                    </option>
                                                `).join('')}
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="font-weight-bold">Select Head Of Item Type Code</label>
                            <div class="input-group mb-3">
                                <select name="head_of_item_type_code" id="c_head_of_item_type_code" class="form-control select2" required>
                                    ${head_of_item_type.map(item => `
                                                    <option value="${item.head_of_item_type_code}" ${selected_item.head_of_item_type_code === item.head_of_item_type_code ? 'selected' : ''}>
                                                        ${item.head_of_item_type_code} (${item.head_of_item_type})
                                                    </option>
                                                `).join('')}
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="font-weight-bold">Group Of Item Code</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="c_group_of_item_code" name="group_of_item_code" value="${selected_item.group_of_item_code}" readonly required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="font-weight-bold">Group Of Item</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="c_group_of_item" name="group_of_item" value="${selected_item.group_of_item}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="update_btn" class="btn btn-primary">Save changes</button>
            </div>
        </form>
    `;

            $('#myModal .modal-content').html(modalHtml);
            $('#myModal').modal('show');

            $('#closeModalBtn').on('click', function() {
                $('#myModal').modal('hide');
            });
        }

        $(document).on('click', '.openModalButton', function() {
            var itemId = $(this).data('id');
            openModal(itemId);
        });


        function handleSelectChange(selected) {
            appendOptions(selected);
            autoSelectedValue(selected);
            // appendModal(selected);
        }

        function updateOptions(type, companyCode, rowIndex) {
            var filteredOptions = [];
            switch (type) {
                case 'sub_gl':
                    filteredOptions = sub_gl.filter(function(item) {
                        return item.company === companyCode;
                    });
                    updateSelectOptions(`[name="product[${rowIndex}][sub_gl_acc_code]"]`, filteredOptions,
                        'sub_gl_acc_code', 'sub_gl_acc');
                    break;

                case 'measurement_of_unit':
                    filteredOptions = mou.filter(function(item) {
                        return item.assign_company === companyCode;
                    });
                    updateSelectOptions(`[name="product[${rowIndex}][measurement_of_unit_code]"]`, filteredOptions,
                        'measurement_of_unit_code', 'measurement_of_unit');
                    break;
                case 'pack_size':
                    filteredOptions = ps.filter(function(item) {
                        return item.assign_company === companyCode;
                    });
                    $(`[name="product[${rowIndex}][pack_size]"]`).empty();
                    $(`[name="product[${rowIndex}][pack_size]"]`).append('<option value="">Select</option>');
                    $.each(filteredOptions, function(index, item) {
                        $(`[name="product[${rowIndex}][pack_size]"]`).append('<option value="' + item.pack_size +
                            '">' + item.pack_size + '</option>');
                    });

                    break;
            }
        }

        function appendOptions(selected) {
            var selectedValue = selected.value;
            var rowIndex = selected.name.match(/\d+/)[0];

            if (selected.name.includes('group_of_item_code')) {
                var selectedCompany = 'HU';
                var company = group_of_item.find(function(item) {
                    return item.group_of_item_code === selectedValue;
                });
                // console.log(company);
                if (company) {
                    $(`[name="product[${rowIndex}][sub_gl_acc_code]"]`).prop('disabled', false);
                    $(`[name="product[${rowIndex}][measurement_of_unit_code]"]`).prop('disabled', false);
                    $(`[name="product[${rowIndex}][pack_size]"]`).prop('disabled', false);

                    updateOptions('sub_gl', selectedCompany, rowIndex);
                    updateOptions('measurement_of_unit', selectedCompany, rowIndex);
                    updateOptions('pack_size', selectedCompany, rowIndex);
                } else {
                    disableSelectOptions(`[name="product[${rowIndex}][sub_gl_acc_code]"]`);
                    disableSelectOptions(`[name="product[${rowIndex}][measurement_of_unit_code]"]`);
                    disableSelectOptions(`[name="product[${rowIndex}][pack_size]"]`);

                    $(`[name="product[${rowIndex}][sub_gl_acc_code]"]`).prop('disabled', true);
                    $(`[name="product[${rowIndex}][measurement_of_unit_code]"]`).prop('disabled', true);
                    $(`[name="product[${rowIndex}][pack_size]"]`).prop('disabled', true);
                }
            } else {
                disableSelectOptions(`[name="product[${rowIndex}][sub_gl_acc_code]"]`);
                disableSelectOptions(`[name="product[${rowIndex}][measurement_of_unit_code]"]`);
                disableSelectOptions(`[name="product[${rowIndex}][pack_size]"]`);

                $(`[name="product[${rowIndex}][sub_gl_acc_code]"]`).prop('disabled', true);
                $(`[name="product[${rowIndex}][measurement_of_unit_code]"]`).prop('disabled', true);
                $(`[name="product[${rowIndex}][pack_size]"]`).prop('disabled', true);

            }
        }

        function autoSelectedValue(selected) {
            var selectedValue = selected.value;
            var rowIndex = selected.name.match(/\d+/)[0];
            // console.log(rowIndex)


            selected_item = $(`[name="product[${rowIndex}][group_of_item_code]"]`).val()
            // console.log(selected_item, "item")
            if (selected_item) {

                var filtered_item_code = group_of_item.find(function(item) {
                    return item.group_of_item_code === selected_item;
                });
                // alert(filtered_item_code.id);
                // var btnId = $('#openModalBtn-').attr('id', filtered_item_code.id);
                // alert(btnId);
                $(`[name="product[${rowIndex}][assign_company]"]`).empty();
                $(`[name="product[${rowIndex}][head_of_item_code]"]`).empty();
                $(`[name="product[${rowIndex}][head_of_item_type_code]"]`).empty();

                $(`[name="product[${rowIndex}][head_of_item]"]`).empty();
                $(`[name="product[${rowIndex}][head_of_item_type]"]`).empty();


                if (filtered_item_code) {
                    $(`[name="product[${rowIndex}][assign_company]"]`).val(filtered_item_code.assign_company);
                    $(`[name="product[${rowIndex}][head_of_item_code]"]`).val(filtered_item_code.head_of_item_code);
                    $(`[name="product[${rowIndex}][head_of_item_type_code]"]`).val(filtered_item_code
                        .head_of_item_type_code);

                    $(`[name="product[${rowIndex}][head_of_item]"]`).val(filtered_item_code.head_of_item);
                    $(`[name="product[${rowIndex}][head_of_item_type]"]`).val(filtered_item_code.head_of_item_type);

                } else {
                    $(`[name="product[${rowIndex}][assign_company]"]`).val('');
                    $(`[name="product[${rowIndex}][head_of_item_code]"]`).val('');
                    $(`[name="product[${rowIndex}][head_of_item_type_code]"]`).val('');

                    $(`[name="product[${rowIndex}][head_of_item]"]`).val('');
                    $(`[name="product[${rowIndex}][head_of_item_type]"]`).val('');
                }
            } else {
                $(`[name="product[${rowIndex}][assign_company]"]`).val('');
                $(`[name="product[${rowIndex}][head_of_item_code]"]`).val('');
                $(`[name="product[${rowIndex}][head_of_item_type_code]"]`).val('');

                $(`[name="product[${rowIndex}][head_of_item]"]`).val('');
                $(`[name="product[${rowIndex}][head_of_item_type]"]`).val('');
            }
        }







        function updateSelectOptions(selector, options, valueKey, textKey) {
            var selectElement = $(selector);
            selectElement.empty().append(`<option value="">-- Select --</option>`);
            $.each(options, function(index, option) {
                selectElement.append(
                    `<option value="${option[valueKey]}">${option[valueKey]}-(${option[textKey]})</option>`
                );
            });
            selectElement.select2();
        }

        function disableSelectOptions(selector) {
            var selectElement = $(selector);
            selectElement.empty().append(`<option value="" disabled selected>No data found</option>`);
            selectElement.select2();
        }


        $(document).ready(function() {


            $('.select2').select2();
            $('#example23 thead tr').clone(true).appendTo('#example23 thead');

            $('#example23 thead tr:eq(1) th').each(function(i) {
                if (i !== 14) {
                    var title = $(this).text();
                    $(this).html('<input type="text" placeholder="Search ' + title +
                        '" style="width:100%;" />');
                    $('input', this).on('keyup change', function() {
                        if ($('#example23').DataTable().column(i).search() !== this.value) {
                            $('#example23').DataTable()
                                .column(i)
                                .search(this.value)
                                .draw();
                        }
                    });
                } else {
                    $(this).html('');
                }
            });

            var table = $('#example23').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                orderCellsTop: true,
                fixedHeader: true
            });
        });
    </script>

@endsection
