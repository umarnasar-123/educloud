@extends('layout.finance_main')
@section('title', 'Edit Maintain Bank Instrument Lots')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Maintain Bank Instrument Lots</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Edit Maintain Bank Instrument Lots</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Company Code List</label>
                                                <select class="custom-select form-control select2"
                                                    id="bank_branch_code_list" required id=""
                                                    name="bank_branch_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('comp_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('comp_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" required
                                                        readonly id="c_name" name="company_name"
                                                        placeholder="Company Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('company_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('company_name') }}
                                                </div>
                                            @endif

                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Branch Code List</label>
                                                <select class="custom-select form-control select2"
                                                    id="bank_branch_code_list" required id=""
                                                    name="bank_branch_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('bank_branch_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_branch_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Branch Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" required
                                                        readonly id="bank_branch_code" name="bank_branch_code"
                                                        placeholder="Bank Branch Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_branch_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_branch_code') }}
                                                </div>
                                            @endif
                                        </div>



                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Account ID Code List</label>
                                                <select class="custom-select form-control select2"
                                                    id="bank_account_code_list" required id=""
                                                    name="bank_account_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('bank_account_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_account_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Account ID Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" required
                                                        readonly id="bank_account_code" name="bank_account_code"
                                                        placeholder="Bank Account ID Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_account_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_account_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Bank Account No</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required
                                                        name="bank_account_no" id="bank_account_no"
                                                        placeholder="Bank IBAN No">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_account_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_account_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Bank IBAN No</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required name="bank_iban_no"
                                                        id="bank_iban_no" placeholder="Bank IBAN No">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_iban_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_iban_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Instrument Type Code List</label>
                                                <select class="custom-select form-control select2"
                                                    id="instrument_type_list" required id="instrument_type_list"
                                                    name="instrument_type_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('instrument_type_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('instrument_type_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Instrument Type Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="instrument_type_code" name="instrument_type_code"
                                                        placeholder="Instrument Type Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('instrument_type_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('instrument_type_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Assign Range of Bank Instruments No. From:</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" name="range_from"
                                                        id="range_from"
                                                        placeholder="Assign Range of Bank Instruments No. From:">
                                                </div>
                                            </div>
                                            @if ($errors->first('range_from'))
                                                <div class="text-danger">
                                                    {{ $errors->first('range_from') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Assign Range of Bank Instruments No. To:</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" name="range_to"
                                                        id="range_to"
                                                        placeholder="Assign Range of Bank Instruments No. To:">
                                                </div>
                                            </div>
                                            @if ($errors->first('range_to'))
                                                <div class="text-danger">
                                                    {{ $errors->first('range_to') }}
                                                </div>
                                            @endif
                                        </div>


                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>GL Accounts Code List</label>
                                                <select class="custom-select form-control select2" id="gl_code_list"
                                                    required id="" name="gl_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('gl_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('gl_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>GL Accounts Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="c_name" name="gl_code" placeholder="GL Accounts Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('gl_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('gl_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Status</label>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="flexRadioDefault1">
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        Active
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="flexRadioDefault2" checked>
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        In-Active
                                                    </label>
                                                </div>
                                            </div>

                                            @if ($errors->first('status'))
                                                <div class="text-danger">
                                                    {{ $errors->first('status') }}
                                                </div>
                                            @endif

                                        </div>

                                    </div>

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>


@endsection


@section('script')

    <script></script>
@endsection
