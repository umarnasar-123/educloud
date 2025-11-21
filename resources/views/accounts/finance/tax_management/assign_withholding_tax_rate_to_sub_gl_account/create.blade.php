@extends('layout.finance_main')
@section('title', 'ASSIGN WITHHOLDING TAX RATE TO SUB GL ACCOUNT')

@section('main')

    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet"> --}}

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

        tr td:nth-child(4) {
            text-align: left;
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

        select.form-select.custom-select.submitted {
            border: 2px solid #333F4F;
            border-radius: 5px;
        }

        select.form-select.custom-select.submitted:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            border-radius: 5px;
            color: #333F4F;
        }

        .submitBtn {
            background: #333F4F;
        }

        .submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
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
            /* max-width: 8.5%; */
        }

        .col-sm-1 {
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
    </style>

    <div class="card">
        <div class="card-body">
            <div class="form-head mb-2 text-center">
                <div class="white-box p-1">
                    <h4>Tax Management System</h4>
                    <h4 id="comp_title"></h4>
                    <h4>Assign Withholding Tax Rate To Sub GL Accounts</h4>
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
            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                style="gap: 3px; display: grid !important;
                        grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;
                        border-block-start: 2px solid #343a40;
                        padding-top: 10px;
                        padding-bottom: 2%;">
                {{-- <button class="btn btn-dropbox" type="button">View</button>
                    <button class="btn btn-dropbox" type="button">Edit</button> --}}
                <button class="btn btn-dropbox Btn" id="create_form" type="button">Create New</button>
                <button class="btn btn-dropbox submitBtn" type="submit" id="save" name="submit_type"
                    value="save">Save</button>
                {{-- <button type="submit" class="btn btn-dropbox Btn" name="submit_type" value="save_as_draft">Save as Draft</button> --}}
                <button type="button" id="print" onclick="print_pdf()"
                class="btn btn-dropbox Btn nav-link button" disabled>Print</button>
                <button id="view" type="button" class="btn btn-dropbox Btn ">Listing</button>
                {{-- <button class="btn btn-dropbox" type="button">Approved By HOD</button> --}}
                {{-- <button class="btn btn-dropbox" type="button">Submit</button>
                    <button class="btn btn-dropbox" type="button">Verified by Store</button>
                    <button class="btn btn-dropbox" type="button">Submit for inspection</button>
                    <button class="btn btn-dropbox" type="button">Verified by Tech.Dept</button>
                    <button class="btn btn-dropbox" type="button">Approved by Admin</button> --}}

            </div>
            {{-- <form method="POST" id="myForm" enctype="multipart/form-data"
                action="{{ route('submit-assign_wtr_to_subglacc') }}"> --}}
            <form id="assign_wtr_to_sub_gl_acc" class="form">
                @csrf
                <div class="">
                    <!-- Company Code Row -->
                    <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow submitted"
                        style="/* border: 3px solid; */border-block: 9px solid #16365c !important;">
                        <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                            <h6 class="mb-0 font-weight-bold">Company</h6>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select custom-select select2 form-select2 submitted" id="comp_code"
                                name="company_code">
                                <option value="">------- Select -------</option>
                                @foreach ($companyList as $company)
                                    <option value="{{ $company->company_code }}"
                                        data-company-name="{{ $company->company_name }}"
                                        {{ $r_comp_code == $company->company_code ? 'selected' : '' }}>
                                        {{ $company->company_code }} -({{ $company->company_name }})
                                    </option>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-md-5">
                            <input type="text" placeholder="Company Title" id="company_title" class="form-control"
                                disabled>
                        </div>

                        <div class="col-sm-1">
                            <h6 class="mb-0 font-weight-bold">Tax ID :</h6>
                        </div>
                        <div class="col-md-2" style="padding: 1px;" id="" style="">

                            <div class="input-group mb-0 form-input"
                                style="width: 96.7%;margin-top: -4px;margin-left: -8px;">
                                <input readonly type="number" placeholder="Tax ID" oninput="this.blur()" class="expened-text" id="exp_id" value="{{ $exp_id }}">
                            </div>
                        </div>

                        <div class="col-sm-1" id="">
                            <h6 class="mb-0 font-weight-bold">Head Of Taxation</h6>
                        </div>

                        <div class="col-sm-3" id="">

                            <select class="form-select custom-select select2 form-select2 submitted" id="headOfTaxation"
                                name="head_of_taxation_code">
                                <option value="">------- Select -------</option>
                                <!-- Head of taxation options will be populated dynamically using JavaScript -->
                            </select>

                        </div>

                        <div class="col-md-5" id="">

                            <input type="text" placeholder="Head Of Taxation Title" id="head_of_taxation_title"
                                class="form-control" disabled>

                        </div>

                        <div class="col-sm-1">
                            <h6 class="mb-0 font-weight-bold">Tax Year </h6>
                        </div>
                        <div class="col-md-2" style="padding: 1px;" id="" style="">

                            <div class="input-group mb-0 form-input"
                                style="width: 96.7%;margin-top: -4px;margin-left: -8px;">
                                <select class="form-select custom-select select2 submitted" id="taxYear"
                                    style="text-align:center;" name="tax_year">
                                    <option value="">------- Select -------</option>
                                    {{-- @foreach ($latestBudgetYear as $item)
                                        <option value="{{ $item->financial_year_code }}">
                                            {{ $item->financial_year_code }} -({{ $item->financial_year }})
                                        </option>
                                    @endforeach --}}
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-1">
                            <h6 class="mb-0 font-weight-bold">Type Of Taxation</h6>
                        </div>

                        <div class="col-sm-3">
                            <select class="form-select custom-select select2 form-select2 submitted" id="typeOfTaxation"
                                name="type_of_taxation_code">
                                <option value="">------- Select -------</option>

                            </select>
                        </div>

                        <div class="col-md-8">

                            <input type="text" placeholder="Type Of Taxation Title" id="type_of_taxation_title"
                                class="form-control" disabled>

                        </div>

                    </div>

                    <div class="table-responsive m-t-40">
                        <div align="right">
                            <button id="add_new_row" type="button" class="btn btn-primary submitted">
                                <i class="fa fa-plus"></i> Add Row
                            </button>
                        </div>
                        <table id="example30"
                            class="display nowrap table table-hover table-responsive table-striped table-bordered"
                            style="min-width: 1210px;max-width: 100%;">
                            <thead style="color: white;background: #16365c;">

                                <tr>
                                    <th style="text-align:center;"> <input class="submitted" type="checkbox"
                                            id="SelectAllRow">
                                    </th>
                                    <th>Expense Sub Gl Account</th>
                                    <th>Head Of Tax Section</th>
                                    {{-- <th>Tax Rate</th> --}}
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:center;padding: 18px;">
                                        <input type="checkbox" class="deleteRowbyCheckbox submitted">

                                    </td>
                                    <td align="center">
                                        <select class="form-select custom-select select2 submitted"
                                            style="text-align:center;" name="tax[0][sub_gl_acc_code]">
                                            <option value="">------- Select -------</option>
                                        </select>
                                    </td>
                                    <td align="center">
                                        <select class="form-select custom-select select2 submitted" id="ts_code"
                                            style="text-align:center;" name="tax[0][head_of_tax_section]"
                                            {{-- onchange="appendVoucherOptions(this)" --}}
                                            >
                                            <option value="">------- Select -------</option>
                                        </select>
                                    </td>
                                    {{-- <td align="center">
                                        <select class="form-select custom-select select2 submitted"
                                            onchange="updateTaxCode(this)" style="text-align:center;"
                                            name="tax[0][tax_rate]">
                                            <option value="">------- Select -------</option>
                                        </select>
                                        <input type="hidden" name="tax[0][tax_code]" placeholder="Tax Code"
                                            class="expened-text submitted">
                                    </td> --}}
                                    <td align="center">
                                        <select class="form-select custom-select submitted" style="text-align:center;"
                                            name="tax[0][status]">
                                            <option selected value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot style="color: white;background: #16365c;">
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    {{-- <th></th> --}}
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
            </form>

            <div class="card show_table" style="display: none">
                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive  scrollitm-t-40">
                        <table id="example23"
                            class="display nowrap text-center table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">

                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Company</th>
                                    <th>Head Of Taxation</th>
                                    <th>Type of Taxation</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($expWtrListing as $key => $item)
                                    <tr>
                                        <td>
                                            <a href="/assignwithholdingtaxratetosubglacc/pdf/{{ $item->id }}">
                                                <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                            </a>{{ $loop->iteration }}
                                        </td>
                                        <td>{{ $item->company_code }} -({{ $item->company_name }})</td>
                                        <td>{{ $item->head_of_taxation_code }} -({{ $item->head_of_taxation_name }})</td>
                                        <td>{{ $item->type_of_taxation_code }} -({{ $item->type_of_taxation_name }})</td>
                                        <td>{{ $item->status }}</td>
                                        <td><a href="{{ route('assignwithholdingtaxratetosubglacc-inner', ['id' => $item->id]) }}"
                                                style="font-size: 10px" class="btn btn-primary"
                                                target="_blank">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                            <tfoot style="color: white;background: #16365c;">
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
    </div>

@endsection
@section('script')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>

    <script>
        // alert("in script 1");


        $("#view").click(function() {
            if ($('#view').html() == 'Form') {
                $('.show_table').hide()
                $('.form').show()
                $('#view').text('Listing')
                $('#comp_title').text('')

                $('#save').show()
                $('#create_form').show()
                $('#print').show()

            } else {
                $('.form').hide()

                $('#save').hide()
                $('#create_form').hide()
                $('#print').hide()

                $('.show_table').show()
                $('#view').text('Form')
                $('#comp_title').text('HAMDARD UNIVERSITY')
            }
        })
        //submit form
        //-----------------------------------------------------------------------
        $("#save").click(function() {
            $('#saved_as').val('Active');
            var formData = new FormData($("#assign_wtr_to_sub_gl_acc")[0]);
            var url =
                "{{ route('submit-assign_wtr_to_subglacc') }}"; // the script where you handle the form input.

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
                        swal.fire('Operation Successful',
                            data.message, "success");
                        $('#save').prop('disabled', true);
                        $('#print').prop('disabled', false);
                        $('.submitted').prop('disabled', true);
                    }
                }
            });

            return false; // avoid to execute the actual submit of the form.
        });



        function print_pdf() {

            var exp_id = $('#exp_id').val();
            // alert(exp_id);

            var url = '/assignwithholdingtaxratetosubglacc/pdf/' + exp_id;

            console.log(url)
            $.ajax({
                type: "GET",
                url: url,
                xhrFields: {
                    responseType: 'blob' // Set response type to blob
                },

                beforeSend: function() {
                    $('.loader').show();
                },

                complete: function() {
                    $('.loader').hide();
                }, // serializes the form's elements.

                success: function(data) {
                    Swal.fire('Assigned WTR To Sub GL Accounts Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'assign_wtr_to_subacc.pdf';
                    // Append the link to the document body and trigger the click event to initiate download
                    document.body.appendChild(link);
                    link.click();
                    // Remove the link from the document body
                    document.body.removeChild(link);
                    console.log(data)
                }
            })
        }

        //-----------------------------------------------------------------------

        $('#create_form').click(function() {
            window.location.href = "{{ route('assignwithholdingtaxratetosubglacc-create') }}";
        });


        var companies = @json($companyList);
        var latestBudgetYear = @json($latestBudgetYear);
        var headOfTaxation = @json($headOfTaxation);
        var typeOfTaxation = @json($typeOfTaxation);
        var sub_gl_accounts = @json($sub_gl_accounts);
        var headTaxSection = @json($headTaxSection);
        var taxRate = @json($taxRate);

        var selectedCompanyaddrow = [];
        var selectedheadtaxationaddrow = [];
        var selectedtypetaxationaddrow = [];
        var rowIndex = 0;

        function updateSelectOptions(selector, data, valueKey, textKey) {
            var selectElement = $(selector);
            selectElement.empty();
            if (data.length > 0) {
                selectElement.append(`<option value="" selected>------- Select -------</option>`);
                $.each(data, function(index, option) {
                    let text = option[textKey] ? ` -(${option[textKey]})` : '';
                    selectElement.append(
                        `<option value="${option[valueKey]}">${option[valueKey]}${text}</option>`
                    );
                });
            } else {
                selectElement.append(`<option value="" disabled selected>No data found</option>`);
            }
        }
        

        function disableSelectOptions(selector) {
            var selectElement = $(selector);
            selectElement.empty().append(`<option value="" disabled selected>No data found</option>`);
        }

        // function appendVoucherOptions(selected) {
        //     var selectedValue = selected.value;
        //     var rowIndex = selected.name.match(/\d+/)[0];
        //     console.log(rowIndex)

        //     selected_tr = $(`[name="tax[${rowIndex}][tax_section_code]"]`).val()
        //     console.log(selected_tr, "institute")
        //     if (selected_tr.length > 0) {
        //         var filtered_tr = taxRate.filter(function(tax) {
        //             return tax.tax_section_code === selected_tr;
        //         });
        //         console.log(filtered_tr)
        //         if (filtered_tr.length > 0) {

        //             var selectElement = $(`[name="tax[${rowIndex}][tax_rate]"]`);
        //             updateSelectOptions(selectElement, filtered_tr, 'tax_rate', '');

        //         } else {
        //             disableSelectOptions(`[name="tax[${rowIndex}][tax_rate]"]`);
        //         }
        //     } else {
        //         disableSelectOptions(`[name="tax[${rowIndex}][tax_rate]"]`);
        //     }
        // }

        // function updateTaxCode(selected) {
        //     var selectedValue = selected.value;
        //     var rowIndex = selected.name.match(/\d+/)[0];
        //     console.log(rowIndex)

        //     selected_taxrate = $(`[name="tax[${rowIndex}][tax_rate]"]`).val();
        //     console.log(selected_taxrate);
        //     if (selected_taxrate) {
        //         var filtered_tax_code = taxRate.find(function(item) {
        //             return item.tax_rate === selected_taxrate;
        //         });
        //         console.log(filtered_tax_code);

        //         console.log(filtered_tax_code.tax_code)
        //         // console.log(filtered_tax_code.status)
        //         $(`[name="tax[${rowIndex}][tax_code]"]`).empty();
        //         // $(`[name="tax[${rowIndex}][status]"]`).empty();

        //         if (filtered_tax_code) {
        //             $(`[name="tax[${rowIndex}][tax_code]"]`).val(filtered_tax_code.tax_code);
        //             // $(`[name="tax[${rowIndex}][status]"]`).val(filtered_tax_code.status);
        //         } else {
        //             $(`[name="tax[${rowIndex}][tax_code]"]`).val('');
        //             // $(`[name="tax[${rowIndex}][status]"]`).val('');
        //         }
        //     } else {
        //         $(`[name="tax[${rowIndex}][tax_code]"]`).val('');
        //         // $(`[name="tax[${rowIndex}][status]"]`).val('');
        //     }
        // }
    </script>


    <script>
        var companies = @json($companyList);
        var latestBudgetYear = @json($latestBudgetYear);
        var headOfTaxation = @json($headOfTaxation);
        var typeOfTaxation = @json($typeOfTaxation);
        var sub_gl_accounts = @json($sub_gl_accounts);
        var headTaxSection = @json($headTaxSection);
        // alert("in script 2");

        $(document).ready(function() {

            // alert("doc");
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#headOfTaxation ,#typeOfTaxation ,#taxYear,select[name^="tax"][name$="[tax_section_code]"]').prop(
                'disabled', true);

            $('#comp_code').change(function() {
                var selectedCompany = $(this).val();
                selectedCompanyaddrow.push($(this).val());

                if (selectedCompanyaddrow.length > 1) {
                    selectedCompanyaddrow.shift(); // Remove the oldest value if there are more than one
                }
                var selectedHeadTaxation = selectedheadtaxationaddrow[selectedheadtaxationaddrow.length -
                    1];

                const foundCompany = companies.find(item => item.company_code === selectedCompany);
                const compname = foundCompany ? foundCompany.company_name : null;

                $('#comp_title').text(compname);
                $('#head_of_taxation_title, #type_of_taxation_title').val('');
                $('#headOfTaxation, #taxYear').val('').prop('disabled', false);
                $('#company_title').val(compname);

                if (selectedCompany) {

                    var filteredTaxYear = latestBudgetYear.filter(option => option.company_code ===
                        selectedCompany);
                    var filteredheadOfTaxation = headOfTaxation.filter(headoftaxation => headoftaxation
                        .assign_company === selectedCompany);
                    var filteredSubGL = sub_gl_accounts.filter(option => option.company ===
                        selectedCompany);

                    if (filteredTaxYear.length > 0) {
                        $('#taxYear').empty();
                        $('#taxYear').append(
                            '<option value=""   selected>------- Select -------</option>');

                        $.each(filteredTaxYear, function(index, option) {
                            $('#taxYear').append('<option value="' + option
                                .financial_year + '">' + option.financial_year_code +
                                ' -(' + option.financial_year + ')' +
                                '</option>');
                        });

                    } else {
                        disableSelectOptions('#taxYear');
                    }

                    updateSelectOptions('#headOfTaxation', filteredheadOfTaxation, 'head_of_taxation_code',
                        'head_of_taxation');
                    updateSelectOptions('select[name^="tax"][name$="[sub_gl_acc_code]"]', filteredSubGL,
                        'sub_gl_acc_code', 'sub_gl_acc');


                } else {
                    disableSelectOptions('#headOfTaxation');
                    disableSelectOptions('#taxYear');
                    disableSelectOptions('select[name^="tax"][name$="[sub_gl_acc_code]"]');
                    disableSelectOptions('#typeOfTaxation');
                    disableSelectOptions('select[name^="tax"][name$="[tax_section_code]"]');

                    $('#headOfTaxation, #typeOfTaxation, #taxYear').val('').prop('disabled', true);
                    $('#head_of_taxation_title, #type_of_taxation_title, #deleteSelected').prop('disabled',
                        true);

                }

            });

            $('#headOfTaxation').change(function() {
                var selectedheadtaxation = $(this).val();
                selectedheadtaxationaddrow.push($(this).val());

                if (selectedheadtaxationaddrow.length > 1) {
                    selectedheadtaxationaddrow.shift();
                }
                var selectedOption = $(this).find(':selected');
                $('#typeOfTaxation').val('');

                const foundhead = headOfTaxation.find(item => item.head_of_taxation_code ===
                    selectedheadtaxation);
                const headname = foundhead ? foundhead.head_of_taxation : null;
                $('#head_of_taxation_title').val(headname);

                if (selectedheadtaxation) {

                    var filteredtypeOfTaxation = typeOfTaxation.filter(function(typeoftaxation) {
                        return typeoftaxation.head_of_taxation_code === selectedheadtaxation;
                    });

                    if (filteredtypeOfTaxation.length > 0) {
                        $('#typeOfTaxation').val('').prop('disabled', false);

                        updateSelectOptions('#typeOfTaxation', filteredtypeOfTaxation,
                            'type_of_taxation_code',
                            'type_of_taxation');

                    } else {
                        disableSelectOptions('#typeOfTaxation');
                        $('#typeOfTaxation').val('').prop('disabled', false);
                        $('#deleteSelected').prop('disabled', true);

                    }

                } else {
                    disableSelectOptions('#typeOfTaxation');
                    $('#typeOfTaxation').val('').prop('disabled', false);
                    $('#deleteSelected').prop('disabled', true);


                }

            });

            $('#typeOfTaxation').change(function() {
                var selectedtypetaxation = $(this).val();
                const foundtype = typeOfTaxation.find(item => item.type_of_taxation_code ===
                    selectedtypetaxation);
                const typename = foundtype ? foundtype.type_of_taxation : null;
                $('#type_of_taxation_title').val(typename);
                selectedtypetaxationaddrow.push($(this).val());

                if (selectedtypetaxationaddrow.length > 1) {
                    selectedtypetaxationaddrow.shift();
                }

                if (selectedtypetaxation) {

                    var filteredheadTaxSection = headTaxSection.filter(function(option) {
                        return option.type_of_taxation_code === selectedtypetaxation;
                    });

                    if (filteredheadTaxSection.length > 0) {
                        $('select[name^="tax"][name$="[head_of_tax_section]"]').val('').prop('disabled',
                            false);
                        updateSelectOptions('select[name^="tax"][name$="[head_of_tax_section]"]',
                        filteredheadTaxSection, 'head_of_tax_section_code', 'head_of_tax_section');
                    } else {
                        $('select[name^="tax"][name$="[head_of_tax_section]"]').val('').prop('disabled',
                            false);
                        disableSelectOptions('select[name^="tax"][name$="[head_of_tax_section]"]');
                        console.log('Tax Section filter not work ,Only Head Of Taxation');
                    }

                } else {
                    disableSelectOptions('select[name^="tax"][name$="[head_of_tax_section]"]');
                    $('#deleteSelected').prop('disabled', true);
                }


            });

            function addNewRow() {

                var selectedCompany = selectedCompanyaddrow[selectedCompanyaddrow.length - 1];
                var selectedHeadTaxation = selectedheadtaxationaddrow[selectedheadtaxationaddrow.length - 1];
                var selectedTypeTaxation = selectedtypetaxationaddrow[selectedtypetaxationaddrow.length - 1];
                console.log(selectedCompany);
                console.log(selectedHeadTaxation);
                console.log(selectedTypeTaxation);
                if (selectedCompany) {
                    var filteredSubGL = sub_gl_accounts.filter(option => option.company ===
                        selectedCompany);

                    console.log(filteredSubGL);
                }
                if (selectedTypeTaxation) {
                    var filteredheadTaxSection = headTaxSection.filter(function(option) {
                        return option.type_of_taxation_code === selectedTypeTaxation;
                    });
                }
                rowIndex++;
                var newRow = '<tr>';
                newRow += `<td style="text-align:center;padding: 18px;">`;
                newRow += ` <input type="checkbox" class="deleteRowbyCheckbox submitted">`;
                newRow += `  </td>`;
                newRow += `<td align="center">`;
                newRow +=
                    `<select class="form-select custom-select select2 submitted" style="text-align:center;" name="tax[${rowIndex}][sub_gl_acc_code]">`;
                newRow += ` <option value="">------- Select -------</option>`;
                if (filteredSubGL.length > 0) {
                    $.each(filteredSubGL, function(index, option) {
                        newRow +=
                            `<option value="${option.sub_gl_acc_code}">${option.sub_gl_acc_code} -(${option.sub_gl_acc})</option>`;
                    });
                } else {
                    newRow += `<option value="" disabled selected>No data found</option>`;
                }
                newRow += `</select>`;
                newRow += ` </td>`;
                newRow += `<td align="center">`;
                newRow +=
                    `<select class="form-select custom-select select2  submitted" style="text-align:center;" name="tax[${rowIndex}][head_of_tax_section]" >`;
                newRow += `<option value="">------- Select -------</option>`;

                if (filteredheadTaxSection.length > 0) {
                    $.each(filteredheadTaxSection, function(index, option) {
                        let text = option.head_of_tax_section ? ` -(${option.head_of_tax_section})` : '';
                        newRow +=
                            `<option value="${option.head_of_tax_section_code}">${option.head_of_tax_section_code}${text}</option>`;
                    });
                } else {
                    newRow += `<option value="" disabled selected>No data found</option>`;
                }
                newRow += `</select>`;
                newRow += `</td>`;

                // newRow += `<td align="center">`;
                // newRow +=
                //     `<select class="form-select custom-select select2 submitted" style="text-align:center;" name="tax[${rowIndex}][tax_rate]" onchange="updateTaxCode(this)">`;
                // newRow += `<option value="">------- Select -------</option>`;
                // newRow += `</select>`;
                // newRow +=
                //     `<input type="hidden" name="tax[${rowIndex}][tax_code]" placeholder="Tax Code" class="expened-text submitted">`;
                // newRow += `</td>`;
                newRow += `<td align="center">`;
                newRow +=
                    `<select class="form-select custom-select submitted" style="text-align:center;" name="tax[${rowIndex}][status]">`;
                // newRow += `<option value="">------- Select -------</option>`;
                newRow += `<option selected value="Active">Active</option>`;
                newRow += `<option value="Inactive">Inactive</option>`;
                newRow += `</select>`;
                newRow += `</td>`;
                newRow += '</tr>';
                // console.log(newRow);

                $('#example30 tbody').prepend(newRow);

                $('.select2').select2();
            }


            $('#deleteSelected').prop('disabled', true);

            // Function to check if all select2 dropdowns have values selected
            function checkSelection() {

                var typeOfTaxationValue = $('#typeOfTaxation').val();
                // Enable deleteSelected button if all three dropdowns have values selected
                if (typeOfTaxationValue) {
                    $('#deleteSelected').prop('disabled', false);
                } else {
                    // Otherwise, disable deleteSelected button
                    $('#deleteSelected').prop('disabled', true);
                }
            }

            // Bind keyup event to each select element
            $('#typeOfTaxation').on('change', function() {
                // Call the function to check the selection whenever a key is pressed in any of the select elements
                checkSelection();
            });
            // Handle click event for add_new_row button
            $('#add_new_row').on('click', function() {
                // Check if all select2 dropdowns have values selected
                if ($('#company_title').val() && $('#head_of_taxation_title').val() && $(
                        '#type_of_taxation_title').val()) {
                    addNewRow();
                    $('.select2').select2();
                } else {
                    // Show error message if any of the dropdowns don't have values selected
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Please Select Company, Head & Type of Taxation otherwise the row will not prepend!'
                    });
                }
            });

            $('#SelectAllRow').on('change', function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked').closest('tr').remove();

                $('#SelectAllRow').prop('checked', false);

                if ($('#example30 tbody tr').length === 0) {
                    addNewRow();
                }
            });

        });
    </script>




@endsection
