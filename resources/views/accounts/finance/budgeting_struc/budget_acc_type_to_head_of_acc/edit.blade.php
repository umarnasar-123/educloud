@extends('layout.finance_main')
@section('title','Edit Budget Account Type To Head Of Account, Report Head & Class')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Budget Account Type To Head Of Account, Report Head & Class</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('budgetaccounttypetoheadofaccount-list')}}">Budget Acc Type To Head Of Acc List</a></li>
                <li class="breadcrumb-item">Edit Budget Acc Type To Head Of Acc</li>

            </ol>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">

        @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session()->get('success') }}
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('budgetaccounttypetoheadofaccount-update')}}">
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
                                                <select name="assign_company" id="check_company_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($company_list as $item)
                                                        <option value="{{ $item->company_code }}" @if ($data->assign_company==$item->company_code) selected @endif>
                                                            {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('assign_company'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_company') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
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


                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Budget Head of Account Code :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $headofacc_list = DB::table('acc_head_of_budget_accounts')->where('assign_company',$data->assign_company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="head_budget_acc_code" id="check_assign_head_acc"
                                                    class="form-control select2" required>
                                                    <option value=""  disabled selected>Select</option>
                                                    @foreach ($headofacc_list as $item)
                                                        <option value="{{ $item->head_budget_acc_code }}" @if ($data->head_budget_acc_code==$item->head_budget_acc_code) selected @endif>
                                                            {{ $item->head_budget_acc_code . ' (' . $item->head_budget_acc . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('head_budget_acc_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_budget_acc_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Budget Head of Account Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $get_headofacc_title=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$data->head_budget_acc_code."'");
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
                                                    $headofacc_list = DB::table('acc_budget_account_type')->where('assign_company',$data->assign_company)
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
        var assign_company = $(this).val();
        var head_budget_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        $.ajax({
            url: "{{ url('/acc/budgetaccounttypetoheadofaccount/get-companytitlebyid') }}",
            method: "POST",
            data: {
                'assign_company': assign_company,
                 'head_budget_acc_code': head_budget_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
            },
            success: function(data) {
                $('#company_title').val(data.response.company_title);
                $('#head_of_acc_title').val('');
                $('#head_acc_type_title').val('');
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
        var assign_company = $('#check_company_code').val();
        var head_budget_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();

        $.ajax({
            url: "{{ url('/acc/budgetaccounttypetoheadofaccount/get-budgetheaddatabyid') }}",
            method: "POST",
            data: {
                'assign_company': assign_company,
                 'head_budget_acc_code': head_budget_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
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
        var assign_company = $('#check_company_code').val();
        var head_budget_acc_code = $('#check_assign_head_acc').val();
        var budget_acc_type_code = $('#check_head_acc_type').val();
        $.ajax({
            url: "{{ url('/acc/budgetaccounttypetoheadofaccount/get-budgetacctypedatabyid') }}",
            method: "POST",
            data: {
                'assign_company': assign_company,
                 'head_budget_acc_code': head_budget_acc_code,
                 'budget_acc_type_code': budget_acc_type_code,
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

function checkduplicatedata() {

$.ajaxSetup({
headers: {
   'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
}
});
var assign_company = $('#check_company_code').val();
var head_budget_acc_code = $('#check_assign_head_acc').val();
var budget_acc_type_code = $('#check_head_acc_type').val();
$.ajax({
url: "{{url('/acc/budgetaccounttypetoheadofaccount/check-duplicatedata')}}",
method: "POST",
data: {
   'assign_company': assign_company,
    'head_budget_acc_code': head_budget_acc_code,
    'budget_acc_type_code': budget_acc_type_code,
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
