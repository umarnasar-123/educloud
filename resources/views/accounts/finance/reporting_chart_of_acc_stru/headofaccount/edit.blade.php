@extends('layout.finance_main')
@section('title','Edit Head Of Account')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Head Of Account</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('headofaccount-list')}}">Head Of Account List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('headofaccount-update')}}">
                                @CSRF
                                <input type="hidden" name="id" value="{{ base64_encode($data->id) }}">
                                <div class="row">
                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Company Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $company_list=DB::table('acc_companies')->get();
                                                @endphp                        
                                                <select name="assign_company" id="check_company_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}" @if ($data->assign_company==$item->company_code) selected @endif>{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('assign_company') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('assign_company') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Company Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                     $get_company_title=DB::select("select * from acc_companies where company_code='".$data->assign_company."'");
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
                                                    $chartofacc_list=DB::table('acc_chart_of_account')->where('status','Active')->get();
                                                    //GET CHART OF ACC BY COMPANY
                                                    $get_chartofacc_by_companycode = DB::table('acc_assign_chart_of_account_to_company')->select('*')->where('company_code',$data->assign_company)->get();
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
                                            <label>Chart of Account Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                $get_account_title=DB::select("select * from acc_chart_of_account where acc_id='".$data->chart_of_acc_id."'");
                                                if ($get_account_title) {
                                                    $acc_title=$get_account_title[0]->acc_title;
                                                } else {
                                                    $acc_title="";
                                                }
                                            @endphp
                                               <input type="text" id="chart_of_acc_title" value="{{ $acc_title }}" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Define Head of Account Code</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="check_head_acc_code" name="head_acc_code" value="{{ $data->head_acc_code }}" class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Define Head of Account</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="check_head_acc" name="head_acc" class="form-control" value="{{ $data->head_acc }}">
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
            var account_id = $('#check_chart_of_acc_id').val();
            var head_acc_code = $('#check_head_acc_code').val();
            var head_acc = $('#check_head_acc').val();
            $.ajax({
                url: "{{url('/acc/headofaccount/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'account_id':account_id,
                    'company_code':company_code,
                    'head_acc_code':head_acc_code,
                    'head_acc':head_acc,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
                    $("#check_chart_of_acc_id").html(data.response.chartofacc_dropdown);
                    $('#chart_of_acc_title').val('');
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

        //Get Account title by id and check duplicate
        $("#check_chart_of_acc_id").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var account_id = $(this).val();
            var company_code = $('#check_company_code').val();
            var head_acc_code = $('#check_head_acc_code').val();
            var head_acc = $('#check_head_acc').val();
            $.ajax({
                url: "{{url('/acc/headofaccount/get-accounttitlebyid')}}",
                method: "POST",
                data: {
                    'account_id':account_id,
                    'company_code':company_code,
                    'head_acc_code':head_acc_code,
                    'head_acc':head_acc,
                },
                success: function (data) {
                    $('#chart_of_acc_title').val(data.response.acc_title);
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

        $('#check_head_acc_code').keyup(function (e) { 
            checkduplicatedata();
        });

        $('#check_head_acc').keyup(function (e) { 
            checkduplicatedata();
        });

        function checkduplicatedata() {

                 $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var account_id = $('#check_chart_of_acc_id').val();
            var company_code = $('#check_company_code').val();
            var head_acc_code = $('#check_head_acc_code').val();
            var head_acc = $('#check_head_acc').val();
            $.ajax({
                url: "{{url('/acc/headofaccount/check-duplicatedata')}}",
                method: "POST",
                data: {
                    'account_id':account_id,
                    'company_code':company_code,
                    'head_acc_code':head_acc_code,
                    'head_acc':head_acc,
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