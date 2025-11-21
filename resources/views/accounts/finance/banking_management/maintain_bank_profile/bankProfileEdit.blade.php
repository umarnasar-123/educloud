@extends('layout.finance_main')
@section('title', 'Edit Maintain Bank Profile')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Maintain Bank Profile</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Edit Maintain Bank Profile</li>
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
                                                <label>Bank Profile ID</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="bank_profile_id" name="bank_profile_id"
                                                        placeholder="Bank Profile ID">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_profile_id'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_profile_id') }}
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
                                                        id="country_name" name="country_name" placeholder="Country Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('country_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('country_name') }}
                                                </div>
                                            @endif

                                        </div>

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
                                                <label>Bank NTN No.</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="bank_ntn_no"
                                                        id="bank_ntn_no" placeholder="Bank NTN No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('bank_ntn_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('bank_ntn_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>SRB Registration No.</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="srb_regs_no"
                                                        id="srb_regs_no" placeholder="SRB Registration No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('srb_regs_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('srb_regs_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Mobile No.</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="mobile_no"
                                                        id="mobile_no" placeholder="Mobile No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('mobile_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('mobile_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Head Office Email</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="head_office_email"
                                                        id="head_office_email" placeholder="Head Office Email">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_email'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_email') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Head Office Address</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="head_office_address"
                                                        id="head_office_address" placeholder="Head Office Address">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_address'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_address') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>GST No.</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="gst_no"
                                                        id="gst_no" placeholder="GST No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('gst_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('gst_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>WBOC No.</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="wboc_no"
                                                        id="wboc_no" placeholder="WBOC No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('wboc_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('wboc_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Head Office Phone</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="head_office_phone"
                                                        id="head_office_phone" placeholder="Head Office Phone">
                                                </div>
                                            </div>
                                            @if ($errors->first('head_office_phone'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_office_phone') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Fax No.</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="fax_no"
                                                        id="fax_no" placeholder="Fax No.">
                                                </div>
                                            </div>
                                            @if ($errors->first('fax_no'))
                                                <div class="text-danger">
                                                    {{ $errors->first('fax_no') }}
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

    <script>
        $('#comp_code').change(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            console.log($(this).val());
            var companyAccId = $(this).val();
            if (companyAccId == '') {
                $("#c_name").val('');
            }
            $.ajax({
                url: "{{ url('/acc/company/name') }}",
                method: "POST",
                data: {
                    'companyAccId': companyAccId
                },

                success: function(data) {
                    $("#c_name").val(data.html.company_name);
                }
            });

        });


        $(".comp_code_check").change(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var comp_code = $('#comp_code').val();
            $.ajax({
                url: "{{ url('/acc/company/code/check') }}",
                method: "POST",
                data: {
                    'comp_code': comp_code
                },
                success: function(data) {

                    if (data.response.code == 200) {

                        $('#company_code_error').html('Duplicate data');
                        $('#submitBtn').attr('disabled', true);
                    }

                    if (data.response.code == 201) {

                        $('#company_code_error').html('');
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })
    </script>

@endsection
