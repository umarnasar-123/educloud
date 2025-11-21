@extends('layout.finance_main')
@section('title', 'Create Bank Reconciliation Auto')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Bank Reconciliation Auto</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bankReconciliationAuto.list') }}">Bank Reconciliation
                            Auto</a>
                    </li>
                    <li class="breadcrumb-item active">Create Bank Reconciliation Auto</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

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
                                                <label>Bank Reconciliation ID</label>
                                                <select class="custom-select form-control select2" id="bank_recon_id"
                                                    required id="" name="bank_recon_id">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('bank_recon_id'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_recon_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Date From:</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" required readonly
                                                        id="date_from" name="date_from" placeholder="Date From">
                                                </div>
                                            </div>
                                            @if ($errors->first('date_from'))
                                                <div class="text-danger">
                                                    {{ $errors->first('date_from') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Date To:</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" required readonly
                                                        id="date_to" name="date_to" placeholder="Date To">
                                                </div>
                                            </div>
                                            @if ($errors->first('date_to'))
                                                <div class="text-danger">
                                                    {{ $errors->first('date_to') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Reconciliation</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" required readonly
                                                        id="bank_recon" name="bank_recon" placeholder="Bank Reconciliation">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_recon'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_recon') }}
                                                </div>
                                            @endif
                                        </div>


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
                                                    <input type="text" class="form-control" required readonly
                                                        id="bank_branch_code" name="bank_branch_code"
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
                                                <label>Bank Account ID List</label>
                                                <select class="custom-select form-control select2"
                                                    id="bank_account_id_list" required id=""
                                                    name="bank_account_id_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('bank_account_id_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_account_id_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>Bank Account Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="bank_account_title" name="bank_account_title"
                                                        placeholder="Bank Account Title">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_account_title'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_account_title') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>GL Accont Code List</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required
                                                        id="account_code_list" name="account_code_list"
                                                        placeholder="GL Accont Code List">
                                                </div>
                                            </div>
                                            @if ($errors->first('account_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('account_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group" id="">
                                                <label>GL Accont Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="account_name" name="account_name"
                                                        placeholder="Bank Account Title">
                                                </div>
                                            </div>
                                            @if ($errors->first('account_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('account_name') }}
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
                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


{{-- @section('script')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const copiedRowData = JSON.parse(localStorage.getItem('copiedRow'));
        $('#company_code').val(copiedRowData.company_code);
        $('#company_name').val(copiedRowData.company_name);
        if (copiedRowData) {
            // Find the target select element
            const companySelect = document.getElementById('check_company_code');

            // Create a new option element
            const newOption = document.createElement('option');
            newOption.value = copiedRowData.company_code;
            newOption.textContent = copiedRowData.company_name + ' (' + copiedRowData.company_code + ')';

            // Add the new option to the select element
            companySelect.appendChild(newOption);

            // Pre-select the new option
            newOption.selected = true;

            // Clear the copiedRow from localStorage
            localStorage.removeItem('copiedRow');
        }
    });
</script>
@endsection --}}
