@extends('layout.finance_main')
@section('title','Edit Group Accounts')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Group Accounts</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('groupaccounts-list')}}">Group Accounts List</a></li>
            </ol>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">

        @if(session()->has('status'))
            <div class="alert alert-success">
                {{ session()->get('status') }}
            </div>
        @endif

        {{-- @if(session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif --}}

        <div class="card">

            <div class="card-body p-b-0">
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active"  role="tabpanel">
                        <div class="p-20">
                            <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                Duplicate Data!
                            </div>
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('groupaccounts-update')}}">
                                @CSRF
                                <input type="hidden" name="id" value="{{ base64_encode($data->id) }}">
                                
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Company Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $company_list=DB::table('acc_companies')->get();
                                                @endphp                        
                                                <select name="company" id="check_company_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}" @if ($data->company==$item->company_code) selected @endif>{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('company') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('company') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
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

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Chart of Account Id</label>
                                            <div class="input-group mb-3">           
                                                @php
                                                    //GET CHART OF ACC BY COMPANY
                                                    $get_chartofacc_by_companycode = DB::table('acc_assign_chart_of_account_to_company')->select('*')->where('company_code',$data->company)->get();
                                                    foreach ($get_chartofacc_by_companycode as $key => $value) {
                                                    $chartofacc_id_arr[]=$value->chart_of_acc_id;
                                                    }

                                                    $chartofacc_dropdown_data=DB::table('acc_chart_of_account')->select('*')->whereIn('acc_id',$chartofacc_id_arr)->get();

                                                //GET CHART OF ACC BY COMPANY
                                                @endphp          
                                                <select name="chart_of_acc_id" id="check_chart_of_acc_id" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($chartofacc_dropdown_data as $item)
                                                <option value="{{ $item->acc_id }}" @if ($data->chart_of_acc_id==$item->acc_id) selected @endif>{{ $item->acc_id . ' (' . $item->acc_title .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="chart_of_acc_id_error" ></div>
                                            @if( $errors->first('chart_of_acc_id') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('chart_of_acc_id') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Chart Of Account Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $get_account_title=DB::select("select * from acc_chart_of_account where acc_id='".$data->chart_of_acc_id."'");
                                                    if ($get_account_title) {
                                                        $acc_title=$get_account_title[0]->acc_title;
                                                    } else {
                                                        $acc_title="";
                                                    }
                                                @endphp
                                               <input type="text" id="chart_of_acc_title_show" class="form-control" value="{{ $acc_title }}" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Head of Account Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    // $headofacc_list=DB::table('acc_head_of_accounts')->where('status','Active')->get();
                                                    $get_headofacc_by_companycode = DB::table('acc_head_of_accounts')->select('*')->where('assign_company',$data->company)->get();

                                                @endphp                        
                                                <select name="assign_head_acc" id="check_assign_head_acc" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($get_headofacc_by_companycode as $item)
                                                <option value="{{ $item->head_acc_code }}" @if ($data->assign_head_acc==$item->head_acc_code) selected @endif>{{ $item->head_acc_code . ' (' . $item->head_acc .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="assign_head_acc_error" ></div>
                                            @if( $errors->first('assign_head_acc') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('assign_head_acc') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head of Account Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $get_headofacc_title=DB::select("select * from acc_head_of_accounts where head_acc_code='".$data->assign_head_acc."'");
                                                    if ($get_headofacc_title) {
                                                        $headofacc_title=$get_headofacc_title[0]->head_acc;
                                                    } else {
                                                        $headofacc_title="";
                                                    }
                                                @endphp
                                               <input type="text" id="head_of_acc_title" class="form-control" value="{{ $headofacc_title }}" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Group Account Code</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="group_acc_code" id="check_group_acc_code" value="{{ $data->group_acc_code }}" class="form-control" required>
                                            </div>
                                            @if( $errors->first('group_acc_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('group_acc_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Group Account</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="group_acc" id="check_group_acc" class="form-control" value="{{ $data->group_acc }}" required>
                                               @if( $errors->first('group_acc') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('group_acc') }}
                                                    </div>
                                                @endif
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
   
        $("#check_company_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $(this).val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var group_acc_code = $('#check_group_acc_code').val();
            var group_acc = $('#check_group_acc').val();
            $.ajax({
                url: "{{url('/acc/groupaccounts/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'assign_head_acc':assign_head_acc,
                    'chart_of_acc_id':chart_of_acc_id,
                    'group_acc_code':group_acc_code,
                    'group_acc':group_acc,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
                    // $('#chart_of_acc_id_show').val(data.response.chartof_acc_id);
                    // $('#chart_of_acc_title_show').val(data.response.chartof_acc_title);
                    $("#check_chart_of_acc_id").html(data.response.chartofacc_dropdown);
                    $('#chart_of_acc_title_show').val('');
                    $("#check_assign_head_acc").html(data.response.headofacc_dropdown);
                    $('#head_of_acc_title').val('');
                    if(data.response.duplicate_error==1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled',true);
                    }else{
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled',false);
                    }
                }
            });
        })

         //Get Chart Account title by id and check duplicate
         $("#check_chart_of_acc_id").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var group_acc_code = $('#check_group_acc_code').val();
            var group_acc = $('#check_group_acc').val();
            $.ajax({
                url: "{{url('/acc/groupaccounts/get-accounttitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'assign_head_acc':assign_head_acc,
                    'chart_of_acc_id':chart_of_acc_id,
                    'group_acc_code':group_acc_code,
                    'group_acc':group_acc
                },
                success: function (data) {
                    $('#chart_of_acc_title_show').val(data.response.acc_title);
                    if(data.response.duplicate_error==1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled',true);
                    }else{
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled',false);
                    }
                }
            });
        })

        //Get Head of Account by code and check duplicate
        $("#check_assign_head_acc").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var group_acc_code = $('#check_group_acc_code').val();
            var group_acc = $('#check_group_acc').val();

            $.ajax({
                url: "{{url('/acc/groupaccounts/get-headofaccdata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'assign_head_acc':assign_head_acc,
                    'chart_of_acc_id':chart_of_acc_id,
                    'group_acc_code':group_acc_code,
                    'group_acc':group_acc,
                },
                success: function (data) {
                    $('#head_of_acc_title').val(data.response.headofacc_title);
                    if(data.response.duplicate_error==1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled',true);
                    }else{
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled',false);
                    }
                }
            });
        })

        // Check Duplicate Data Input

        $('#check_group_acc_code').keyup(function (e) { 
            check_duplicate_data_oninput();
        });

        $('#check_group_acc').keyup(function (e) { 
            check_duplicate_data_oninput();
        });

        function check_duplicate_data_oninput() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var assign_head_acc = $('#check_assign_head_acc').val();
            var chart_of_acc_id = $('#check_chart_of_acc_id').val();
            var group_acc_code = $('#check_group_acc_code').val();
            var group_acc = $('#check_group_acc').val();

            $.ajax({
                url: "{{url('/acc/groupaccounts/check-duplicatedata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'assign_head_acc':assign_head_acc,
                    'chart_of_acc_id':chart_of_acc_id,
                    'group_acc_code':group_acc_code,
                    'group_acc':group_acc,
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