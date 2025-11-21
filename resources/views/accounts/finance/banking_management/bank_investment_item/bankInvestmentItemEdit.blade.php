@extends('layout.finance_main')
@section('title', 'Edit Bank Investment Group Class')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Bank Investment Group Class</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('bankInvestmentGroupClass.list') }}">Bank Investment Group
                            Class Listing</a>
                    </li>
                    <li class="breadcrumb-item active">Edit Bank Investment Group Class</li>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="#">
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
                                                <label>Investment Company Code List</label>
                                                <select class="custom-select form-control select2 comp_code_check"
                                                    id="comp_code" aria-label="Floating label select example"
                                                    name="comp_code">
                                                    <option selected disabled>Select Investment Company Code</option>
                                                    <option value="HEC">HEC
                                                    </option>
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
                                                <label>Investment Company Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="inv_company_name" name="inv_company_name"
                                                        placeholder="Company Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('inv_company_name'))
                                                <div class="text-danger">
                                                    {{ $errors->first('inv_company_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Type Code List</label>
                                                <select class="custom-select form-control select2" id="inv_type_code_list"
                                                    aria-label="Floating label select example" name="inv_type_code_list">
                                                    <option selected disabled>Select Investment Type Code</option>
                                                    <option value="HEC">HEC
                                                    </option>
                                                </select>
                                            </div>

                                            @if ($errors->first('inv_type_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('inv_type_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Type Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="inv_type_code" name="inv_type_code"
                                                        placeholder="Investment Type Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('inv_type_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('inv_type_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Group Code List</label>
                                                <select class="custom-select form-control select2" id="inv_group_code_list"
                                                    aria-label="Floating label select example" name="inv_group_code_list">
                                                    <option selected disabled>Select Investment Group Code List</option>
                                                    <option value="HEC">HEC
                                                    </option>
                                                </select>
                                            </div>

                                            @if ($errors->first('inv_group_code_list'))
                                                <div class="text-danger">
                                                    {{ $errors->first('inv_group_code_list') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Group Code Name</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required readonly
                                                        id="inv_group_code" name="inv_group_code"
                                                        placeholder="Investment Group Code Name">
                                                </div>
                                            </div>
                                            @if ($errors->first('inv_group_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('inv_group_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Group Class Code</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required
                                                        id="inv_group_class_code" name="inv_group_class_code"
                                                        placeholder="Investment Group Class Code">
                                                </div>
                                            </div>
                                            @if ($errors->first('inv_group_class_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('inv_group_class_code') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Investment Group</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" required id="inv_group"
                                                        name="inv_group" placeholder="Investment Group">
                                                </div>
                                            </div>
                                            @if ($errors->first('inv_group'))
                                                <div class="text-danger">
                                                    {{ $errors->first('inv_group') }}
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
