@extends('layout.finance_main')
@section('title','Edit GL Accounts Nature')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit GL Accounts Nature</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('glaccnature-list')}}">GL Accounts Nature List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('glaccnature-update')}}">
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
                                                    //Get Chart Of Account data by Company code
                                                    $get_chartof_acc_ids=DB::select("select * from acc_assign_chart_of_account_to_company where company_code='".$get_company_title[0]->company_code."'");
                                                    if ($get_chartof_acc_ids) {
                                                        $chartof_acc_ids=$get_chartof_acc_ids;
                                                        $edit_chartof_acc_id=$data->chart_of_acc_id;
                                                    } else {
                                                        $chartof_acc_ids="";
                                                        $edit_chartof_acc_id="";
                                                    }
                                                    foreach ($chartof_acc_ids as $key => $value) {
                                                        $chart_of_acc_data[]=$value->chart_of_acc_id;
                                                    }
                                                    $assign_chart_of_acc_to_company_list=DB::table('acc_chart_of_account')->whereIn('acc_id',$chart_of_acc_data)->get();
                                                } else {
                                                    $company_title="";
                                                    $assign_chart_of_acc_to_company_list="";
                                                }
                                                @endphp
                                               <input type="text" id="company_title" value="{{ $company_title }}" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Chart Of Account ID</label>
                                            <div class="input-group mb-3">
                                               {{-- <input type="text" id="chart_of_acc_id_show" class="form-control" disabled> --}}
                                               {{-- <input type="hidden" name="chart_of_acc_id" id="check_chart_of_acc_id" class="form-control"> --}}
                                               <select name="chart_of_acc_id" id="check_chart_of_acc_id" class="form-control getchartofaccbycompanyid select2">
                                                <option value="" selected>Select</option>
                                                @foreach ($assign_chart_of_acc_to_company_list as $item)
                                                <option value="{{ $item->acc_id }}" @if ($edit_chartof_acc_id==$item->acc_id) selected @endif>{{ $item->acc_id .' ('. $item->acc_title .')' }}</option>
                                                @endforeach
                                            </select>
                                               @if( $errors->first('chart_of_acc_id') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('chart_of_acc_id') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Chart Of Account Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                   $get_chartofacc_title=DB::select("select * from acc_chart_of_account where acc_id='".$edit_chartof_acc_id."'");
                                                    if ($get_chartofacc_title) {
                                                        $chartof_acc_title=$get_chartofacc_title[0]->acc_title;
                                                    } else {
                                                        $chartof_acc_title="";
                                                    }
                                               @endphp
                                               <input type="text" id="chart_of_acc_title_show" class="form-control" value="{{ $chartof_acc_title }}" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>GL Accounts Nature Code</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="gl_acc_nature_code" id="check_gl_acc_nature_code" value="{{ $data->gl_acc_nature_code }}" class="form-control" required>
                                            </div>
                                            @if( $errors->first('gl_acc_nature_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('gl_acc_nature_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>GL Accounts Nature</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="gl_acc_nature" id="check_gl_acc_nature" value="{{ $data->gl_acc_nature }}" class="form-control" required>
                                            </div>
                                            @if( $errors->first('gl_acc_nature') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('gl_acc_nature') }}
                                                    </div>
                                                @endif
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
        var chart_of_acc_id = $('#check_chart_of_acc_id').val();
        var gl_acc_nature_code = $('#check_gl_acc_nature_code').val();
        var gl_acc_nature = $('#check_gl_acc_nature').val();
        $.ajax({
            url: "{{url('/acc/glaccnature/get-companytitlebyid')}}",
            method: "POST",
            data: {
                'company_code':company_code,
                'chart_of_acc_id':chart_of_acc_id,
                'gl_acc_nature_code':gl_acc_nature_code,
                'gl_acc_nature':gl_acc_nature,
            },
            success: function (data) {
                $('#company_title').val(data.response.company_title);
                // $('#chart_of_acc_id_show').val(data.response.chartof_acc_id);
                // $('#check_chart_of_acc_id').val(data.response.chartof_acc_id);
                // $('#chart_of_acc_title_show').val(data.response.chartof_acc_title);
                if(data.response.duplicate_error==1) {
                    $('#duplicate_error').show();
                    $('#submitBtn').attr('disabled',true);
                }else{
                    $('#duplicate_error').hide();
                    $('#submitBtn').attr('disabled',false);
                }
                //NEW 
                $('.getchartofaccbycompanyid').empty();
                $('#chart_of_acc_title_show').val('');
                $('.getchartofaccbycompanyid').append('<option value="">Select</option>');
                $.each(data.response.assign_chart_of_acc_to_company_list,function(index,chartofaccs){
                $('.getchartofaccbycompanyid').append('<option value="'+chartofaccs.acc_id+'">'+chartofaccs.acc_id+' ('+chartofaccs.acc_title+')'+'</option>');
                })
                //NEW 
            }
        });
    })

    //Get Chart of Account title by id and check duplicate
    $("#check_chart_of_acc_id").change(function (e) { 
     e.preventDefault();
     $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company_code = $('#check_company_code').val();
        var chart_of_acc_id = $('#check_chart_of_acc_id').val();
        var gl_acc_nature_code = $('#check_gl_acc_nature_code').val();
        var gl_acc_nature = $('#check_gl_acc_nature').val();
        $.ajax({
            url: "{{url('/acc/glaccnature/get-chartofacctitlebyid')}}",
            method: "POST",
            data: {
                'company_code':company_code,
                'chart_of_acc_id':chart_of_acc_id,
                'gl_acc_nature_code':gl_acc_nature_code,
                'gl_acc_nature':gl_acc_nature,
            },
            success: function (data) {
                $('#chart_of_acc_title_show').val(data.response.chartof_acc_title);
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
    $('#check_gl_acc_nature_code').keyup(function (e) { 
        check_duplicate_data_oninput();
    });

    $('#check_gl_acc_nature').keyup(function (e) { 
        check_duplicate_data_oninput();
    });

    function check_duplicate_data_oninput() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var company_code = $('#check_company_code').val();
        var chart_of_acc_id = $('#check_chart_of_acc_id').val();
        var gl_acc_nature_code = $('#check_gl_acc_nature_code').val();
        var gl_acc_nature = $('#check_gl_acc_nature').val();

        $.ajax({
            url: "{{url('/acc/glaccnature/check-duplicatedata')}}",
            method: "POST",
            data: {
                'company_code':company_code,
                'chart_of_acc_id':chart_of_acc_id,
                'gl_acc_nature_code':gl_acc_nature_code,
                'gl_acc_nature':gl_acc_nature,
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