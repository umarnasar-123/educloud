@extends('layout.finance_main')
@section('title','Edit Sub Gl Accounts To Budget Group Account')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Sub Gl Accounts To Budget Group Account</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('subglaccounttobudgetgroupaccount-list')}}">List</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">

        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        @if(session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif

        <div class="card">

            <div class="card-body p-b-0">
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active"  role="tabpanel">
                        <div class="p-20">
                            <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                Duplicate Data!
                            </div>
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('subglaccounttobudgetgroupaccount-update')}}">
                                @CSRF
                                <input type="hidden" name="id" value="{{ base64_encode($data->id) }}">

                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Company :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $company_list = DB::table('acc_companies')->get();
                                                @endphp
                                                <select name="company" id="check_company_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($company_list as $item)
                                                        <option value="{{ $item->company_code }}" @if ($data->company==$item->company_code) selected @endif>
                                                            {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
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
                                                @php
                                                     $get_company_title=DB::select("select * from acc_companies where company_code='".$data->company."'");
                                                     if ($get_company_title) {
                                                    $company_title=$get_company_title[0]->company_name;

                                                } else {
                                                    $company_title="";
                                                }
                                                @endphp
                                               <input type="text" id="company_title" value="{{ $company_title }}" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Report Head Code :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $reporthead_list = DB::table('acc_report_head_title')->where('assign_company',$data->company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="report_head_title" id="check_report_head_title"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($reporthead_list as $item)
                                                        <option value="{{ $item->define_head_title_code }}" @if ($data->report_head_title==$item->define_head_title_code) selected @endif>
                                                            {{ $item->define_head_title_code . ' (' . $item->define_head_title . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('report_head_title'))
                                                <div class="text-danger">
                                                    {{ $errors->first('report_head_title') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Report Head Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                     $get_reporthead_title=DB::select("select * from acc_report_head_title where define_head_title_code='".$data->report_head_title."'");
                                                    if ($get_reporthead_title) {
                                                        $reporthead_title=$get_reporthead_title[0]->define_head_title;
                                                    } else {
                                                        $reporthead_title="";
                                                    }
                                                @endphp
                                                <input type="text" id="report_head_title_show" class="form-control" value="{{ $reporthead_title }}"
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Report Class :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $reportclass_list = DB::table('acc_report_class')->where('assign_company',$data->company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="report_class" id="check_report_class"
                                                    class="form-control select2" required>
                                                    <option value=""  disabled selected>Select</option>
                                                    @foreach ($reportclass_list as $item)
                                                        <option value="{{ $item->define_class_code }}" @if ($data->report_class==$item->define_class_code) selected @endif>
                                                            {{ $item->define_class_code . ' (' . $item->define_class . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('report_class'))
                                                <div class="text-danger">
                                                    {{ $errors->first('report_class') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Report Class Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                     $get_reportclass_title=DB::select("select * from acc_report_class where define_class_code='".$data->report_class."'");
                                                    if ($get_reportclass_title) {
                                                        $reportclass_title=$get_reportclass_title[0]->define_class;
                                                    } else {
                                                        $reportclass_title="";
                                                    }
                                                @endphp
                                                <input type="text" id="report_class_show" class="form-control" value="{{ $reportclass_title }}"
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Particulars Of Budget Head :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $p_headacc_list = DB::table('acc_particulars_for_report_class')->where('company',$data->company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="particular_budget_head" id="check_p_head_acc"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($p_headacc_list as $item)
                                                        <option value="{{ $item->particulars_code }}" @if ($data->particular_budget_head==$item->particulars_code) selected @endif>
                                                            {{ $item->particulars_code . ' (' . $item->particulars_class . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('particular_budget_head'))
                                                <div class="text-danger">
                                                    {{ $errors->first('particular_budget_head') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Particulars Of Budget Head Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                     $get_p_head_acc_title=DB::select("select * from acc_particulars_for_report_class where particulars_code='".$data->particular_budget_head."'");
                                                        if ($get_p_head_acc_title) {
                                                            $p_head_acc_title=$get_p_head_acc_title[0]->particulars_class;
                                                        } else {
                                                            $p_head_acc_title="";
                                                        }
                                                @endphp
                                                <input type="text" id="p_head_acc_show" class="form-control" value="{{ $p_head_acc_title }}" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Budget Head of Account Code :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $headofacc_list = DB::table('acc_head_of_budget_accounts')->where('assign_company',$data->company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="budget_head_acc_code" id="check_assign_head_acc"
                                                    class="form-control select2" required>
                                                    <option value=""  disabled selected>Select</option>
                                                    @foreach ($headofacc_list as $item)
                                                        <option value="{{ $item->head_budget_acc_code }}" @if ($data->budget_head_acc_code==$item->head_budget_acc_code) selected @endif>
                                                            {{ $item->head_budget_acc_code . ' (' . $item->head_budget_acc . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('budget_head_acc_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('budget_head_acc_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Budget Head of Account Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $get_headofacc_title=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$data->budget_head_acc_code."'");
                                                    if ($get_headofacc_title) {
                                                        $headofacc_title=$get_headofacc_title[0]->head_budget_acc;
                                                    } else {
                                                        $headofacc_title="";
                                                    }
                                                @endphp
                                                <input type="text" id="head_of_acc_title" class="form-control" value="{{ $headofacc_title }}"
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Budget Account Type :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $headofacc_list = DB::table('acc_budget_account_type')->where('assign_company',$data->company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="budget_acc_type_code" id="check_head_acc_type"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected >Select</option>
                                                    @foreach ($headofacc_list as $item)
                                                        <option value="{{ $item->budget_acc_type_code }}" @if ($data->budget_acc_type_code==$item->budget_acc_type_code) selected @endif>
                                                            {{ $item->budget_acc_type_code . ' (' . $item->budget_acc_type . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('budget_acc_type_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('budget_acc_type_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Budget Account Type Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $get_headofacctype_title=DB::select("select * from acc_budget_account_type where budget_acc_type_code='".$data->budget_acc_type_code."'");
                                                    if ($get_headofacctype_title) {
                                                        $headofacctype_title=$get_headofacctype_title[0]->budget_acc_type;
                                                    } else {
                                                        $headofacctype_title="";
                                                    }
                                                @endphp
                                                <input type="text" id="head_acc_type_title" class="form-control" value="{{ $headofacctype_title }}"
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Budget Group Account :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $head_ofacc_list = DB::table('acc_budget_group_accounts')->where('company',$data->company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="budget_group_acc_code" id="check_group_acc_is_bs"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected >Select</option>
                                                    @foreach ($head_ofacc_list as $item)
                                                        <option value="{{ $item->budget_group_acc_code }}" @if ($data->budget_group_acc_code==$item->budget_group_acc_code) selected @endif>
                                                            {{ $item->budget_group_acc_code . ' (' . $item->budget_group_acc . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('budget_group_acc_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('budget_group_acc_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Budget Group Account Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $get_headofacctype_title=DB::select("select * from acc_budget_group_accounts where budget_group_acc_code='".$data->budget_group_acc_code."'");
                                                    if ($get_headofacctype_title) {
                                                        $head_of_acctype_title=$get_headofacctype_title[0]->budget_group_acc;
                                                    } else {
                                                        $head_of_acctype_title="";
                                                    }
                                                @endphp
                                                <input type="text" id="budget_group_acc_title" class="form-control" value="{{ $head_of_acctype_title }}"
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Sub GL Account :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $subacc_list = DB::table('acc_sub_gl_accounts')->where('company',$data->company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="sub_gl_acc_code" id="check_sub_gl_acc"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected >Select</option>
                                                    @foreach ($subacc_list as $item)
                                                        <option value="{{ $item->sub_gl_acc_code }}" @if ($data->sub_gl_acc_code==$item->sub_gl_acc_code) selected @endif>
                                                            {{ $item->sub_gl_acc . ' (' . $item->sub_gl_acc_code . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('sub_gl_acc_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('sub_gl_acc_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Sub GL Account Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $get_subglacc_title=DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='".$data->sub_gl_acc_code."'");
                                                    if ($get_subglacc_title) {
                                                        $subglacc_title=$get_subglacc_title[0]->sub_gl_acc;
                                                    } else {
                                                        $subglacc_title="";
                                                    }
                                                @endphp
                                                <input type="text" id="sub_gl_acc_title" class="form-control" value="{{ $subglacc_title }}"
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-2">
                                        <div class="form-group" id="">
                                            <label>Status</label>
                                            <input type="checkbox" class="form-control" id="status" name="status" value="Active" @if ($data->status=="Active") checked @endif style="margin-left:-47px">
                                        </div>
                                    </div>

                                </div> <!-- Row -->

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
    //Get Company title by code and check duplicate

    $("#check_company_code").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company = $(this).val();
        var report_head_title = $('#check_report_head_title').val();
        var report_class = $('#check_report_class').val();
        var particular_budget_head = $('#check_p_head_acc').val();
        var budget_head_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        var budget_group_acc_code = $('#check_group_acc_is_bs').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc').val();
        $.ajax({
            url: "{{ url('/acc/subglaccounttobudgetgroupaccount/get-companytitlebyid') }}",
            method: "POST",
            data: {
                'company_code': company,
                 'report_head_title': report_head_title,
                 'report_class': report_class,
                 'particular_budget_head': particular_budget_head,
                 'budget_head_acc_code': budget_head_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
                 'budget_group_acc_code': budget_group_acc_code,
                 'sub_gl_acc_code': sub_gl_acc_code,
            },
            success: function(data) {
                $('#company_title').val(data.response.company_title);
                $('#report_head_title_show').val('');
                    $('#report_class_show').val('');
                    $('#p_head_acc_show').val('');
                    $('#head_of_acc_title').val('');
                    $('#head_acc_type_title').val('');
                    $('#budget_group_acc_title').val('');
                    $('#sub_gl_acc_title').val('');
                $('#check_report_head_title').empty();
                $('#check_report_head_title').append('<option value="">Select</option>');
                $.each(data.response.report_head_list, function(index,
                    reporthead) {
                    $('#check_report_head_title').append('<option value="' + reporthead
                        .define_head_title_code + '">' + reporthead.define_head_title_code + ' (' + reporthead
                        .define_head_title + ')' + '</option>');
                })
                $('#check_report_class').empty();
                $('#check_report_class').append('<option value="">Select</option>');
                $.each(data.response.report_class_list, function(index,
                    reportclass) {
                    $('#check_report_class').append('<option value="' + reportclass
                        .define_class_code + '">' + reportclass.define_class_code + ' (' + reportclass
                        .define_class + ')' + '</option>');
                })
                $('#check_p_head_acc').empty();
                $('#check_p_head_acc').append('<option value="">Select</option>');
                $.each(data.response.particulars_report_class_list, function(index,
                particularsclass) {
                    $('#check_p_head_acc').append('<option value="' + particularsclass
                        .particulars_code + '">' + particularsclass.particulars_code + ' (' + particularsclass
                        .particulars_class + ')' + '</option>');
                })
                $('#check_assign_head_acc').empty();
                $('#check_assign_head_acc').append('<option value="">Select</option>');
                $.each(data.response.head_of_budget_account_list, function(index,
                    headbudgetclass) {
                    $('#check_assign_head_acc').append('<option value="' + headbudgetclass
                        .head_budget_acc_code + '">' + headbudgetclass.head_budget_acc_code + ' (' + headbudgetclass
                        .head_budget_acc + ')' + '</option>');
                })
                $('#check_head_acc_type').empty();
                $('#check_head_acc_type').append('<option value="">Select</option>');
                $.each(data.response.budget_account_type_list, function(index,
                    budgettypeclass) {
                    $('#check_head_acc_type').append('<option value="' + budgettypeclass
                        .budget_acc_type_code + '">' + budgettypeclass.budget_acc_type_code + ' (' + budgettypeclass
                        .budget_acc_type + ')' + '</option>');
                })
                $('#check_group_acc_is_bs').empty();
                $('#check_group_acc_is_bs').append('<option value="">Select</option>');
                $.each(data.response.budget_group_list, function(index,
                    budgetgroupclass) {
                    $('#check_group_acc_is_bs').append('<option value="' + budgetgroupclass
                        .budget_group_acc_code + '">' + budgetgroupclass.budget_group_acc_code + ' (' + budgetgroupclass
                        .budget_group_acc + ')' + '</option>');
                })
                $('#check_sub_gl_acc').empty();
                $('#check_sub_gl_acc').append('<option value="">Select</option>');
                $.each(data.response.sub_gl_acc_list, function(index,
                subglaccclass) {
                    $('#check_sub_gl_acc').append('<option value="' + subglaccclass
                        .sub_gl_acc_code + '">' + subglaccclass.sub_gl_acc_code + ' (' + subglaccclass
                        .sub_gl_acc + ')' + '</option>');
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

    //Get Report Head Title by code and check duplicate
    $("#check_report_head_title").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company = $('#check_company_code').val();
        var report_head_title = $('#check_report_head_title').val();
        var report_class = $('#check_report_class').val();
        var particular_budget_head = $('#check_p_head_acc').val();
        var budget_head_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        var budget_group_acc_code = $('#check_group_acc_is_bs').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc').val();

        $.ajax({
            url: "{{ url('/acc/subglaccounttobudgetgroupaccount/get-reportheadtitledatabyid') }}",
            method: "POST",
            data: {
                'company_code': company,
                 'report_head_title': report_head_title,
                 'report_class': report_class,
                 'particular_budget_head': particular_budget_head,
                 'budget_head_acc_code': budget_head_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
                 'budget_group_acc_code': budget_group_acc_code,
                 'sub_gl_acc_code': sub_gl_acc_code,
            },
            success: function(data) {
                $('#report_head_title_show').val(data.response.report_head_title);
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

    //Get Report Class title by code and check duplicate
    $("#check_report_class").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company = $('#check_company_code').val();
        var report_head_title = $('#check_report_head_title').val();
        var report_class = $('#check_report_class').val();
        var particular_budget_head = $('#check_p_head_acc').val();
        var budget_head_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        var budget_group_acc_code = $('#check_group_acc_is_bs').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc').val();
        $.ajax({
            url: "{{ url('/acc/subglaccounttobudgetgroupaccount/get-reportclassdatabyid') }}",
            method: "POST",
            data: {
                'company_code': company,
                 'report_head_title': report_head_title,
                 'report_class': report_class,
                 'particular_budget_head': particular_budget_head,
                 'budget_head_acc_code': budget_head_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
                 'budget_group_acc_code': budget_group_acc_code,
                 'sub_gl_acc_code': sub_gl_acc_code,
            },
            success: function(data) {
                $('#report_class_show').val(data.response.report_class_title);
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

    //Get Particulars by code and check duplicate
    $("#check_p_head_acc").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company = $('#check_company_code').val();
        var report_head_title = $('#check_report_head_title').val();
        var report_class = $('#check_report_class').val();
        var particular_budget_head = $('#check_p_head_acc').val();
        var budget_head_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        var budget_group_acc_code = $('#check_group_acc_is_bs').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc').val();
        $.ajax({
            url: "{{ url('/acc/subglaccounttobudgetgroupaccount/get-pheadaccdatabyid') }}",
            method: "POST",
            data: {
                'company_code': company,
                 'report_head_title': report_head_title,
                 'report_class': report_class,
                 'particular_budget_head': particular_budget_head,
                 'budget_head_acc_code': budget_head_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
                 'budget_group_acc_code': budget_group_acc_code,
                 'sub_gl_acc_code': sub_gl_acc_code,
            },
            success: function(data) {
                $('#p_head_acc_show').val(data.response.p_head_acc_title);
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


    //Get Head of Account by code and check duplicate
    $("#check_assign_head_acc").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company = $('#check_company_code').val();
        var report_head_title = $('#check_report_head_title').val();
        var report_class = $('#check_report_class').val();
        var particular_budget_head = $('#check_p_head_acc').val();
        var budget_head_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        var budget_group_acc_code = $('#check_group_acc_is_bs').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc').val();
        $.ajax({
            url: "{{ url('/acc/subglaccounttobudgetgroupaccount/get-budgetheaddatabyid') }}",
            method: "POST",
            data: {
                'company_code': company,
                 'report_head_title': report_head_title,
                 'report_class': report_class,
                 'particular_budget_head': particular_budget_head,
                 'budget_head_acc_code': budget_head_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
                 'budget_group_acc_code': budget_group_acc_code,
                 'sub_gl_acc_code': sub_gl_acc_code,
            },
            success: function(data) {
                $('#head_of_acc_title').val(data.response.headofacctype_title);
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
        var company = $('#check_company_code').val();
        var report_head_title = $('#check_report_head_title').val();
        var report_class = $('#check_report_class').val();
        var particular_budget_head = $('#check_p_head_acc').val();
        var budget_head_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        var budget_group_acc_code = $('#check_group_acc_is_bs').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc').val();
        $.ajax({
            url: "{{ url('/acc/subglaccounttobudgetgroupaccount/get-budgetacctypedatabyid') }}",
            method: "POST",
            data: {
                'company_code': company,
                 'report_head_title': report_head_title,
                 'report_class': report_class,
                 'particular_budget_head': particular_budget_head,
                 'budget_head_acc_code': budget_head_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
                 'budget_group_acc_code': budget_group_acc_code,
                 'sub_gl_acc_code': sub_gl_acc_code,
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

    //Get Head Account Type by code and check duplicate
    $("#check_group_acc_is_bs").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company = $('#check_company_code').val();
        var report_head_title = $('#check_report_head_title').val();
        var report_class = $('#check_report_class').val();
        var particular_budget_head = $('#check_p_head_acc').val();
        var budget_head_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        var budget_group_acc_code = $('#check_group_acc_is_bs').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc').val();
        $.ajax({
            url: "{{ url('/acc/subglaccounttobudgetgroupaccount/get-budgetgroupaccdatabyid') }}",
            method: "POST",
            data: {
                'company_code': company,
                 'report_head_title': report_head_title,
                 'report_class': report_class,
                 'particular_budget_head': particular_budget_head,
                 'budget_head_acc_code': budget_head_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
                 'budget_group_acc_code': budget_group_acc_code,
                 'sub_gl_acc_code': sub_gl_acc_code,
            },
            success: function(data) {
                $('#budget_group_acc_title').val(data.response.groupacctype_title);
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
    $("#check_sub_gl_acc").change(function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company = $('#check_company_code').val();
        var report_head_title = $('#check_report_head_title').val();
        var report_class = $('#check_report_class').val();
        var particular_budget_head = $('#check_p_head_acc').val();
        var budget_head_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        var budget_group_acc_code = $('#check_group_acc_is_bs').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc').val();
        $.ajax({
            url: "{{ url('/acc/subglaccounttobudgetgroupaccount/get-subglaccdatabyid') }}",
            method: "POST",
            data: {
                'company_code': company,
                 'report_head_title': report_head_title,
                 'report_class': report_class,
                 'particular_budget_head': particular_budget_head,
                 'budget_head_acc_code': budget_head_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
                 'budget_group_acc_code': budget_group_acc_code,
                 'sub_gl_acc_code': sub_gl_acc_code,
            },
            success: function(data) {
                $('#sub_gl_acc_title').val(data.response.sub_gl_acc_title);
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


    function checkduplicatedata() {

             $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company = $('#check_company_code').val();
        var report_head_title = $('#check_report_head_title').val();
        var report_class = $('#check_report_class').val();
        var particular_budget_head = $('#check_p_head_acc').val();
        var budget_head_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        var budget_group_acc_code = $('#check_group_acc_is_bs').val();
        var sub_gl_acc_code = $('#check_sub_gl_acc').val();
        $.ajax({
            url: "{{url('/acc/subglaccounttobudgetgroupaccount/check-duplicatedata')}}",
            method: "POST",
            data: {
                'company_code': company,
                 'report_head_title': report_head_title,
                 'report_class': report_class,
                 'particular_budget_head': particular_budget_head,
                 'budget_head_acc_code': budget_head_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
                 'budget_group_acc_code': budget_group_acc_code,
                 'sub_gl_acc_code': sub_gl_acc_code,
            },
            success: function (data) {
                if(data.response.duplicate_error==1) {
                    $('#duplicate_error').show();
                    $('#submitBtn').attr('disabled',true);
                }else{
                    $('#duplicate_error').hide();
                    $('#submitBtn').attr('disabled',false);
                }
            }
        });
    }


    $(".alert-success").delay(2000).slideUp(300);
</script>




@endsection
