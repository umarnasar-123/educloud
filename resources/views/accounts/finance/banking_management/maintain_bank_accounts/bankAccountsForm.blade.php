@extends('layout.finance_main')
@section('title', 'Create Maintain Bank Accounts')

@section('main')

    <style>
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
    </style>

    {{-- <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Maintain Bank Accounts</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bankAccounts.list') }}">Bank Maintain Bank Accounts</a>
                    </li>
                    <li class="breadcrumb-item active">Create Maintain Bank Accounts</li>
                </ol>
            </div>
        </div>
    </div> --}}

    <div class="row row mt-lg-n5">

        <div class="col-md-12">

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div>

                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>Finance Management System</h4>
                                        <h4>Hamdard University</h4>
                                        <h4>@yield('title')</h4>
                                    </div>
                                </div>

                                @if (session()->has('success'))
                                    <div class="alert alert-success">
                                        {{ session()->get('success') }}
                                    </div>
                                @endif

                                <div class="form-btn">
                                    <ul class="d-flex justify-content-end">
                                        <li id="" class="btn mr-2 btn-primary"><a
                                                href="{{ route('bankAccounts.list') }}">View
                                                All</a></li>
                                    </ul>
                                </div>

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form-box form pt-3" action="{{ route('bankAccounts.submit') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @CSRF

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Account ID</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="number" class="form-control" required id="check_bank_id"
                                                        name="bank_id" placeholder="Bank Account ID">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_id'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Account Status</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_bank_status" id="check_assign_bank_status"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($status as $item)
                                                        <option value="{{ $item->bank_account_status_code }}">
                                                            {{ $item->bank_account_status_code . ' (' . $item->bank_account_status_title . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_bank_status'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_bank_status') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_company" id="check_company_code"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($companies as $item)
                                                        <option value="{{ $item->company_code }}">
                                                            {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_company'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_company') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" readonly
                                                        id="company_title" placeholder="Company Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Branch Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_bank_branch" id="check_assign_bank_branch"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_bank_branch'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_bank_branch') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Branch Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="bank_branch_title" name="bank_branch_title"
                                                        placeholder="Bank Branch Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Country Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_country" id="check_country_code"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_country'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_country') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Country Code Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="country_title" placeholder="Country Code Name"
                                                        placeholder="Country Code Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Province / Sate Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_state" id="check_state_code"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_state'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_state') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Province / Sate Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="state_title"
                                                        placeholder="Province / Sate Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>City Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_city" id="check_city_code"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_city'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_city') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>City Code Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="city_title"
                                                        name="city_title" placeholder="City Code Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Account Opening Date</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" name="account_open_date"
                                                        id="check_account_open_date" placeholder="Account Opening Date">
                                                </div>
                                            </div>
                                            @if ($errors->first('account_open_date'))
                                                <div class="text-danger">
                                                    {{ $errors->first('account_open_date') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank IBAN No</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="bank_iban_no"
                                                        id="check_bank_iban_no" placeholder="Bank IBAN No">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_iban_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_iban_no') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Branch Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="number" class="form-control" name="bank_branch_code"
                                                        id="check_bank_branch_code" placeholder="Bank Branch Code"
                                                        readonly style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Account No</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="number" class="form-control" name="bank_account_no"
                                                        id="check_bank_account_no" placeholder="Bank Account No">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_account_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_account_no') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Branch Code With Bank</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"
                                                        name="bank_with_branch_code" id="check_bank_with_branch_code"
                                                        placeholder="Branch Code With Bank" readonly
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Account Title</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="check_bank_title"
                                                        name="bank_title" placeholder="Bank Account Title">
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Nature Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_bank_nature" id="check_assign_bank_nature"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_bank_nature'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_bank_nature') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Nature Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly id="nature_title"
                                                        placeholder="Bank Nature Name"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Currency Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="currency_code"
                                                        id="check_currency_code" placeholder="Currency Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('currency_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('currency_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Assign Sub GL Account</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="assign_sub_gl"
                                                        id="check_assign_sub_gl"
                                                        placeholder="GL Account Bank Reconciliation">
                                                </div>
                                            </div>
                                            @if ($errors->first('assign_sub_gl'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_sub_gl') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Bank Opening Letter</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="file" class="form-control"
                                                        name="account_open_letter[]" multiple
                                                        id="check_account_open_letter"
                                                        placeholder="Bank Account Opening Letter">
                                                </div>
                                            </div>
                                            @if ($errors->first('account_open_letter'))
                                                <div class="text-danger">
                                                    {{ $errors->first('account_open_letter') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Save</button>
                                </form>
                            </div>

                            <div class="card-body p-b-0">
                                <div class="table-responsive m-t-40">
                                    <table id="example23"
                                        class="display nowrap table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">

                                        <thead>
                                            <tr>
                                                <th>SNO</th>
                                                <th>Bank Profile ID</th>
                                                <th>Bank Title</th>
                                                <th>Bank Account Status</th>
                                                <th>Company</th>
                                                <th>Bank Branch</th>
                                                <th>Bank With Branch</th>
                                                <th>Country</th>
                                                <th>Province</th>
                                                <th>City</th>
                                                <th>Bank IBAN No</th>
                                                <th>Bank Open Date</th>
                                                <th>Bank Account Nature</th>
                                                <th>Currency</th>
                                                <th>Assign Sub Gl</th>
                                                <th>Status</th>
                                                <th>Created At</th>
                                                {{-- <th>Action</th> --}}
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($data_list as $key => $row)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $row->bank_id }}</td>
                                                    <td>{{ $row->bank_title }}</td>
                                                    <td>{{ $row->assign_bank_status }}</td>
                                                    <td>{{ $row->assign_company }}</td>
                                                    <td>{{ $row->assign_bank_branch }} ( {{ $row->bank_branch_title }} )
                                                    </td>
                                                    <td>{{ $row->bank_with_branch_code }}</td>
                                                    <td>{{ $row->assign_country }} ( {{ $row->country_name }} )</td>
                                                    <td>{{ $row->assign_state }} ( {{ $row->province_name }} )</td>
                                                    <td>{{ $row->assign_city }} ( {{ $row->city_name }} )</td>
                                                    <td>{{ $row->bank_iban_no }}</td>
                                                    <td>{{ $row->account_open_date }}</td>
                                                    <td>{{ $row->assign_bank_nature }}</td>
                                                    <td>{{ $row->currency_code }}</td>
                                                    <td>{{ $row->assign_sub_gl }}</td>
                                                    <td>{{ $row->status }}</td>
                                                    <td>{{ $row->created_at }}</td>
                                                    {{-- <td><a href="{{route('chart-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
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
    <!-- end - This is for export functionality only -->


    <script>
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {
            $('#check_bank_branch_code, #check_bank_account_no').on('input', function() {
                var bankBranchCode = parseFloat($('#check_bank_branch_code').val()) || 0;
                var bankAccountNo = parseFloat($('#check_bank_account_no').val()) || 0;
                var bankWithBranchCode = bankBranchCode + '-' + bankAccountNo;
                $('#check_bank_with_branch_code').val(bankWithBranchCode);
            });
        });


        $('#check_assign_bank_branch').prop('disabled', true);
        $('#bank_branch_title').prop('disabled', true);

        $('#check_bank_code').prop('disabled', true);
        $('#bank_title').prop('disabled', true);

        $('#check_country_code').prop('disabled', true);
        $('#country_title').prop('disabled', true);

        $('#check_state_code').prop('disabled', true);
        $('#state_title').prop('disabled', true);

        $('#check_city_code').prop('disabled', true);
        $('#city_title').prop('disabled', true);

        $('#check_assign_bank_nature').prop('disabled', true);
        $('#nature_title').prop('disabled', true);

        $('#check_assign_bank_status').prop('disabled', true);
        $('#check_account_open_date').prop('disabled', true);
        $('#check_bank_iban_no').prop('disabled', true);
        $('#check_bank_branch_code').prop('disabled', true);
        $('#check_bank_account_no').prop('disabled', true);
        $('#check_bank_with_branch_code').prop('disabled', true);
        $('#check_bank_title').prop('disabled', true);
        $('#check_currency_code').prop('disabled', true);
        $('#check_assign_sub_gl').prop('disabled', true);
        $('#check_account_open_letter').prop('disabled', true);


        $("#check_company_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var bank_id = $('#check_bank_id').val();
            var bank_title = $('#check_bank_title').val();
            var assign_bank_status = $('#check_assign_bank_status').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var account_open_date = $('#check_account_open_date').val();
            var bank_iban_no = $('#check_bank_iban_no').val();
            var bank_branch_code = $('#check_bank_branch_code').val();
            var bank_account_no = $('#check_bank_account_no').val();
            var bank_with_branch_code = $('#check_bank_with_branch_code').val();
            var currency_code = $('#check_currency_code').val();
            var assign_bank_nature = $('#check_assign_bank_nature').val();
            var assign_sub_gl = $('#check_assign_sub_gl').val();
            var account_open_letter = $('#check_account_open_letter').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-accounts/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'bank_id': bank_id,
                    'bank_title': bank_title,
                    'assign_bank_status': assign_bank_status,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'account_open_date': account_open_date,
                    'bank_iban_no': bank_iban_no,
                    'bank_branch_code': bank_branch_code,
                    'bank_account_no': bank_account_no,
                    'bank_with_branch_code': bank_with_branch_code,
                    'currency_code': currency_code,
                    'assign_bank_nature': assign_bank_nature,
                    'assign_sub_gl': assign_sub_gl,
                    'account_open_letter': account_open_letter,
                },

                success: function(data) {
                    $('#company_title').val(data.response.company_title);

                    $('#check_assign_bank_branch').prop('disabled', false);
                    $('#bank_title').empty();

                    $('#check_assign_bank_status').prop('disabled', false);

                    $('#check_assign_bank').html(data.response.banks_dropdown);
                    $('#check_assign_bank_nature').html(data.response.nature_dropdown);
                    $('#check_assign_bank_branch').html(data.response.bankbranches_dropdown);
                    $('#check_country_code').html(data.response.country_dropdown);
                    $('#check_state_code').html(data.response.state_dropdown);
                    $('#check_city_code').html(data.response.city_dropdown);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })

        $("#check_assign_bank_branch").change(function(e) {
            // console.log(e);

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var bank_id = $('#check_bank_id').val();
            var bank_title = $('#check_bank_title').val();
            var assign_bank_status = $('#check_assign_bank_status').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var account_open_date = $('#check_account_open_date').val();
            var bank_iban_no = $('#check_bank_iban_no').val();
            var bank_branch_code = $('#check_bank_branch_code').val();
            var bank_account_no = $('#check_bank_account_no').val();
            var bank_with_branch_code = $('#check_bank_with_branch_code').val();
            var currency_code = $('#check_currency_code').val();
            var assign_bank_nature = $('#check_assign_bank_nature').val();
            var assign_sub_gl = $('#check_assign_sub_gl').val();
            var account_open_letter = $('#check_account_open_letter').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-accounts/get-bankbranchtitlebyid') }}",
                method: "POST",
                data: {
                    'bank_id': bank_id,
                    'bank_title': bank_title,
                    'assign_bank_status': assign_bank_status,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'account_open_date': account_open_date,
                    'bank_iban_no': bank_iban_no,
                    'bank_branch_code': bank_branch_code,
                    'bank_account_no': bank_account_no,
                    'bank_with_branch_code': bank_with_branch_code,
                    'currency_code': currency_code,
                    'assign_bank_nature': assign_bank_nature,
                    'assign_sub_gl': assign_sub_gl,
                    'account_open_letter': account_open_letter,
                },

                success: function(data) {
                    $('#bank_branch_title').val(data.response.bank_branch_title);

                    $('#check_country_code').prop('disabled', false);
                    $('#country_title').empty();

                    $('#check_bank_branch_code').val(data.response.bank_branch_code);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })

        $('#check_assign_bank_branch').change(function() {
            var selectedBranchCode = $(this).val();

            $.ajax({
                url: '/acc/banks/bank-accounts/get-countrytitlebyid',
                type: 'POST',
                data: {
                    branchCode: selectedBranchCode
                },
                success: function(response) {
                    $('#check_country_code').val(response.countryCode);
                    $('#country_title').val(response.countryName);
                },
                error: function(error) {
                    console.log('Error fetching country code:', error);
                }
            });
        });

        $("#check_country_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var bank_id = $('#check_bank_id').val();
            var bank_title = $('#check_bank_title').val();
            var assign_bank_status = $('#check_assign_bank_status').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var account_open_date = $('#check_account_open_date').val();
            var bank_iban_no = $('#check_bank_iban_no').val();
            var bank_branch_code = $('#check_bank_branch_code').val();
            var bank_account_no = $('#check_bank_account_no').val();
            var bank_with_branch_code = $('#check_bank_with_branch_code').val();
            var currency_code = $('#check_currency_code').val();
            var assign_bank_nature = $('#check_assign_bank_nature').val();
            var assign_sub_gl = $('#check_assign_sub_gl').val();
            var account_open_letter = $('#check_account_open_letter').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-accounts/get-countrytitlebyid') }}",
                method: "POST",
                data: {
                    'bank_id': bank_id,
                    'bank_title': bank_title,
                    'assign_bank_status': assign_bank_status,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'account_open_date': account_open_date,
                    'bank_iban_no': bank_iban_no,
                    'bank_branch_code': bank_branch_code,
                    'bank_account_no': bank_account_no,
                    'bank_with_branch_code': bank_with_branch_code,
                    'currency_code': currency_code,
                    'assign_bank_nature': assign_bank_nature,
                    'assign_sub_gl': assign_sub_gl,
                    'account_open_letter': account_open_letter,
                },

                success: function(data) {
                    $('#country_title').val(data.response.country_title);

                    $('#check_state_code').prop('disabled', false);
                    $('#state_title').empty();

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })

        $("#check_assign_bank_nature").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var bank_id = $('#check_bank_id').val();
            var bank_title = $('#check_bank_title').val();
            var assign_bank_status = $('#check_assign_bank_status').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var account_open_date = $('#check_account_open_date').val();
            var bank_iban_no = $('#check_bank_iban_no').val();
            var bank_branch_code = $('#check_bank_branch_code').val();
            var bank_account_no = $('#check_bank_account_no').val();
            var bank_with_branch_code = $('#check_bank_with_branch_code').val();
            var currency_code = $('#check_currency_code').val();
            var assign_bank_nature = $('#check_assign_bank_nature').val();
            var assign_sub_gl = $('#check_assign_sub_gl').val();
            var account_open_letter = $('#check_account_open_letter').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-accounts/get-banknaturetitlebyid') }}",
                method: "POST",
                data: {
                    'bank_id': bank_id,
                    'bank_title': bank_title,
                    'assign_bank_status': assign_bank_status,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'account_open_date': account_open_date,
                    'bank_iban_no': bank_iban_no,
                    'bank_branch_code': bank_branch_code,
                    'bank_account_no': bank_account_no,
                    'bank_with_branch_code': bank_with_branch_code,
                    'currency_code': currency_code,
                    'assign_bank_nature': assign_bank_nature,
                    'assign_sub_gl': assign_sub_gl,
                    'account_open_letter': account_open_letter,
                },

                success: function(data) {
                    $('#nature_title').val(data.response.nature_title);
                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })

        $("#check_state_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var bank_id = $('#check_bank_id').val();
            var bank_title = $('#check_bank_title').val();
            var assign_bank_status = $('#check_assign_bank_status').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var account_open_date = $('#check_account_open_date').val();
            var bank_iban_no = $('#check_bank_iban_no').val();
            var bank_branch_code = $('#check_bank_branch_code').val();
            var bank_account_no = $('#check_bank_account_no').val();
            var bank_with_branch_code = $('#check_bank_with_branch_code').val();
            var currency_code = $('#check_currency_code').val();
            var assign_bank_nature = $('#check_assign_bank_nature').val();
            var assign_sub_gl = $('#check_assign_sub_gl').val();
            var account_open_letter = $('#check_account_open_letter').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-accounts/get-statetitlebyid') }}",
                method: "POST",
                data: {
                    'bank_id': bank_id,
                    'bank_title': bank_title,
                    'assign_bank_status': assign_bank_status,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'account_open_date': account_open_date,
                    'bank_iban_no': bank_iban_no,
                    'bank_branch_code': bank_branch_code,
                    'bank_account_no': bank_account_no,
                    'bank_with_branch_code': bank_with_branch_code,
                    'currency_code': currency_code,
                    'assign_bank_nature': assign_bank_nature,
                    'assign_sub_gl': assign_sub_gl,
                    'account_open_letter': account_open_letter,
                },

                success: function(data) {
                    $('#state_title').val(data.response.state_title);

                    $('#check_city_code').prop('disabled', false);
                    $('#city_title').empty();

                    $('#check_city_code').html(data.response.city_dropdown);
                    $('#city_title').val(data.response.city_title);

                    $('#check_assign_bank_nature').prop('disabled', false);
                    $('#nature_title').empty();

                    $('#check_account_open_date').prop('disabled', false);
                    $('#check_bank_iban_no').prop('disabled', false);
                    $('#check_bank_branch_code').prop('disabled', false);
                    $('#check_bank_account_no').prop('disabled', false);
                    $('#check_bank_with_branch_code').prop('disabled', false);
                    $('#check_bank_title').prop('disabled', false);
                    $('#check_currency_code').prop('disabled', false);
                    $('#check_assign_sub_gl').prop('disabled', false);
                    $('#check_account_open_letter').prop('disabled', false);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })

        $("#check_city_code").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var bank_id = $('#check_bank_id').val();
            var bank_title = $('#check_bank_title').val();
            var assign_bank_status = $('#check_assign_bank_status').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var account_open_date = $('#check_account_open_date').val();
            var bank_iban_no = $('#check_bank_iban_no').val();
            var bank_branch_code = $('#check_bank_branch_code').val();
            var bank_account_no = $('#check_bank_account_no').val();
            var bank_with_branch_code = $('#check_bank_with_branch_code').val();
            var currency_code = $('#check_currency_code').val();
            var assign_bank_nature = $('#check_assign_bank_nature').val();
            var assign_sub_gl = $('#check_assign_sub_gl').val();
            var account_open_letter = $('#check_account_open_letter').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-accounts/get-citytitlebyid') }}",
                method: "POST",
                data: {
                    'bank_id': bank_id,
                    'bank_title': bank_title,
                    'assign_bank_status': assign_bank_status,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'account_open_date': account_open_date,
                    'bank_iban_no': bank_iban_no,
                    'bank_branch_code': bank_branch_code,
                    'bank_account_no': bank_account_no,
                    'bank_with_branch_code': bank_with_branch_code,
                    'currency_code': currency_code,
                    'assign_bank_nature': assign_bank_nature,
                    'assign_sub_gl': assign_sub_gl,
                    'account_open_letter': account_open_letter,
                },

                success: function(data) {
                    $('#city_title').val(data.response.city_title);



                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })


        $("#bank_title").on("keyup", function() {
            checkduplicatedata();
        })
        $("#check_account_open_date").on("keyup", function() {
            checkduplicatedata();
        })
        $("#check_bank_branch_code").on("keyup", function() {
            checkduplicatedata();
        })
        $("#check_assign_sub_gl").on("keyup", function() {
            checkduplicatedata();
        })
        $("#check_bank_iban_no").on("keyup", function() {
            checkduplicatedata();
        })
        $("#check_bank_account_no").on("keyup", function() {
            checkduplicatedata();
        })
        $("#check_bank_with_branch_code").on("keyup", function() {
            checkduplicatedata();
        })
        $("#check_currency_code").on("keyup", function() {
            checkduplicatedata();
        })


        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var bank_id = $('#check_bank_id').val();
            var bank_title = $('#check_bank_title').val();
            var assign_bank_status = $('#check_assign_bank_status').val();
            var assign_company = $('#check_company_code').val();
            var assign_bank_branch = $('#check_assign_bank_branch').val();
            var assign_country = $('#check_country_code').val();
            var assign_state = $('#check_state_code').val();
            var assign_city = $('#check_city_code').val();
            var account_open_date = $('#check_account_open_date').val();
            var bank_iban_no = $('#check_bank_iban_no').val();
            var bank_branch_code = $('#check_bank_branch_code').val();
            var bank_account_no = $('#check_bank_account_no').val();
            var bank_with_branch_code = $('#check_bank_with_branch_code').val();
            var currency_code = $('#check_currency_code').val();
            var assign_bank_nature = $('#check_assign_bank_nature').val();
            var assign_sub_gl = $('#check_assign_sub_gl').val();
            var account_open_letter = $('#check_account_open_letter').val();

            $.ajax({
                url: "{{ url('/acc/banks/bank-accounts/checkduplicatedatabankprofile') }}",
                method: "POST",
                data: {
                    'bank_id': bank_id,
                    'bank_title': bank_title,
                    'assign_bank_status': assign_bank_status,
                    'assign_company': assign_company,
                    'assign_bank_branch': assign_bank_branch,
                    'assign_country': assign_country,
                    'assign_state': assign_state,
                    'assign_city': assign_city,
                    'account_open_date': account_open_date,
                    'bank_iban_no': bank_iban_no,
                    'bank_branch_code': bank_branch_code,
                    'bank_account_no': bank_account_no,
                    'bank_with_branch_code': bank_with_branch_code,
                    'currency_code': currency_code,
                    'assign_bank_nature': assign_bank_nature,
                    'assign_sub_gl': assign_sub_gl,
                    'account_open_letter': account_open_letter,
                },

                success: function(data) {
                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        }
        $(".alert-success").delay(2000).slideUp(300);
    </script>

@endsection
