@extends('layout.finance_main')
@section('title', 'ITEM REQUISITION')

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
    </style>

    <div class="card">

        <div class="card-body">

            <div class="form-head mb-2 text-center">
                <div class="white-box p-1">
                    <h4>Finance Management System</h4>
                    <h4>Hamdard University</h4>
                    <h4>All Requests to Create Items Listing</h4>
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
                                    <th>Select Company</th>
                                    <th>Select Sub Gl Account</th>
                                    <th>Select Group Of Item</th>
                                    <th>Head Of Item</th>
                                    <th>Head Of Item Type</th>
                                    <th>Item Code</th>
                                    <th>Item Name</th>
                                    <th>Description</th>
                                    <th>UOM</th>
                                    <th>Pack Size</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                    <th>Requested At</th>
                                    <th>Requested By</th>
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
                                            <td>
                                                @if (isset($item->status) && $item->status == 'Pending')
                                                    <select name="product[{{ $key }}][assign_company]"
                                                        class="form-control submitted-{{ $item->id }} select2" required
                                                        onchange="appendOptions(this)">
                                                        <option value="">Select</option>
                                                        @foreach ($company_list as $val)
                                                            <option value="{{ $val->company_code }}"
                                                                {{ $val->company_code == 'HU' ? 'selected' : '' }}>
                                                                {{ $val->company_code . ' (' . $val->company_name . ')' }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                @endif
                                            </td>
                                            <td class="hideselectcls">
                                                @if (isset($item->status) && $item->status == 'Pending')
                                                    <select name="product[{{ $key }}][sub_gl_acc_code]"
                                                        class="form-control submitted-{{ $item->id }} select2"
                                                        required>
                                                        <option value="">Select</option>
                                                    </select>
                                                @endif
                                            </td>
                                            <td>
                                                @if (isset($item->status) && $item->status == 'Pending')
                                                    <select name="product[{{ $key }}][group_of_item_code]"
                                                        class="form-control submitted-{{ $item->id }} select2" required
                                                        onchange="autoSelectedValue(this)">
                                                        <option value="">Select</option>
                                                        @foreach ($group_of_item as $val)
                                                            <option value="{{ $val->group_of_item_code }}"
                                                                @if ($val->group_of_item_code === $item->group_of_item_code) selected @endif>
                                                                {{ $val->group_of_item_code . ' (' . $val->group_of_item . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="d-none">
                                                        <input type="text" name="requestToCreateItem" value="1">
                                                    </div>
                                                @endif
                                            </td>
                                            @php
                                                $headOfItemsMap = $head_of_item
                                                    ->pluck('head_of_item', 'head_of_item_code')
                                                    ->toArray();
                                                $headOfItemTypesMap = $head_of_item_type
                                                    ->pluck('head_of_item_type', 'head_of_item_type_code')
                                                    ->toArray();
                                            @endphp
                                            <td>
                                                <input type="text" class="form-control submitted-{{ $item->id }}"
                                                    value="{{ $headOfItemsMap[$item->head_of_item_code] ?? 'N/A' }}"
                                                    name="product[{{ $key }}][head_of_item]" readonly
                                                    style="min-width: 200px">
                                                <div class="d-none">
                                                    <input type="text" value="{{ $item->head_of_item_code }}"
                                                        name="product[{{ $key }}][head_of_item_code]">
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control submitted-{{ $item->id }}"
                                                    value="{{ $headOfItemTypesMap[$item->head_of_item_type_code] ?? 'N/A' }}"
                                                    name="product[{{ $key }}][head_of_item_type]" readonly
                                                    style="min-width: 200px">
                                                <div class="d-none">
                                                    <input type="text" value="{{ $item->head_of_item_type_code }}"
                                                        name="product[{{ $key }}][head_of_item_type_code]">
                                                </div>
                                            </td>
                                            <td>
                                                @if (isset($item->status) && $item->status == 'Pending')
                                                    <input type="text"
                                                        class="form-control submitted-{{ $item->id }}"
                                                        name="product[{{ $key }}][item_code]" required
                                                        style="min-width: 120px;opacity: inherit;" readonly
                                                        value="{{ $max_item_code }}">
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->status == 'Pending')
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
                                                @if (isset($item->status) && $item->status == 'Pending')
                                                    <input type="text" class="form-control"
                                                        style="min-width: 140px;opacity: inherit;" readonly
                                                        value="{{ $item->description }}">
                                                @else
                                                    {{ $item->description }}
                                                @endif
                                            </td>
                                            <td>
                                                @if (isset($item->status) && $item->status == 'Pending')
                                                    <select name="product[{{ $key }}][measurement_of_unit_code]"
                                                        class="form-control submitted-{{ $item->id }} select2"
                                                        style="width: 150px !important;">
                                                        <option value="">Select</option>
                                                        @foreach ($mou as $val)
                                                            <option value="{{ $val->measurement_of_unit_code }}"
                                                                @if ($val->measurement_of_unit_code === $item->measurement_of_unit_code) selected @endif>
                                                                {{ $val->measurement_of_unit_code . ' (' . $val->measurement_of_unit . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </td>
                                            <td>
                                                @if (isset($item->status) && $item->status == 'Pending')
                                                    <select name="product[{{ $key }}][pack_size]"
                                                        class="form-control submitted-{{ $item->id }} select2"
                                                        style="width: 80px !important;">
                                                        <option value="">Select</option>
                                                        @foreach ($ps as $val)
                                                            <option value="{{ $val->pack_size }}"
                                                                @if ($val->pack_size === $item->pack_size) selected @endif>
                                                                {{ $val->pack_size }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </td>
                                            {{-- <td>
                                                @if (isset($item->status) && $item->status == 'Rejected')
                                                    <span class="badge bg-danger"
                                                        style="font-size: 11.5px; color:#fff; background-color: #edf1f5;">{{ $item->status }}</span>
                                                @elseif(isset($item->status) && $item->status == 'Created')
                                                    <span class="badge bg-success"
                                                        style="font-size: 11.5px; color:#fff; background-color: #edf1f5;">{{ $item->status }}</span>
                                                @else
                                                    <span
                                                        class="badge bg-primary status-{{ $item->id }} {{ $item->status }}"
                                                        id="status-{{ $item->id }}"
                                                        style="font-size: 11.5px; color:#fff; background-color: #edf1f5;">{{ $item->status }}</span>
                                                @endif
                                            </td> --}}
                                            <td>
                                                <span class="badge status status-{{ $item->id }}"
                                                    style="font-size: 11.5px; color:#fff; background-color: {{ $item->status == 'Rejected' ? '#f44336' : ($item->status == 'Created' ? '#4caf50' : '#2196f3') }}">
                                                    {{ $item->status }}
                                                </span>
                                            </td>
                                            <td>
                                                @if (isset($item->status) && $item->status == 'Pending')
                                                    <button type="button" style="font-size: 10px; padding:5px;"
                                                        class="btn btn-primary add-item-button-{{ $item->id }}"
                                                        onclick="addItem({{ $item->id }})">Add Item</button>

                                                    <a style="font-size: 10px; padding:5px; color:#fff"
                                                        onclick="rejectItem({{ $item->id }})"
                                                        class="btn btn-dribbble reject-button reject-button-{{ $item->id }}">Reject</a>
                                                    {{-- <a style="font-size: 10px; padding:5px; color:#fff"
                                                        onclick="revertItem({{ $item->id }})"
                                                        class="btn btn-cyan revert-button revert-button-{{ $item->id }}">Revert</a> --}}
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
                                    @php $max_item_code++ @endphp
                                @endforeach
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>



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
    <script>
        let initialUpdateCount = null;

        function checkForUpdates() {
            $.ajax({
                url: "{{ route('check-for-updates') }}",
                type: 'GET',
                success: function(response) {
                    if (initialUpdateCount === null) {
                        initialUpdateCount = response.updatedCount;
                    } else if (response.updatedCount > initialUpdateCount) {
                        location.reload();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error checking for updates:', error);
                }
            });
        }

        setInterval(checkForUpdates, 30000);
    </script>
    <script>
        $(document).ready(function() {
            $(".js-select2").select2({
                closeOnSelect: false
            });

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

            var url = "{{ route('items-store') }}";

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
                        let data = response.item;

                        if (data) {

                            $(document).find(".submitted-" + id).prop('disabled', true);

                            // Change status to 'Created'
                            $('#requestToCreateItemform-' + id).closest('tr').find('.status-' + id)
                                .text('Created');
                            $('#requestToCreateItemform-' + id).closest('tr').find('.status-' + id)
                                .removeClass('bg-primary').addClass('bg-success');
                            // Hide buttons
                            $('.add-item-button-' + id).hide();
                            $('.reject-button-' + id).hide();
                            $('.revert-button-' + id).hide();

                        }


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
                                $(document).find(".revert-button-" + id).hide();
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

        function revertItem(rowTd) {
            let id = rowTd;

            Swal.fire({
                title: 'Are You Sure You Want to Revert This Item?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Enter Reason for Reverting',
                        input: 'text',
                        inputPlaceholder: 'Enter revert reason',
                        inputValidator: (value) => {
                            if (!value) {
                                return 'Reason is required!';
                            }
                        },
                        showCancelButton: true,
                        confirmButtonText: 'Submit',
                    }).then((reasonResult) => {
                        if (reasonResult.isConfirmed) {
                            $.ajax({
                                type: "POST",
                                url: "{{ route('item-revert') }}",
                                data: {
                                    rowTd: rowTd,
                                    reason: reasonResult.value,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    if (response.status) {
                                        // Update status to 'Reverted'
                                        $(document).find(".status-" + id)
                                            .removeClass("badge badge-light")
                                            .addClass("badge bg-warning")
                                            .removeClass("Approved")
                                            .addClass("Reverted")
                                            .text("Reverted");
                                        $(document).find(".add-item-button-" + id).hide();
                                        $(document).find(".reject-button-" + id).hide();
                                        $(document).find(".revert-button-" + id).hide();
                                        $(document).find(".submitted-" + id).prop('disabled',
                                            true);
                                        // Show revert details
                                        $(document).find(".revert-reason-" + id).text(response
                                            .data.revert_remarks);

                                        Swal.fire({
                                            title: 'Item Reverted Successfully!',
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
                                        text: 'An Error Occurred While Reverting Item!',
                                        icon: 'error'
                                    });
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Item Not Reverted!',
                        icon: 'info',
                        timer: 1400,
                        showConfirmButton: false
                    });
                }
            });
        }


        var company_list = @json($company_list);
        var sub_gl = @json($sub_gl);
        var head_of_item = @json($head_of_item);
        var head_of_item_type = @json($head_of_item_type);
        var group_of_item = @json($group_of_item);
        var mou = @json($mou);
        var ps = @json($ps);






        function autoSelectedValue(selected) {
            var selectedValue = selected.value;
            var rowIndex = selected.name.match(/\d+/)[0];
            console.log(rowIndex)

            selected_item = $(`[name="product[${rowIndex}][group_of_item_code]"]`).val()
            console.log(selected_item, "item")
            if (selected_item) {

                var filtered_item_code = group_of_item.find(function(item) {
                    return item.group_of_item_code === selected_item;
                });
                console.log(filtered_item_code)

                console.log(filtered_item_code.head_of_item_code)
                console.log(filtered_item_code.head_of_item_type_code)
                $(`[name="product[${rowIndex}][head_of_item_code]"]`).empty();
                $(`[name="product[${rowIndex}][head_of_item]"]`).empty();
                $(`[name="product[${rowIndex}][head_of_item_type_code]"]`).empty();
                $(`[name="product[${rowIndex}][head_of_item_type]"]`).empty();

                if (filtered_item_code) {
                    $(`[name="product[${rowIndex}][head_of_item_code]"]`).val(filtered_item_code.head_of_item_code);
                    $(`[name="product[${rowIndex}][head_of_item]"]`).val(filtered_item_code.head_of_item);
                    $(`[name="product[${rowIndex}][head_of_item_type_code]"]`).val(filtered_item_code
                        .head_of_item_type_code);
                    $(`[name="product[${rowIndex}][head_of_item_type]"]`).val(filtered_item_code.head_of_item_type);
                } else {
                    $(`[name="product[${rowIndex}][head_of_item]"]`).val('');
                    $(`[name="product[${rowIndex}][head_of_item_code]"]`).val('');
                    $(`[name="product[${rowIndex}][head_of_item_type_code]"]`).val('');
                    $(`[name="product[${rowIndex}][head_of_item_type]"]`).val('');
                }
            } else {
                $(`[name="product[${rowIndex}][head_of_item]"]`).val('');
                $(`[name="product[${rowIndex}][head_of_item_code]"]`).val('');
                $(`[name="product[${rowIndex}][head_of_item_type_code]"]`).val('');
                $(`[name="product[${rowIndex}][head_of_item_type]"]`).val('');
            }
        }

        function appendOptions(selected) {
            var selectedValue = selected.value;
            var rowIndex = selected.name.match(/\d+/)[0];
            console.log(rowIndex);

            if (selected.name.includes('assign_company')) {
                var selectedCompany = selectedValue;
                var company = company_list.find(function(item) {
                    return item.company_code === selectedCompany;
                });
                console.log(company);
                if (company) {
                    $(`[name="product[${rowIndex}][sub_gl_acc_code]"]`).prop('disabled', false);
                    // $(`[name="product[${rowIndex}][measurement_of_unit_code]"]`).prop('disabled', false);
                    // $(`[name="product[${rowIndex}][pack_size]"]`).prop('disabled', false);

                    updateOptions('sub_gl', selectedCompany, rowIndex);
                    // updateOptions('measurement_of_unit', selectedCompany, rowIndex);
                    // updateOptions('pack_size', selectedCompany, rowIndex);
                } else {
                    disableSelectOptions(`[name="product[${rowIndex}][sub_gl_acc_code]"]`);
                    // disableSelectOptions(`[name="product[${rowIndex}][measurement_of_unit_code]"]`);
                    // disableSelectOptions(`[name="product[${rowIndex}][pack_size]"]`);

                    $(`[name="product[${rowIndex}][sub_gl_acc_code]"]`).prop('disabled', true);
                    // $(`[name="product[${rowIndex}][measurement_of_unit_code]"]`).prop('disabled', true);
                    // $(`[name="product[${rowIndex}][pack_size]"]`).prop('disabled', true);
                }
            } else {
                disableSelectOptions(`[name="product[${rowIndex}][sub_gl_acc_code]"]`);
                // disableSelectOptions(`[name="product[${rowIndex}][measurement_of_unit_code]"]`);
                // disableSelectOptions(`[name="product[${rowIndex}][pack_size]"]`);

                $(`[name="product[${rowIndex}][sub_gl_acc_code]"]`).prop('disabled', true);
                // $(`[name="product[${rowIndex}][measurement_of_unit_code]"]`).prop('disabled', true);
                // $(`[name="product[${rowIndex}][pack_size]"]`).prop('disabled', true);

            }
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

                    // case 'measurement_of_unit':
                    //     filteredOptions = mou.filter(function(item) {
                    //         return item.assign_company === companyCode;
                    //     });
                    //     updateSelectOptions(`[name="product[${rowIndex}][measurement_of_unit_code]"]`, filteredOptions,
                    //         'measurement_of_unit_code', 'measurement_of_unit');
                    //     break;
                    // case 'pack_size':
                    //     filteredOptions = ps.filter(function(item) {
                    //         return item.assign_company === companyCode;
                    //     });
                    //     $(`[name="product[${rowIndex}][pack_size]"]`).empty();
                    //     $(`[name="product[${rowIndex}][pack_size]"]`).append('<option value="">Select</option>');
                    //     $.each(filteredOptions, function(index, item) {
                    //         $(`[name="product[${rowIndex}][pack_size]"]`).append('<option value="' + item.pack_size +
                    //             '">' + item.pack_size + '</option>');
                    //     });

                    //     break;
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

$('select[name^="product"][name$="[assign_company]"]').each(function () {
        appendOptions(this);
    });


            $('.select2').select2();
            $('#example23 thead tr').clone(true).appendTo('#example23 thead');

            $('#example23 thead tr:eq(1) th').each(function(i) {
                if (i !== 12) {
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
