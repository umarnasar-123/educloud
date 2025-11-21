@extends('layout.finance_main')
@section('title', 'Edit Assign Group Account To Account Type')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Assign Group Account To Account Type</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('assigngroupacctoacctype-list') }}">List</a></li>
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

            {{-- @if (session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif --}}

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
                                    action="{{ route('assigngroupacctoacctype-update') }}">
                                    @CSRF
                                    <input type="hidden" name="id" value="{{ base64_encode($data->id) }}">

                                    <div class="row">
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
                                                            <option value="{{ $item->company_code }}"
                                                                @if ($data->company == $item->company_code) selected @endif>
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
                                                    @php
                                                        $get_company_title = DB::select("select * from acc_companies where company_code='" . $data->company . "'");
                                                        if ($get_company_title) {
                                                            $company_title = $get_company_title[0]->company_name;
                                                        } else {
                                                            $company_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="company_title" value="{{ $company_title }}"
                                                        class="form-control" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Report Head Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        // $reporthead_list=DB::table('acc_report_head_title')->where('status','Active')->get();
                                                        $get_headtitle_by_companycode = DB::table('acc_report_head_title')
                                                            ->select('*')
                                                            ->where('assign_company', $data->company)
                                                            ->get();
                                                        
                                                    @endphp
                                                    <select name="report_head_title" id="check_report_head_title"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($get_headtitle_by_companycode as $item)
                                                            <option value="{{ $item->define_head_title_code }}"
                                                                @if ($data->report_head_title == $item->define_head_title_code) selected @endif>
                                                                {{ $item->define_head_title_code . ' (' . $item->define_head_title . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="report_head_title_error"></div>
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
                                                        $get_reporthead_title = DB::select("select * from acc_report_head_title where define_head_title_code='" . $data->report_head_title . "'");
                                                        if ($get_reporthead_title) {
                                                            $reporthead_title = $get_reporthead_title[0]->define_head_title;
                                                        } else {
                                                            $reporthead_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="report_head_title_show" class="form-control"
                                                        value="{{ $reporthead_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Report Class Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_reportclass_by_companycode = DB::table('acc_report_class')
                                                            ->select('*')
                                                            ->where('assign_company', $data->company)
                                                            ->get();
                                                        
                                                        // $reportclass_list=DB::table('acc_report_class')->where('status','Active')->get();
                                                        
                                                    @endphp
                                                    <select name="report_class" id="check_report_class"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($get_reportclass_by_companycode as $item)
                                                            <option value="{{ $item->define_class_code }}"
                                                                @if ($data->report_class == $item->define_class_code) selected @endif>
                                                                {{ $item->define_class_code . ' (' . $item->define_class . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="report_class_error"></div>
                                                @if ($errors->first('report_class'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('report_class') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Report Class</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_reportclass_title = DB::select("select * from acc_report_class where define_class_code='" . $data->report_class . "'");
                                                        if ($get_reportclass_title) {
                                                            $reportclass_title = $get_reportclass_title[0]->define_class;
                                                        } else {
                                                            $reportclass_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="report_class_show" class="form-control"
                                                        value="{{ $reportclass_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Head of Account Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                    $get_headofacc_by_companycode = DB::table('acc_head_of_accounts')->select('*')->where('assign_company',$data->company)->get();

                                                    @endphp
                                                    <select name="assign_head_acc" id="check_assign_head_acc"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($get_headofacc_by_companycode as $item)
                                                            <option value="{{ $item->head_acc_code }}"
                                                                @if ($data->assign_head_acc == $item->head_acc_code) selected @endif>
                                                                {{ $item->head_acc_code . ' (' . $item->head_acc . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="assign_head_acc_error"></div>
                                                @if ($errors->first('assign_head_acc'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('assign_head_acc') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Head of Account Title</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_headofacc_title = DB::select("select * from acc_head_of_accounts where head_acc_code='" . $data->assign_head_acc . "'");
                                                        if ($get_headofacc_title) {
                                                            $headofacc_title = $get_headofacc_title[0]->head_acc;
                                                        } else {
                                                            $headofacc_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="head_of_acc_title" class="form-control"
                                                        value="{{ $headofacc_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Head Account Type Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                    $get_headacctype_by_companycode = DB::table('acc_head_of_acc_type')->select('*')->where('company',$data->company)->get();

                                                    @endphp
                                                    <select name="head_acc_type" id="check_head_acc_type"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($get_headacctype_by_companycode as $item)
                                                            <option value="{{ $item->head_of_acc_type_code }}"
                                                                @if ($data->head_acc_type == $item->head_of_acc_type_code) selected @endif>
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
                                                    @php
                                                        $get_headofacctype_title = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $data->head_acc_type . "'");
                                                        if ($get_headofacctype_title) {
                                                            $headofacctype_title = $get_headofacctype_title[0]->head_of_acc_type;
                                                        } else {
                                                            $headofacctype_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="head_acc_type_title" class="form-control"
                                                        value="{{ $headofacctype_title }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Select Group Account Code</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                    $get_groupacc_by_companycode = DB::table('acc_group_accounts')->select('*')->where('company',$data->company)->get();
                                                    @endphp
                                                    <select name="assign_group_acc" id="check_assign_group_acc"
                                                        class="form-control select2" required>
                                                        <option value="">Select</option>
                                                        @foreach ($get_groupacc_by_companycode as $item)
                                                            <option value="{{ $item->group_acc_code }}"
                                                                @if ($data->assign_group_acc == $item->group_acc_code) selected @endif>
                                                                {{ $item->group_acc_code . ' (' . $item->group_acc . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="text-danger" id="assign_group_acc_error"></div>
                                                @if ($errors->first('assign_group_acc'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('assign_group_acc') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="form-group" id="">
                                                <label>Group Account</label>
                                                <div class="input-group mb-3">
                                                    @php
                                                        $get_groupacc_title = DB::select("select * from acc_group_accounts where group_acc_code='" . $data->assign_group_acc . "'");
                                                        if ($get_groupacc_title) {
                                                            $groupacc_title = $get_groupacc_title[0]->group_acc;
                                                        } else {
                                                            $groupacc_title = '';
                                                        }
                                                    @endphp
                                                    <input type="text" id="assign_group_acc_title"
                                                        value="{{ $groupacc_title }}" class="form-control" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group" id="">
                                                <label>Status</label>
                                                <input type="checkbox" class="form-control" id="status"
                                                    name="status" value="Active"
                                                    @if ($data->status == 'Active') checked @endif
                                                    style="margin-left:-47px">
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
            var company_code = $(this).val();
            var report_class = $('#check_report_class').val();
            var report_head_title = $('#check_report_head_title').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var assign_group_acc = $('#check_assign_group_acc').val();
            $.ajax({
                url: "{{ url('/acc/assigngroupacctoacctype/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'report_class': report_class,
                    'report_head_title': report_head_title,
                    'assign_head_acc': assign_head_acc,
                    'head_acc_type': head_acc_type,
                    'assign_group_acc': assign_group_acc,
                },
                success: function(data) {
                    $('#company_title').val(data.response.company_title);
                    $("#check_report_head_title").html(data.response.headtitle_dropdown);
                    $('#report_head_title_show').val('');
                    $("#check_report_class").html(data.response.reportclass_dropdown);
                    $('#report_class_show').val('');
                    $("#check_assign_head_acc").html(data.response.headofacc_dropdown);
                    $('#head_of_acc_title').val('');
                    $("#check_head_acc_type").html(data.response.headacctype_dropdown);
                    $('#head_acc_type_title').val('');
                    $("#check_assign_group_acc").html(data.response.groupacc_dropdown);
                    $('#assign_group_acc_title').val('');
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
            var report_head_title = $('#check_report_head_title').val();
            var report_class = $('#check_report_class').val();
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var assign_group_acc = $('#check_assign_group_acc').val();

            $.ajax({
                url: "{{ url('/acc/assigngroupacctoacctype/get-reportheadtitledata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'report_class': report_class,
                    'report_head_title': report_head_title,
                    'assign_head_acc': assign_head_acc,
                    'head_acc_type': head_acc_type,
                    'assign_group_acc': assign_group_acc,
                },
                success: function(data) {
                    $('#report_head_title_show').val(data.response.reporthead_title);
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

        //Get Account title by code and check duplicate
        $("#check_report_class").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var report_class = $(this).val();
            var company_code = $('#check_company_code').val();
            var report_head_title = $('#check_report_head_title').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var assign_group_acc = $('#check_assign_group_acc').val();

            $.ajax({
                url: "{{ url('/acc/assigngroupacctoacctype/get-reportclassdata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'report_class': report_class,
                    'report_head_title': report_head_title,
                    'assign_head_acc': assign_head_acc,
                    'head_acc_type': head_acc_type,
                    'assign_group_acc': assign_group_acc,
                },
                success: function(data) {
                    $('#report_class_show').val(data.response.reportclass_title);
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
            var report_head_title = $('#check_report_head_title').val();
            var report_class = $('#check_report_class').val();
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var assign_group_acc = $('#check_assign_group_acc').val();

            $.ajax({
                url: "{{ url('/acc/assigngroupacctoacctype/get-headofaccdata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'report_class': report_class,
                    'report_head_title': report_head_title,
                    'assign_head_acc': assign_head_acc,
                    'head_acc_type': head_acc_type,
                    'assign_group_acc': assign_group_acc,
                },
                success: function(data) {
                    $('#head_of_acc_title').val(data.response.headofacc_title);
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
            var report_head_title = $('#check_report_head_title').val();
            var report_class = $('#check_report_class').val();
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var assign_group_acc = $('#check_assign_group_acc').val();

            $.ajax({
                url: "{{ url('/acc/assigngroupacctoacctype/get-headacctypedata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'report_class': report_class,
                    'report_head_title': report_head_title,
                    'assign_head_acc': assign_head_acc,
                    'head_acc_type': head_acc_type,
                    'assign_group_acc': assign_group_acc,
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


        //Get Group Account by code and check duplicate
        $("#check_assign_group_acc").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var report_head_title = $('#check_report_head_title').val();
            var report_class = $('#check_report_class').val();
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var head_acc_type = $('#check_head_acc_type').val();
            var assign_group_acc = $('#check_assign_group_acc').val();

            $.ajax({
                url: "{{ url('/acc/assigngroupacctoacctype/get-groupaccdata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'report_class': report_class,
                    'report_head_title': report_head_title,
                    'assign_head_acc': assign_head_acc,
                    'head_acc_type': head_acc_type,
                    'assign_group_acc': assign_group_acc,
                },
                success: function(data) {
                    $('#assign_group_acc_title').val(data.response.groupacc_title);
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

        $(".alert-success").delay(2000).slideUp(300);
    </script>
@endsection
