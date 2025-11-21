@extends('layout.finance_main')
@section('title', 'Edit Bank Head Offce')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Bank Head Office</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Edit Bank Head Office</li>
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
                                                <label>Bank Code List For Company</label>
                                                <select class="custom-select form-control select2" id="bank_code_list"
                                                    required id="" name="bank_code_list">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="hu">HU</option>
                                                </select>
                                            </div>

                                            @if ($errors->first('bank_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Bank Code Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="bank_code_name" name="bank_code_name"
                                                        placeholder="Bank Code Company Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_code_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_code_name') }}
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
                                                <label>Country Code Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="country_code_name" name="country_code_name"
                                                        placeholder="Country Code Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('country_code_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('country_code_name') }}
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
                                                        id="state_code_name" name="state_code_name"
                                                        placeholder="Province / Sate Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('state_code_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('state_code_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>City Code List</label>
                                                <select class="custom-select form-control select2" id="city_code_list"
                                                    required id="" name="city_code_list">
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

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>City Code Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="city_code_name" name="city_code_name"
                                                        placeholder="City Code Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('state_code_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('state_code_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Bank Head Office Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="head_office_code"
                                                        id="city_code_list" placeholder="Bank Head Office Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Bank Head Office Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="head_office_title"
                                                        id="city_code_list" placeholder="Bank Head Office Title">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_title'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_title') }}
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
