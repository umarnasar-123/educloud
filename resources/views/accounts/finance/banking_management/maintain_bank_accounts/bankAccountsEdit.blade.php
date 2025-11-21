@extends('layout.finance_main')
@section('title', 'Edit Maintain Bank Accounts')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Maintain Bank Accounts</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Edit Maintain Bank Accounts</li>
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
                                                <label>Bank Profiel List</label>
                                                <select class="custom-select form-control select2" id="bank_profile"
                                                    required id="" name="bank_profile">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('bank_profile'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_profile') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Account ID</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required id="bank_account_id"
                                                        name="bank_account_id" placeholder="Bank Account ID">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_account_id'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_account_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Account Status List</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="bank_account_status" name="bank_account_status"
                                                        placeholder="Bank Account Status">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_account_status'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_account_status') }}
                                                </div>
                                            @endif

                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Company Code List</label>
                                                <select class="custom-select form-control select2 comp_code_check"
                                                    id="comp_code" aria-label="Floating label select example"
                                                    name="comp_code">
                                                    <option selected disabled>Select Company Code</option>
                                                    @foreach ($companies as $company)
                                                        <option value="{{ $company->company_code }}">
                                                            {{ $company->company_code }}
                                                        </option>
                                                    @endforeach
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
                                                <label>Assign Bank Branch Code List</label>
                                                <select class="custom-select form-control select2" id="bank_branch" required
                                                    id="" name="bank_branch">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>

                                                </select>
                                            </div>

                                            @if ($errors->first('bank_branch'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_branch') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Branch Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="bank_branch_name" name="bank_branch_name"
                                                        placeholder="Bank Branch Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_branch_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_branch_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Country Code List</label>
                                                <select class="custom-select form-control select2" id="country_code"
                                                    required id="" name="country_code">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('country_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('country_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Country Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="c_name" name="country_name" placeholder="Country Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('country_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('country_name') }}
                                                </div>
                                            @endif

                                        </div>

                                        {{-- <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Branch Code List</label>
                                                <select class="custom-select form-control select2" id="bank_branch_code"
                                                    required id="" name="bank_branch_code">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('bank_branch_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_branch_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Branch Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="bank_branch_name" name="bank_branch_name"
                                                        placeholder="Bank Branch Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_branch_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_branch_name') }}
                                                </div>
                                            @endif

                                        </div> --}}

                                        {{-- <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Country Code List</label>
                                                <select class="custom-select form-control select2" id="country_code_list"
                                                    required id="" name="country_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>

                                                </select>
                                            </div>

                                            @if ($errors->first('city_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('city_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Country Code</label>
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

                                        </div> --}}

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Province / State Code List</label>
                                                <select class="custom-select form-control select2" id="state_code"
                                                    required id="" name="state_code">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('state_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('state_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Province / State Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="state_name" name="state_name"
                                                        placeholder="Province / State Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('state_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('state_name') }}
                                                </div>
                                            @endif

                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>City Code List</label>
                                                <select class="custom-select form-control select2" id="city_code" required
                                                    id="" name="city_code">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('city_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('city_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>City Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="city_name" name="city_name" placeholder="City Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('city_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('city_name') }}
                                                </div>
                                            @endif

                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Title Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required id="bank_title"
                                                        name="bank_title" placeholder="Bank Title Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_title'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_title') }}
                                                </div>
                                            @endif

                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Account Opening Date</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control"
                                                        name="account_opening_date" id="account_opening_date"
                                                        placeholder="Account Opening Date">
                                                </div>
                                            </div>
                                            @if ($errors->first('account_opening_date'))
                                                <div class="text-danger">
                                                    {{ $errors->first('account_opening_date') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Bank Branch Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="number" class="form-control" name="bank_branch_code"
                                                        id="bank_branch_code" placeholder="Bank Branch Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_branch_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_branch_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Bank Account Nature</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="bank_account_nature"
                                                        id="bank_account_nature" placeholder="Bank Account Nature">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_account_nature'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_account_nature') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>GL Account Bank Reconciliation</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="bank_recon"
                                                        id="bank_recon" placeholder="GL Account Bank Reconciliation">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_recon'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_recon') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Bank IBAN No</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="bank_iban_no"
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
                                            <div class="form-group">
                                                <label>Bank Account No</label>
                                                <div class="input-group mb-3">
                                                    <input type="number" class="form-control" name="bank_account_no"
                                                        id="bank_account_no" placeholder="Bank Account No">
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
                                                <label>Currency Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="currency_code"
                                                        id="currency_code" placeholder="Currency Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('currency_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('currency_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Bank Account Opening Letter</label>
                                                <div class="input-group mb-3">
                                                    <input type="file" class="form-control"
                                                        name="account_opening_letter" id="account_opening_letter"
                                                        placeholder="Bank Account Opening Letter">
                                                </div>
                                            </div>
                                            @if ($errors->first('account_opening_lettere'))
                                                <div class="text-danger">
                                                    {{ $errors->first('account_opening_letter') }}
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
