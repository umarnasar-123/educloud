@extends('layout.finance_main')
@section('title', 'Products')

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
        }

        .col-sm-1 {
            padding-bottom: 6px;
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
            /* box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1); */
            row-gap: 15px;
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
            padding: 0.375rem 2.75rem;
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

        button:disabled,
        button[disabled] {
            background-color: #bfbebed0;
            border-color: #bfbebed0;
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
            margin-top: 10px;
            font-size: 10px;
        }

        tbody tr td {
            font-size: 14px;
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

        .checkbox-wrapper-10 .tgl {
            display: none;
        }

        .checkbox-wrapper-10 .tgl,
        .checkbox-wrapper-10 .tgl:after,
        .checkbox-wrapper-10 .tgl:before,
        .checkbox-wrapper-10 .tgl *,
        .checkbox-wrapper-10 .tgl *:after,
        .checkbox-wrapper-10 .tgl *:before,
        .checkbox-wrapper-10 .tgl+.tgl-btn {
            box-sizing: border-box;
        }

        .checkbox-wrapper-10 .tgl::-moz-selection,
        .checkbox-wrapper-10 .tgl:after::-moz-selection,
        .checkbox-wrapper-10 .tgl:before::-moz-selection,
        .checkbox-wrapper-10 .tgl *::-moz-selection,
        .checkbox-wrapper-10 .tgl *:after::-moz-selection,
        .checkbox-wrapper-10 .tgl *:before::-moz-selection,
        .checkbox-wrapper-10 .tgl+.tgl-btn::-moz-selection,
        .checkbox-wrapper-10 .tgl::selection,
        .checkbox-wrapper-10 .tgl:after::selection,
        .checkbox-wrapper-10 .tgl:before::selection,
        .checkbox-wrapper-10 .tgl *::selection,
        .checkbox-wrapper-10 .tgl *:after::selection,
        .checkbox-wrapper-10 .tgl *:before::selection,
        .checkbox-wrapper-10 .tgl+.tgl-btn::selection {
            background: none;
        }

        .checkbox-wrapper-10 .tgl+.tgl-btn {
            outline: 0;
            display: block;
            width: 4em;
            height: 2em;
            position: relative;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        .checkbox-wrapper-10 .tgl+.tgl-btn:after,
        .checkbox-wrapper-10 .tgl+.tgl-btn:before {
            position: relative;
            display: block;
            content: "";
            width: 50%;
            height: 100%;
        }

        .checkbox-wrapper-10 .tgl+.tgl-btn:after {
            left: 0;
        }

        .checkbox-wrapper-10 .tgl+.tgl-btn:before {
            display: none;
        }

        .checkbox-wrapper-10 .tgl:checked+.tgl-btn:after {
            left: 50%;
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn {
            padding: 2px;
            transition: all 0.2s ease;
            font-family: sans-serif;
            perspective: 100px;
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:after,
        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:before {
            display: inline-block;
            transition: all 0.4s ease;
            width: 100%;
            text-align: center;
            position: absolute;
            line-height: 2em;
            font-weight: bold;
            color: #fff;
            position: absolute;
            top: 0;
            left: 0;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 4px;
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:after {
            content: attr(data-tg-on);
            background: #02C66F;
            transform: rotateY(-180deg);
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:before {
            background: #FF3A19;
            content: attr(data-tg-off);
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:active:before {
            transform: rotateY(-20deg);
        }

        .checkbox-wrapper-10 .tgl-flip:checked+.tgl-btn:before {
            transform: rotateY(180deg);
        }

        .checkbox-wrapper-10 .tgl-flip:checked+.tgl-btn:after {
            transform: rotateY(0);
            left: 0;
            background: #7FC6A6;
        }

        .checkbox-wrapper-10 .tgl-flip:checked+.tgl-btn:active:after {
            transform: rotateY(20deg);
        }

        .btn-success {
            background-color: #7FC6A6 !important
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

span.select2.select2-container {
    width: 293px !important;
}

span.select2.select2-container.select2-container--focus {
    width: 342px !important;
}

span.select2.select2-container.select2-container--open {
    width: 342px !important;
}

    </style>


    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>INVENTORY MANAGEMENT SYSTEM</h4>

                        <h4 id="company_name">HAMDARD UNIVERSITY</h4>
                        <h4>PRODUCTS<h4>
                    </div>
                </div>
            </div>

            {{-- container --}}
            <div class="row">
                <div class="col-md-12">
                    @if (session()->has('status'))
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    @endif

                    {{-- @if (session()->has('errors'))
                        <div class="alert alert-danger">
                            {{ session()->get('errors')->first('assign_max') }}
                        </div>
                    @endif --}}
                </div>
            </div>
            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                <a href="{{ route('warehouse-create') }}" class="btn btn-primary">Create New</a>

                <button id="save" class="btn btn-primary">Save</button>

                <button id="view" class="btn btn-primary">Listing</button>

            </div>
            <div>
                <form id="products_form" style=" border: 2px solid #333f4f52; !important; border-radius:5px" action=""
                    method="POST">
                    @csrf
                    <div class="loader"></div>

                    <div class="row mb-2 align-items-center  py-2 rounded row-with-shadow form"
                        style="padding-bottom: 2.5rem !important;padding-top: 2.5rem !important;">

                        <div class="col-sm-2" style="text-align: right;">
                            <h6 class="mb-0 font-weight-bold">Category</h6>
                        </div>

                        <div class="col-md-2">

                            <select name="product_category_id" id="product_category"
                                class="form-control form_wrapper select2 submitted">
                                <option value="" selected>Select</option>
                                @foreach ($cat_list as $item)
                                    <option value="{{ $item->product_category_id }}">
                                        {{ $item->product_category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-7">
                            <input type="text" style="text-align: left;" placeholder="Category Title" id="category_title"
                                class="form-control" disabled>
                        </div>

                        <div class="col-sm-2" style="text-align: right;">
                            <h6 class="mb-0 font-weight-bold">Sub Category</h6>
                        </div>

                        <div class="col-md-2">

                            <select name="product_sub_category_id" id="sub_product_category"
                                class="form-control form_wrapper select2 submitted">
                                <option value="" selected>Select</option>

                            </select>
                        </div>

                        <div class="col-sm-7">
                            <input type="text" style="text-align: left;" placeholder="Sub Category Title"
                                id="sub_category_title" class="form-control" disabled>
                        </div>

                        <div class="col-sm-2" style="text-align: right;">
                            <h6 class="mb-0 font-weight-bold">Product Title</h6>
                        </div>

                        <div class="col-md-2">
                            <input type="text" style="text-align: left;" placeholder="Product Title" id="productName"
                                name="product_name" class="form-control" required>
                        </div>

                </form>

            </div>

         

            <div class="show_table" style="display: none">
                <div class="modal fade" id="editWarehouseModal" tabindex="-1" role="dialog"
                aria-labelledby="editWarehouseModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document"> <!-- Enlarged modal -->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editWarehouseModalLabel">Edit Warehouse</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="editProductForm">
                                <input type="hidden" id="edit_warehouse_id" name="product_id">
            
                                <div class="form-group row">
                                    <label for="edit_product_category_id" class="col-12">Category</label>
                                    <div class="col-12">
                                        <select name="product_category_id" id="edit_product_category_id"
                                            class="form-control select2">
                                            <option value="" selected>Select</option>
                                            @foreach ($cat_list as $item)
                                                <option value="{{ $item->product_category_id }}">
                                                    {{ $item->product_category }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
            
                                <div class="form-group row">
                                    <label for="edit_product_sub_category_id" class="col-12">Sub Category</label>
                                    <div class="col-12">
                                        <select name="product_sub_category_id" id="edit_product_sub_category_id"
                                            class="form-control select2">
                                            <option value="" selected>Select</option>
                                        </select>
                                    </div>
                                </div>
            
                                <div class="form-group row">
                                    <label for="edit_warehouse_name" class="col-12">Product Name</label>
                                    <div class="col-12">
                                        <input type="text" class="form-control" id="edit_warehouse_name"
                                            name="product_name" required>
                                    </div>
                                </div>
            
                                <button type="button" class="btn btn-primary" id="UpdateProductBtn">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
                <table id="myDataTable"
                    class="appendrowtable display nowrap table table-hover  table-striped table-bordered"
                    style="width:100%;">
                    <thead style="color: white; background: #16365c; ">
                        <tr>
                            <th align="center" style="width: 10%;    text-align: center;font-size: 15px;">SNO.</th>
                            <th align="center" style="width: 10%;    text-align: center;font-size: 15px;">Product Id</th>
                            <th align="center" style="width: 10%;    text-align: center;font-size: 15px;">Product Name
                            </th>
                            <th align="center" style="width: 10%;    text-align: center;font-size: 15px;">Category</th>
                            <th align="center" style="width: 10%;    text-align: center;font-size: 15px;">Sub Category</th>
                            <th align="center" style="width: 10%;    text-align: center;font-size: 15px;">Action</th>

                        </tr>
                    </thead>

                    <tbody id="product_table">
                        @php
                            $count = 1;
                        @endphp
                        @foreach ($products as $item)
                            <tr data-id="{{ $item->product_id }}">
                                <td>{{ $count }}</td>
                                <td>{{ $item->product_id }}</td>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->product_category }}</td>
                                <td>{{ $item->product_sub_category }}</td>
                                <td>
                                    <button class="editWarehouseBtn btn btn-warning"
                                        data-id="{{ $item->product_id }}">Edit</button>

                                </td>
                            </tr>
                            @php
                                $count++;
                            @endphp
                        @endforeach
                    </tbody>


                    <tfoot style=" color: white; background: #16365c;">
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

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const cat_list = @json($cat_list);
        const sub_cat_list = @json($sub_cat_list);

        $('#product_category').change(function() {
            let selectedCategoryId = $(this).val();

            const foundCat = cat_list.find(item => item.product_category_id == selectedCategoryId);
            const compname = foundCat ? foundCat.product_category : '';

            $('#category_title').val(compname);

            let filteredSubCategories = sub_cat_list.filter(item => item.product_category_id == selectedCategoryId);

            $('#sub_product_category').html('<option value="" selected>Select Sub Category</option>');

            filteredSubCategories.forEach(subCategory => {
                $('#sub_product_category').append(
                    `<option value="${subCategory.product_sub_category_id}">${subCategory.product_sub_category}</option>`
                );
            });
        });

        $('#edit_product_category_id').change(function() {
            let selectedCategoryId = $(this).val();

            let filteredSubCategories = sub_cat_list.filter(item => item.product_category_id == selectedCategoryId);

            $('#edit_product_sub_category_id').empty().html('<option value="" selected>Select Sub Category</option>');

            filteredSubCategories.forEach(subCategory => {
                $('#edit_product_sub_category_id').append(
                    `<option value="${subCategory.product_sub_category_id}">${subCategory.product_sub_category}</option>`
                );
            });
        });

        $('#sub_product_category').change(function() {
            let selectedSubCategoryId = $(this).val();

            const foundSubCat = sub_cat_list.find(item => item.product_sub_category_id == selectedSubCategoryId);
            const subCompname = foundSubCat ? foundSubCat.product_sub_category : '';

            $('#sub_category_title').val(subCompname);
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let dataTable = $('#myDataTable').DataTable({
            ordering: false
        });

        $("#view").click(function() {
            let isFormView = $('#view').text() === 'Form';
            $('.show_table').toggle(!isFormView);
            $('.form').toggle(isFormView);
            $('#save').toggle(isFormView);
            $('#view').text(isFormView ? 'Listing' : 'Form');
        });

        $(document).on('click', '.editWarehouseBtn', function() {
            let product_id = $(this).data('id');

            $.ajax({
                type: 'GET',
                url: `/acc/products/edit/${product_id}`,
                success: function(response) {
                    if (response.status) {
                        $('#edit_warehouse_id').val(response.product.product_id);
                        $('#edit_product_category_id').val(response.product.product_category_id)
                            .trigger('change');
                        $('#edit_warehouse_name').val(response.product.product_name);
                        $('#edit_product_sub_category_id').html(response.subCatDropdown);
                        $('#editWarehouseModal').modal('show');
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to fetch product details.', 'error');
                }
            });
        });

        $('#UpdateProductBtn').click(function() {
            let formData = $('#editProductForm').serialize();

            $.ajax({
                type: 'POST',
                url: '/acc/products/update',
                data: formData,
                success: function(data) {
                    if (data.status) {
                        Swal.fire('Success', data.message, 'success');
                        $('#editWarehouseModal').modal('hide');
                        reloadWarehouseTable();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                }
            });
        });

        function reloadWarehouseTable() {
            $.ajax({
                type: 'GET',
                url: '/acc/products/ajax',
                success: function(data) {
                    let tableHtml = '';
                    data.products.forEach((product, index) => {
                        tableHtml += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${product.product_id}</td>
                                <td>${product.product_name}</td>
                                <td>${product.product_category}</td>
                                <td>${product.product_sub_category}</td>
                                <td><button class="editWarehouseBtn btn btn-warning" data-id="${product.product_id}">Edit</button></td>
                            </tr>`;
                    });
                    $('#product_table').html(tableHtml);
                },
                error: function(xhr, status, error) {
                    console.error("Error loading warehouse data:", error);
                }
            });
        }

        $('.close').click(function() {
            $('#myModal').modal('hide');
        });

        $("#save").click(function() {
            if ($('#product_category').val() && $('#sub_product_category').val() && $('#productName').val()) {
                let formData = new FormData($("#products_form")[0]);
                let url = "{{ route('products-store') }}";

                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('.loader').show();
                        $('#save').prop('disabled', true);
                    },
                    complete: function() {
                        $('.loader').hide();
                    },
                    success: function(data) {
                        if (!data.status) {
                            let message = Array.isArray(data.message) ? data.message.join('\n') : data
                                .message;
                            Swal.fire('Error', message, 'error');
                            $('#save').prop('disabled', false);
                            
                        } else {
                            Swal.fire('Success', data.message, 'success');
                            $('#save').prop('disabled', true);
                            reloadWarehouseTable();
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Failed to save data.', 'error');
                    }
                });

            } else {
                Swal.fire('Error', 'Fill all the fields', 'error');
            }
        });
    </script>

@endsection
