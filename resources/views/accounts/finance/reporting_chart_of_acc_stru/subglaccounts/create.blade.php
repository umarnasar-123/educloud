@extends('layout.finance_main')
@section('title', 'Create Sub GL Accounts')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Sub GL Accounts</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('subglaccounts-list') }}">Sub GL Accounts List</a>
                    </li>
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

            @if (session()->has('errors_show'))
                <div class="alert alert-danger">
                    {{ session()->get('errors_show') }}
                </div>
            @endif

            @if (session()->has('errors_show2'))
                <div class="alert alert-danger">
                    {{ session()->get('errors_show2') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20">
                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>
                                <form class="form pt-3" method="post" enctype="multipart/form-data"
                                    action="{{ route('subglaccounts-store') }}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Main Account</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $main_acc_list = DB::table('main_chart_of_accounts')->orderby('main_account_id','asc')->get();
                                                    @endphp
                                                    <select name="main_account_id" id="check_main_account_id"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($main_acc_list as $item)
                                                            <option value="{{ $item->main_account_id }}">{{ $item->main_account_title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="main_account_id_error"></div>
                                                @if ($errors->first('main_account_id'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('main_account_id') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Sub Account</label>
                                                <div class="input-group mb-3">
                                                    <select name="sub_account_id" id="check_sub_account_id"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="sub_account_id_error"></div>
                                                @if ($errors->first('sub_account_id'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('sub_account_id') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Category</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $categorie_list = DB::table('detail_chart_of_accounts')
                                                        ->select('category')
                                                        ->distinct()
                                                        ->get();

                                                    @endphp
                                                    <select name="category" id="check_category"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($categorie_list as $item)
                                                            <option value="{{ $item->category }}">{{ $item->category }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="category_error"></div>
                                                @if ($errors->first('category'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('category') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Tax Flag</label>
                                                <div class="input-group mb-3">
                                                    <select name="tax_flag" id="check_tax_flag"
                                                        class="form-control select2" required>
                                                        <option value="N">No</option>
                                                        <option value="Y">Yes</option>
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="tax_flag_error"></div>
                                                @if ($errors->first('tax_flag'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('tax_flag') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Company Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $company_list = DB::table('acc_companies')->get();
                                                    @endphp
                                                    <select name="company" id="check_company_code"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($company_list as $item)
                                                            <option value="{{ $item->company_code }}">
                                                                {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="company_code_error"></div>
                                                @if ($errors->first('company'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('company') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Company Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="company_title" class="form-control" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Chart Of Account ID</label>
                                                <div class="input-group mb-3">
                                                    {{-- <input type="text" id="chart_of_acc_id_show" class="form-control" disabled> --}}
                                                    {{-- <input type="hidden" name="chart_of_acc_id" id="check_chart_of_acc_id" class="form-control"> --}}
                                                    <select name="chart_of_acc_id" id="check_chart_of_acc_id"
                                                        class="form-control getchartofaccbycompanyid select2" required>
                                                        <option value="" selected>Select</option>
                                                    </select>
                                                    @if ($errors->first('chart_of_acc_id'))
                                                        <div class="text-danger">
                                                            {{ $errors->first('chart_of_acc_id') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Chart Of Account Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="chart_of_acc_title_show" class="form-control"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Head Account Type Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $headofacc_list = DB::table('acc_head_of_acc_type')
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="head_acc_type" id="check_head_acc_type"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($headofacc_list as $item)
                                                            <option value="{{ $item->head_of_acc_type_code }}">
                                                                {{ $item->head_of_acc_type_code . ' (' . $item->head_of_acc_type . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="head_acc_type_acc_error"></div>
                                                @if ($errors->first('head_acc_type'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_acc_type') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head Account Type</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="head_acc_type_title" class="form-control"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Group Account for Budgeting</label>
                                                <div class="input-group mb-3">
                                                    {{-- <input type="text" id="check_group_acc_is_bs"
                                                        name="group_acc_is_bs" class="form-control" required> --}}
                                                    @php
                                                        // $groupacc_forisbs_list = DB::table('acc_assign_group_acc_to_acc_type')
                                                        // ->join('acc_group_accounts', 'acc_assign_group_acc_to_acc_type.assign_group_acc', '=', 'acc_group_accounts.group_acc_code')
                                                        // ->select('acc_group_accounts.group_acc_code', 'acc_group_accounts.group_acc')
                                                        // ->where('acc_assign_group_acc_to_acc_type.status','Active')
                                                        // ->whereIn('acc_assign_group_acc_to_acc_type.report_class', ['HUBS0001', 'HUIS0001'])
                                                        // ->get();
                                                        $budget_groupacc_list = DB::table('acc_budget_group_accounts')
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp
                                                    <select name="group_acc_budgeting" id="check_group_acc_budgeting"
                                                        class="form-control select2">
                                                        <option value="">Select</option>
                                                        @foreach ($budget_groupacc_list as $item)
                                                            <option value="{{ $item->budget_group_acc_code }}">
                                                                {{ $item->budget_group_acc . ' (' . $item->budget_group_acc_code . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    {{-- @if ($errors->first('group_acc_budgeting'))
                                                        <div class="text-danger">
                                                            {{ $errors->first('group_acc_budgeting') }}
                                                        </div>
                                                    @endif --}}
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Group Account</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="group_acc_title" class="form-control"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select GL Accounts Nature Code</label>
                                                <div class="input-group mb-3">
                                                    {{-- @php
                                                        $glacc_list = DB::table('acc_gl_acc_nature')
                                                            ->where('status', 'Active')
                                                            ->get();
                                                    @endphp --}}
                                                    <select name="gl_acc_nature_code" id="check_gl_acc_nature"
                                                        class="form-control select2 gl_acc_nature_list" required>
                                                        <option value="">Select</option>
                                                        {{-- @foreach ($glacc_list as $item)
                                                            <option value="{{ $item->gl_acc_nature_code }}">
                                                                {{ $item->gl_acc_nature_code . ' (' . $item->gl_acc_nature . ')' }}
                                                            </option>
                                                        @endforeach --}}
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="gl_acc_error"></div>
                                                @if ($errors->first('gl_acc_nature_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('gl_acc_nature_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>GL Accounts Nature</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="gl_acc_nature_title" class="form-control"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select GL Accounts Code</label>
                                                <div class="input-group mb-3">

                                                    <select name="gl_acc" id="check_gl_acc"
                                                        class="form-control getglaccbycidcoa select2" required>
                                                        <option value="" selected>Select</option>
                                                    </select>
                                                    @if ($errors->first('gl_acc'))
                                                        <div class="text-danger">
                                                            {{ $errors->first('gl_acc') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>GL Accounts</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="gl_acc_title_show"
                                                        class="form-control gl_acc_title_show" disabled>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-10">
                                            <div class="form-group" id="">
                                                <label>Define Sub GL Accounts</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="check_sub_gl_acc" class="form-control"
                                                        name="sub_gl_acc">
                                                </div>
                                            </div>
                                        </div>

                                        {{-- <div class="col-md-10">
                                            <div class="form-group" id="">
                                                <label>Old ID</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" id="" class="form-control"
                                                        name="old_gl_id1">
                                                </div>
                                            </div>
                                        </div> --}}

                                    </div> <!-- Row -->

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
                            </div>
                            <table id="example23"
                                class="display nowrap table table-hover table-striped table-bordered table-responsive"
                                cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>SNO</th>
                                        <th>Company</th>
                                        <th>Chart Of Account</th>
                                        <th>Group Account for Budgeting</th>
                                        <th>Account Type</th>
                                        <th>GL Accounts Nature</th>
                                        <th>GL Account</th>
                                        <th>Sub GL Account</th>
                                        <th>Created at</th>
                                        <th>Status</th>
                                        {{-- <th>Edit</th> --}}

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($data_list as $key => $data)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>({{ $data->company }}) {{ $data->company_title }}</td>
                                            <td>({{ $data->chart_of_acc_id }}) {{ $data->chart_of_acc_title }}</td>
                                            <td>({{ $data->group_acc_budgeting }}) {{ $data->group_acc_budgeting_title }}
                                            </td>
                                            <td>({{ $data->head_acc_type }}) {{ $data->head_acc_type_title }}</td>
                                            <td>({{ $data->gl_acc_nature_code }}) {{ $data->gl_acc_nature_title }}</td>
                                            <td>({{ $data->gl_acc }}) {{ $data->gl_acc_title }}</td>
                                            <td>({{ $data->sub_gl_acc_code }}) {{ $data->sub_gl_acc }}</td>
                                            <td>{{ $data->created_at }}</td>
                                            <td>{{ $data->status }}</td>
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

@endsection

@section('script')
    <script>

        // CMS Chart Of Account
        $("#check_main_account_id").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var main_acc_id = $(this).val();

            $.ajax({
                url: "{{ url('/acc/subglaccounts/sub-accbyaccid') }}",
                method: "POST",
                data: {
                    'main_acc_id': main_acc_id
                },
                success: function(data) {
                    $('#check_sub_account_id').empty();
                    $('#check_sub_account_id').html(data.response.sub_account_list);
                }
            });
        })

        //Get Company title by code and check duplicate

        $("#check_company_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var group_acc_budgeting = $('#check_group_acc_budgeting').val();
            var gl_acc = $('#check_gl_acc').val();
            var sub_gl_acc = $('#check_sub_gl_acc').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature').val();

            $.ajax({
                url: "{{ url('/acc/subglaccounts/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'chart_of_acc_id': chart_of_acc_id,
                    'head_acc_type': head_acc_type,
                    'group_acc_budgeting': group_acc_budgeting,
                    'gl_acc': gl_acc,
                    'sub_gl_acc': sub_gl_acc,
                    'gl_acc_nature_code': gl_acc_nature_code
                },
                success: function(data) {
                    $('#company_title').val(data.response.company_title);
                    $('.getglaccbycidcoa').empty();
                    $('.getglaccbycidcoa').append('<option value="">Select</option>');
                    $('#gl_acc_title_show').val('');
                    $('.getchartofaccbycompanyid').empty();
                    $('#chart_of_acc_title_show').val('');
                    $('.getchartofaccbycompanyid').append('<option value="">Select</option>');
                    $.each(data.response.assign_chart_of_acc_to_company_list, function(index,
                        chartofaccs) {
                        $('.getchartofaccbycompanyid').append('<option value="' + chartofaccs
                            .acc_id + '">' + chartofaccs.acc_id + ' (' + chartofaccs
                            .acc_title + ')' + '</option>');
                    })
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

        //Get Chart of Account title by id and check duplicate
        $("#check_chart_of_acc_id").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var group_acc_budgeting = $('#check_group_acc_budgeting').val();
            var gl_acc = $('#check_gl_acc').val();
            var sub_gl_acc = $('#check_sub_gl_acc').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature').val();
            $.ajax({
                url: "{{ url('/acc/subglaccounts/get-chartofacctitlebyid') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'chart_of_acc_id': chart_of_acc_id,
                    'head_acc_type': head_acc_type,
                    'group_acc_budgeting': group_acc_budgeting,
                    'gl_acc': gl_acc,
                    'sub_gl_acc': sub_gl_acc,
                    'gl_acc_nature_code': gl_acc_nature_code
                },
                success: function(data) {
                    $('#chart_of_acc_title_show').val(data.response.chartof_acc_title);
                    $('.getglaccbycidcoa').empty();
                    $('#gl_acc_title_show').val('');
                    $('.gl_acc_nature_list').empty();
                    $('.gl_acc_nature_list').append('<option value="">Select</option>');
                    $.each(data.response.get_gl_nature_list, function(index,
                        glaccnature) {
                        $('.gl_acc_nature_list').append('<option value="' + glaccnature
                            .gl_acc_nature_code + '">' + glaccnature.gl_acc_nature_code +
                            ' (' + glaccnature
                            .gl_acc_nature + ')' + '</option>');
                    })

                    $('.getglaccbycidcoa').append('<option value="">Select</option>');

                    $.each(data.response.get_gl_acc_list, function(index, glacc) {
                        $('.getglaccbycidcoa').append('<option value="' + glacc
                            .gl_acc_code + '">' + glacc.gl_acc_code + ' (' + glacc
                            .gl_acc + ')' + '</option>');
                    })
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



        //Get Head Account Type by code and check duplicate
        $("#check_head_acc_type").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var group_acc_budgeting = $('#check_group_acc_budgeting').val();
            var gl_acc = $('#check_gl_acc').val();
            var sub_gl_acc = $('#check_sub_gl_acc').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature').val();

            $.ajax({
                url: "{{ url('/acc/subglaccounts/get-headacctypedata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'chart_of_acc_id': chart_of_acc_id,
                    'head_acc_type': head_acc_type,
                    'group_acc_budgeting': group_acc_budgeting,
                    'gl_acc': gl_acc,
                    'sub_gl_acc': sub_gl_acc,
                    'gl_acc_nature_code': gl_acc_nature_code
                },
                success: function(data) {
                    $('#head_acc_type_title').val(data.response.headofacctype_title);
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



        //Get Group Accounts for Budgeting and check duplicate

        $("#check_group_acc_budgeting").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var group_acc_budgeting = $('#check_group_acc_budgeting').val();
            var gl_acc = $('#check_gl_acc').val();
            var sub_gl_acc = $('#check_sub_gl_acc').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature').val();

            $.ajax({
                url: "{{ url('/acc/subglaccounts/get-groupaccforbudgeting') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'chart_of_acc_id': chart_of_acc_id,
                    'head_acc_type': head_acc_type,
                    'group_acc_budgeting': group_acc_budgeting,
                    'gl_acc': gl_acc,
                    'sub_gl_acc': sub_gl_acc,
                    'gl_acc_nature_code': gl_acc_nature_code
                },
                success: function(data) {
                    $('#group_acc_title').val(data.response.groupacc_title);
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



        //Get GL Accounts Nature and check duplicate

        $("#check_gl_acc_nature").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var group_acc_budgeting = $('#check_group_acc_budgeting').val();
            var gl_acc = $('#check_gl_acc').val();
            var sub_gl_acc = $('#check_sub_gl_acc').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature').val();

            $.ajax({
                url: "{{ url('/acc/subglaccounts/get-glaccnature') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'chart_of_acc_id': chart_of_acc_id,
                    'head_acc_type': head_acc_type,
                    'group_acc_budgeting': group_acc_budgeting,
                    'gl_acc': gl_acc,
                    'sub_gl_acc': sub_gl_acc,
                    'gl_acc_nature_code': gl_acc_nature_code
                },
                success: function(data) {
                    $('#gl_acc_nature_title').val(data.response.glaccnature_title);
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


        //Get GL Accounts and check duplicate

        $("#check_gl_acc").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var group_acc_budgeting = $('#check_group_acc_budgeting').val();
            var gl_acc = $('#check_gl_acc').val();
            var sub_gl_acc = $('#check_sub_gl_acc').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature').val();

            $.ajax({
                url: "{{ url('/acc/subglaccounts/get-glaccdata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'chart_of_acc_id': chart_of_acc_id,
                    'head_acc_type': head_acc_type,
                    'group_acc_budgeting': group_acc_budgeting,
                    'gl_acc': gl_acc,
                    'sub_gl_acc': sub_gl_acc,
                    'gl_acc_nature_code': gl_acc_nature_code
                },
                success: function(data) {
                    $('#gl_acc_title_show').val(data.response.gl_acc_title);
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


        //Get GL Accounts and check duplicate

        $("#check_sub_gl_acc").keyup(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var group_acc_budgeting = $('#check_group_acc_budgeting').val();
            var gl_acc = $('#check_gl_acc').val();
            var sub_gl_acc = $('#check_sub_gl_acc').val();
            var gl_acc_nature_code = $('#check_gl_acc_nature').val();

            $.ajax({
                url: "{{ url('/acc/subglaccounts/get-subglaccdata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'chart_of_acc_id': chart_of_acc_id,
                    'head_acc_type': head_acc_type,
                    'group_acc_budgeting': group_acc_budgeting,
                    'gl_acc': gl_acc,
                    'sub_gl_acc': sub_gl_acc,
                    'gl_acc_nature_code': gl_acc_nature_code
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
        })
    </script>
@endsection
