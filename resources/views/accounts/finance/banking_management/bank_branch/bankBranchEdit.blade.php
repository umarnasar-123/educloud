@extends('layout.finance_main')
@section('title', 'Edit Bank Branch')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Bank Branch</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Edit Bank Branch</li>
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

                                        <div class="col-md-5">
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

                                        <div class="col-md-5">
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

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head Office Code List</label>
                                                <select class="custom-select form-control select2"
                                                    id="head_office_code_list" required id=""
                                                    name="head_office_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('head_office_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head Office Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="head_office_name" name="head_office_name"
                                                        placeholder="Head Office Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Country Code List</label>
                                                <select class="custom-select form-control select2" id="country_code_list"
                                                    required id="" name="country_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('country_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('country_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Country Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="country_name" name="country_name" placeholder="Country Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('country_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('country_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Province / Sate Code List</label>
                                                <select class="custom-select form-control select2" id="state_code_list"
                                                    required id="" name="state_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('state_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('state_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Province / Sate Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="state_name" name="state_name"
                                                        placeholder="Province / Sate Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('state_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('state_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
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

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>City Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="city_name" name="city_name" placeholder="City Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('state_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('state_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Zone / Area Code List</label>
                                                <select class="custom-select form-control select2" id="area_code" required
                                                    id="" name="area_code">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('area_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('area_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Zone / Area Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="area_name" name="area_name" placeholder="Zone / Area Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('area_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('area_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Bank Branch Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="bank_branch_code"
                                                        id="bank_branch_code" placeholder="Bank Branch">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_branch_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_branch_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Bank Branch</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="bank_branch"
                                                        id="bank_branch" placeholder="Bank Branch">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_branch'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_branch') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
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
