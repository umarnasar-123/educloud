@extends('layout.finance_main')
@section('title', 'Inventory Type')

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

        button.btn.btn-info {

            /* padding-left: 9.2px;
                                                                                                                                                                                                                                                                                                                                                                            padding-right: 9px; */
        }

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            /* border-bottom: 1px solid #edf1f5; */
            /* max-width: 8.5%; */
        }

        .col-sm-1 {
            padding-bottom: 6px;
            /* border-bottom: 1px solid #edf1f5; */
            /* max-width: 8%; */
        }

        .col-sm-2 {
            /* padding-bottom: 6px;
                                                border-bottom: 1px solid #edf1f5; */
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
    </style>





    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>INVENTORY MANAGEMENT SYSTEM</h4>
                        <h4 id="company_name">--------</h4>
                        <h4>INVENTORY TYPE<h4>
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
                <a href="{{ route('inventory-type-form') }}" class="btn btn-primary">Create New</a>

                <button id="save" class="btn btn-primary">Save</button>


            </div>
            <div class="">
                        
                        <form style=" border: 2px solid #333f4f52; !important; border-radius:5px" id="type_of_inventory" action="" method="POST">
                    @csrf
                    <div class="loader"></div>

                    <div class="row mb-2 align-items-center  py-2 rounded row-with-shadow"
                        style="
                        padding-bottom: 2.5rem !important;
                        padding-top: 2.5rem !important;
                        
                  ">

                        <div class="col-sm-2" style="text-align: right;">
                            <h6 class="mb-0 font-weight-bold">Company</h6>
                        </div>

                        <div class="col-md-2">
                            @php
                                $company_list = DB::select('select * from acc_companies');
                            @endphp
                            <select name="assign_company" id="check_assign_company"
                                class="form-control form_wrapper select2 submitted">
                                <option value="" selected>Select</option>
                                @foreach ($companies as $item)
                                    <option value="{{ $item->company_code }}">
                                        {{ $item->company_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-7">
                            <input type="text" style="text-align: left;" placeholder="Company Title" id="company_title"
                                class="form-control" disabled>
                        </div>

                        <div class="col-sm-2" style="text-align: right;">
                            <h6 class="mb-0 font-weight-bold">Head of Inventory</h6>
                        </div>

                        <div class="col-md-2">
                            @php
                                $list = DB::select('select * from acc_head_of_inventory');
                            @endphp
                            <select name="assign_head" id="check_assign_head"
                                class="form-control form_wrapper select2 submitted">
                                <option value="" selected>Select</option>
                                @foreach ( $list  as $item)
                                    <option value="{{ $item->head_code }}">
                                        {{ $item->head_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-7">
                            <input type="text" style="text-align: left;" placeholder="Head of Inventory Title" id="head_title"
                                class="form-control" disabled>
                        </div>

                        <div class="col-sm-2" style="text-align: right;">
                            <h6 class="mb-0 font-weight-bold">Group of Inventory</h6>
                        </div>

                        <div class="col-md-2">
                            @php
                                $list2 = DB::select('select * from acc_group_of_inventory');
                            @endphp
                            <select name="assign_group" id="check_assign_group"
                                class="form-control form_wrapper select2 submitted">
                                <option value="" selected>Select</option>
                                @foreach ( $list2  as $item)
                                    <option value="{{ $item->group_code }}">
                                        {{ $item->group_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-7">
                            <input type="text" style="text-align: left;" placeholder="Group of Inventory Title" id="group_title"
                                class="form-control" disabled>
                        </div>

                        <div class="col-sm-2" style="text-align: right;">
                            <h6 class="mb-0 font-weight-bold">Inventory Type</h6>
                        </div>

                        <div class="col-md-2">
                            <input type="text" style="text-align: left;" placeholder="type Code" id="type_code"
                                name="type_code" class="form-control" required>
                        </div>

                        <div class="col-sm-7">
                            <input type="text" style="text-align: left;" placeholder="type Title" id="type_title"
                                name="type_title" class="form-control" required>
                        </div>
                </form>

            </div>

            <table id="myDataTable"
            class="appendrowtable display nowrap table table-hover  table-striped table-bordered"
            style="width:100%">
                <thead style="color: white; background: #16365c; ">
                    <tr>
                        <th align="center" style="width: 10%;    text-align: center;font-size: 15px;">SNO.</th>
                        <th align="center" style="width: 20%;    text-align: center;font-size: 15px;">Company</th>
                        <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Type code</th>
                        <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Type Name</th>
                        <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Head code</th>
                        <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Group code</th>
                     

                    </tr>
                </thead>
                <tbody id="head_table">
                    @php
                        $count = 1;
                    @endphp
                 @foreach ($inventory as $item )
                 <tr>
                    <td>{{$count}}</td>
                    <td>{{$item->company_code}}</td>
                    <td>{{$item->type_code}}</td>
                    <td>{{$item->type_name}}</td>
                    <td>{{$item->head_code}}</td>
                    <td>{{$item->group_code}}</td>
            
                    @php
                        $count++;
                    @endphp
                 </tr>
                     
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
        var companies = @json($companies);
        var inventory = @json($list);
        var inventory_group = @json($list2);

       

        $('#check_assign_company').change(function() {
            var selectedCompanyCode = $(this).val();

            const foundCompany = companies.find(item => item.company_code === selectedCompanyCode)
            const compname = foundCompany ? foundCompany.company_name : null;
            $('#company_title').val(compname)
            $('#company_name').html(compname)

        })
        $('#check_assign_head').change(function() {
            var selectedCompanyCode = $(this).val();
                    // alert(selectedCompanyCode)
            const foundCompany = inventory.find(item => item.head_code === selectedCompanyCode)
            const compname = foundCompany ? foundCompany.head_name : null;
            console.log(compname)
            $('#head_title').val(compname)

        })
        $('#check_assign_group').change(function() {
            var selectedCompanyCode = $(this).val();
                    // alert(selectedCompanyCode)
            const foundCompany = inventory_group.find(item => item.group_code === selectedCompanyCode)
            const compname = foundCompany ? foundCompany.group_name : null;
            console.log(compname)
            $('#group_title').val(compname)

        })
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var dataTable = $('#myDataTable').DataTable({

            ordering: false, 
        });
        $("#save").click(function() {
            // $('#saved_as').val('active');
            if ($('#type_code').val() != null && $('#type_title').val() != '' && $('#assign_company').val() != '' && $('#assign_group').val() != '' && $('#assign_head').val() != '') {
                var formData = new FormData($("#type_of_inventory")[0]);
                var url =
                    "{{ route('inventory-type-store') }}"; // the script where you handle the form input.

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
                            if (Array.isArray(data.message)) {
                                var string = data.message.join('\n');

                            } else {
                                var string = data.message
                            }
                            swal.fire('error',
                                string, "error");
                        }
                        if (data.status) {
                           var count = 1;
                            swal.fire('Operation Successful',
                                data.message, "success");
                            $('#save').prop('disabled', true);
                            var html = ''
                           var loop = $.each(data.inventory, function(index, inv) {
                                html += '<tr>';
                                    html += `<td>${count}</td>`
                                    html += `<td>${inv.company_code}</td>`
                                    html += `<td>${inv.type_code}</td>`
                                    html += `<td>${inv.type_name}</td>`
                                    html += `<td>${inv.head_code}</td>`
                                    html += `<td>${inv.group_code}</td>`
                              
                                html += '</tr>';
                              count++
                            });
                            console.log(html)
                            $('#head_table').html(html)
                            // $('#head_table').append(loop)

                        }
                    }
                });

                return false;
            } else {
                swal.fire('error',
                    'fill all the field ', "error");
            }
        });
    </script>
@endsection
