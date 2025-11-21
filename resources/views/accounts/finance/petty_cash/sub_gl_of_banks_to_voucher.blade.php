@extends('layout.finance_main')
@section('title', 'PETTY CASH REIMBURSEMENT ADVICE')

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
    </style>





    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Accounting Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>Assign / Link SUB GL of Banks for Auto Selection & Payment<h4>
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
            <div class="">
                <form style=" border: 2px solid #333f4f; !important; border-radius:5px"  id="sub_gl_for_vpucher" action="{{ route('SubGlForVoucher-Update') }}" method="POST">
                    @csrf




                    <div id="fileModal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal()">&times;</span>
                            <div id="fileViewer">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <h6 class="mb-0 font-weight-bold" style="text-align: right;">Category</h6>
                                    </div>

                                    <div class="col-sm-6">
                                        <strong id="category"></strong>
                                    </div>
                                    <div class="col-sm-4">
                                        <h6 class="mb-0 font-weight-bold" style="text-align: right;">BanK Name:</h6>
                                    </div>

                                    <div class="col-sm-6">
                                        <strong id="bank_name"></strong>
                                    </div>
                                    <div class="col-sm-4">
                                        <h6 class="mb-0 font-weight-bold" style="text-align: right;">Sub GL Account</h6>
                                    </div>

                                    <div class="col-sm-6">
                                        <strong id="sub_gl_account"></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="container mb-3 justify-content-center brder pt-0 py-2 rounded row-with-shadow"
                        style="
                            /* border: 3px solid; */
                             } ">
                        <!-- Company Code Row -->
                        <div class="row mb-2 align-items-center  py-2 rounded row-with-shadow"
                            style="
                        /* border: 3px solid; */
                        ">


                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Minimum Range</h6>
                            </div>

                            <div class="col-sm-4">
                                <input type="number" style="text-align: left;" placeholder="Minimum Range"
                                    id="check_assign_min" class="form-control @error('assign_min') is-invalid @enderror"
                                    value="{{ old('assign_min') }}" name="assign_min" pattern="^[0-9]*$"
                                    title="Please enter only numbers">
                                @if (session()->has('errors') && session()->get('errors')->first('assign_min'))
                                    <p
                                        style="color: red;
                        position: absolute;
                        font-size: 11px;">
                                        {{ session()->get('errors')->first('assign_min') }}
                                    </p>
                                @endif

                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Maximum Range</h6>
                            </div>

                            <div class="col-sm-4">
                                <input type="number" style="text-align: left;" placeholder="Maximum Range"
                                    id="check_assign_max" class="form-control @error('assign_max') is-invalid @enderror"
                                    value="{{ old('assign_max') }}" name="assign_max" pattern="^[0-9]*$"
                                    title="Please enter only numbers">
                                @if (session()->has('errors') && session()->get('errors')->first('assign_max'))
                                    <p
                                        style="color: red;
                        position: absolute;
                        font-size: 11px;">
                                        {{ session()->get('errors')->first('assign_max') }}
                                    </p>
                                @endif

                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;" id='emp_label'>Sub GL List of
                                    Bank</h6>
                            </div>

                            <div id="assign_code" class="col-sm-4">
                                <select name="assign_bank" id="check_assign_bank" class="form-control form_wrapper select2"
                                    required>
                                    <option value="" selected>Select</option>
                                    @foreach ($sub_gl_acc as $item)
                                        <option value="{{ $item->sub_gl_acc_code }}" data-group-acc="{{ $item->group_acc }}"
                                            data-gl-acc="{{ $item->gl_acc }}" data-sub-gl ="{{ $item->sub_gl_acc }}"
                                            {{ old('assign_bank') == $item->sub_gl_acc_code ? 'selected' : '' }}>
                                            {{ $item->sub_gl_acc }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;" id='emp_label'>Status</h6>
                            </div>
                            <div class="col-sm-2" style="text-align:center;padding: 18px;">
                                <div class="checkbox-wrapper-10">
                                    <input class="tgl tgl-flip" id="cb5" type="checkbox" name="status" checked />
                                    <label class="tgl-btn" data-tg-off="Inactive" data-tg-on="Active"
                                        for="cb5"></label>
                                </div>


                            </div>
                            <div class="col-sm-10">

                            </div>
                            <div class="col-sm-2">
                                <button type="submit" class="button nav-link button">Assign</button>
                            </div>
                        </div>
                    </div>
                </form>

                        <table id="myDataTable"
                        class="appendrowtable display nowrap table table-hover  table-striped table-bordered"
                        style="width:100%">
                            <thead style="color: white; background: #16365c;">
                                <tr>
                                    <th align="center" style="width: 10%;    text-align: center">SNO.</th>
                                    <th align="center" style="width: 20%;    text-align: center">MIN Range</th>
                                    <th align="center" style="width: 27%;    text-align: center">Max Range</th>
                                    <th align="center" style="width: 20%;    text-align: center">Sub GL LIST of Banks</th>
                                    <th align="center" style="width: 20%;    text-align: center">Status</th>
                                    <th align="center" style="width: 20%;    text-align: center">Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $count = 1;
                                @endphp
                                @foreach ($data as $index => $item)
                                    <tr style="border-bottom: 1px;">
                                        @if ($item->sub_gl_acc_code)
                                            <td align="center">
                                                {{ $count }}
                                            </td>
                                            @php
                                                $count++;
                                            @endphp
                                            <td align="center">
                                                <p>{{ $item->min_range }}</p>
                                            </td>

                                            <td align="center">
                                                <p>{{ $item->max_range }}</p>
                                            </td>
                                            <td align="center">
                                                <select id="bank_{{ $index }}"
                                                    class="form-control form_wrapper select2"
                                                    name="subglacccode_{{ $index }}" required
                                                    onchange="captureUpdatedValues(this)">
                                                    @foreach ($sub_gl_acc as $data)
                                                        <option value="{{ $data->sub_gl_acc_code }}"
                                                            data-group-acc="{{ $data->group_acc }}"
                                                            data-gl-acc="{{ $data->gl_acc }}"
                                                            data-sub-gl="{{ $data->sub_gl_acc }}"
                                                            {{ $item->sub_gl_acc_code == $data->sub_gl_acc_code ? 'selected' : '' }}>
                                                            {{ $data->sub_gl_acc }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td align="center">
                                                <div class="col-sm-2" style="text-align:center; left: -16px">
                                                    <div class="checkbox-wrapper-10">

                                                        <input class="tgl tgl-flip" id="cb{{ $index }}"
                                                            type="checkbox" name="status_{{ $index }}"
                                                            {{ $item->status === 'Active' ? 'checked' : '' }}
                                                            onchange="captureUpdatedValues(this)" />
                                                        <label class="tgl-btn" data-tg-off="Inactive" data-tg-on="Active"
                                                            for="cb{{ $index }}"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-primary"
                                                    onclick="update_list({{ $item->id }},{{ $item->min_range }}, {{ $item->max_range }}, {{ $index }})">
                                                    Update
                                                </button>
                                            </td>
                                        @endif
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
        <script>
            
            var updatedValues = {};

            function closeModal() {
                const modal = document.getElementById('fileModal');
                modal.style.display = 'none';
            }

            function view() {
                const modal = document.getElementById('fileModal');
                const fileViewer = document.getElementById('fileViewer');
                modal.style.display = 'block';
            }

            function update(min, max, id, sub_gl, status) {
                $('#check_assign_min').val(min)
                $('#check_assign_max').val(max).trigger('change');
                $('#check_assign_bank').val(sub_gl).trigger('change');
                if (status == 'Active') {
                    $('#cb5').prop('checked', true);

                } else {
                    $('#cb5').prop('checked', false);

                }

            }

            function update_list(id, min, max, index) {
                // Retrieve the updated values from the object using the index
                var updatedValue = updatedValues[index];
                // console.log(updatedValue)
                // Perform the AJAX request with the updated values
                $.ajax({
                    type: 'POST',
                    url: '/acc/updatebank',
                    data: {
                        id: id,
                        sub_gl_acc_code: updatedValue.subGlAccCode,
                        status: updatedValue.status,
                        min: min,
                        max: max
                    },
                    success: function(data) {
                        if (data.status == false) {
                            var errorMessage = 'cannot active due to repeated range';
                            if (errorMessage) {
                                // Display the error message
                                alert('Error: ' + errorMessage);
                            }

                            // Optionally, redirect to the 'SubGlForVoucher' route
                            updatedValues = {}
                            window.location.href = '{{ route('SubGlForVoucher') }}';
                        } else {
                            updatedValues = {}
                            location.reload();
                        }
                        
                        
                    },
                    error: function(error) {
                        console.error('Error updating data:', error);
                    }
                });
            }

            function captureUpdatedValues(element) {
                var nameParts = element.name.split('_');
                var index = nameParts[1];
                var subGlAccCode = $('#bank_' + index).val();
                var status = $('#cb' + index).prop('checked') ? 'Active' : 'Inactive';
                // Store the updated values in the object
                updatedValues[index] = {
                    subGlAccCode: subGlAccCode,
                    status: status
                };
                console.log(status);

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

        <script>
            const voucher_type = @json($voucher_type);
            const voucher = @json($voucher);
            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var dataTable = $('#myDataTable').DataTable({

ordering: false, 
});
                $('#check_assign_bank').change(function(e) {

                    var selectedOption = $(this).find(':selected');

                    var group_acc = selectedOption.data('group-acc');
                    var acc = selectedOption.data('gl-acc');
                    var sub_gl = selectedOption.data('sub-gl');

                    // alert(group_acc);

                    $('#sub_gl_account').html(sub_gl);
                    $('#bank_name').html(acc);
                    $('#category').html(group_acc);
                    //    $('#fileModal').show()
                })
                $('#check_assign_voucher_type').change(function(e) {

                    var selected = $(this).val();

                    $.ajax({
                        type: 'POST',
                        url: '/acc/getvouchers',
                        data: {
                            code: selected
                        },
                        success: function(data) {
                            if (data.status) {
                                if (selected) {
                                    $('#check_assign_voucher').prop('disabled', false);

                                    $('#check_assign_voucher').empty();

                                    if (data.data.length > 0) {
                                        $('#check_assign_voucher').append(
                                            '<option value="" disabled selected>Select</option>'
                                        );
                                        $('#check_assign_voucher').append(
                                            '<option value=""   selected>Select</option>');
                                        var prefix = data.prefix
                                        $.each(data.data, function(index, filtered) {
                                            $('#check_assign_voucher').append(
                                                '<option value="' + filtered[prefix] +
                                                '">' +
                                                filtered[prefix] +
                                                '</option>');
                                        });


                                    } else {

                                        $('#check_assign_voucher').append(
                                            '<option value="" disabled selected>No data found</option>'
                                        );

                                    }
                                } else {

                                    $('#check_assign_voucher').prop('disabled', true);


                                }

                            }
                        }
                    })




                });
            })
        </script>
    @endsection
