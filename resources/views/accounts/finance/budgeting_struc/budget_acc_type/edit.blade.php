@extends('layout.finance_main')
@section('title','Edit Budget Account Type')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Budget Account Type</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('budgetaccounttype-list')}}">Budget Account Type List</a></li>
                <li class="breadcrumb-item">Edit Budget Account Type</li>

            </ol>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">

        @if (session()->has('success'))
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                    <use xlink:href="#check-circle-fill" />
                </svg>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('budgetaccounttype-update')}}">
                                @CSRF
                                <input type="hidden" name="id" value="{{ base64_encode($data->id) }}">
                                <div class="row">
                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label for="floatingSelect">Select Company :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $company_list=DB::table('acc_companies')->get();
                                                @endphp
                                                <select name="assign_company" id="check_company_code" class="form-control select2" required>
                                                <option value="" disabled selected>Select Company By Code and Name</option>
                                                @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}" @if ($data->assign_company==$item->company_code) selected @endif>{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach
                                                </select>
                                            </div>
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
                                            <label for="floatingSelect">Select Head Of Budget Account :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                $head_of_budget_acc_list=DB::table('acc_head_of_budget_accounts')->select('*')->where('assign_company',$data->assign_company)->where('status', 'Active')->get();
                                                @endphp
                                                <select name="head_budget_acc_code" id="check_head_budget_acc" class="form-control select2" required>
                                                <option value="" disabled selected>Select Head Of Budget
                                                    Account By Code or Name</option>
                                                @foreach ($head_of_budget_acc_list as $item)
                                                <option value="{{ $item->head_budget_acc_code }}" @if ($data->head_budget_acc_code==$item->head_budget_acc_code) selected @endif>{{ $item->head_budget_acc_code . ' (' . $item->head_budget_acc .')' }}</option>
                                                @endforeach
                                                </select>
                                            </div>
                                            <div class="text-danger" id="head_of_budget_acc_error" ></div>
                                            @if( $errors->first('head_budget_acc_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_budget_acc_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head Of Budget Account Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                     $get_head_of_budget_acc_title=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$data->head_budget_acc_code."'");
                                                        if ($get_head_of_budget_acc_title) {
                                                            $head_of_budget_acc_title=$get_head_of_budget_acc_title[0]->head_budget_acc;
                                                        } else {
                                                            $head_of_budget_acc_title = "";
                                                        }
                                                @endphp
                                               <input type="text" id="head_of_budget_acc_title" value="{{ $head_of_budget_acc_title }}" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Define Budget Account Type Code</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="check_budget_acc_type_code" name="budget_acc_type_code" value="{{ $data->budget_acc_type_code }}" class="form-control" disabled>
                                               {{-- @if( $errors->first('budget_acc_type_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('budget_acc_type_code') }}
                                                    </div>
                                                @endif --}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Define Head of Budget Account</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="check_budget_acc_type" name="budget_acc_type" class="form-control" value="{{ $data->budget_acc_type }}">
                                               @if( $errors->first('budget_acc_type') )
                                               <div class="text-danger">
                                                   {{ $errors->first('budget_acc_type') }}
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
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        new DataTable('#example');
    </script>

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
        var head_budget_acc = $('#check_head_budget_acc').val();
        var budget_acc_type_code = $('#check_budget_acc_type_code').val();
        var budget_acc_type = $('#check_budget_acc_type').val();
        $.ajax({
            url: "{{url('/acc/budgetaccounttype/get-companytitlebyid')}}",
            method: "POST",
            data: {
                'head_budget_acc':head_budget_acc,
                'company_code':company_code,
                'budget_acc_type_code':budget_acc_type_code,
                'budget_acc_type':budget_acc_type
            },
            success: function (data) {
                $('#company_title').val(data.response.company_title);
                $("#check_head_budget_acc").html(data.response.head_of_budget_acc_dropdown);
                $('#head_budget_acc_title').val('');
                // if(data.response.duplicate_error==1) {
                //     $('#duplicate_error').show();
                //     $('#submitBtn').attr('disabled',true);
                // }else{
                //     $('#duplicate_error').hide();
                //     $('#submitBtn').attr('disabled',false);
                // }
            }
        });
    })

    //Get Account title by id and check duplicate
    $("#check_head_budget_acc").change(function (e) {
     e.preventDefault();
     $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var head_budget_acc = $(this).val();
        var company_code = $('#check_company_code').val();
        var budget_acc_type_code = $('#check_budget_acc_type_code').val();
        var budget_acc_type = $('#check_budget_acc_type').val();
        $.ajax({
            url: "{{url('/acc/budgetaccounttype/get-accounttitlebyid')}}",
            method: "POST",
            data: {
                'head_budget_acc':head_budget_acc,
                'company_code':company_code,
                'budget_acc_type_code':budget_acc_type_code,
                'budget_acc_type':budget_acc_type,
            },
            success: function (data) {
                $('#head_budget_acc_title').val(data.response.head_budget_acc_title);
                // if(data.response.duplicate_error==1) {
                //     $('#duplicate_error').show();
                //     $('#submitBtn').attr('disabled',true);
                // }else{
                //     $('#duplicate_error').hide();
                //     $('#submitBtn').attr('disabled',false);
                // }
            }
        });
    })

    // $('#check_budget_acc_type_code').keyup(function (e) {
    //     checkduplicatedata();
    // });

    // $('#check_budget_acc_type').keyup(function (e) {
    //     checkduplicatedata();
    // });

    // function checkduplicatedata() {

    //          $.ajaxSetup({
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         }
    //     });
    //     var head_budget_acc = $('#check_head_budget_acc').val();
    //     var company_code = $('#check_company_code').val();
    //     var budget_acc_type_code = $('#check_budget_acc_type_code').val();
    //     var budget_acc_type = $('#check_budget_acc_type').val();
    //     $.ajax({
    //         url: "{{url('/acc/budgetaccounttype/check-duplicatedata')}}",
    //         method: "POST",
    //         data: {
    //             'head_budget_acc':head_budget_acc,
    //             'company_code':company_code,
    //             'budget_acc_type_code':budget_acc_type_code,
    //             'budget_acc_type':budget_acc_type,
    //         },
    //         success: function (data) {
    //             if(data.response.duplicate_error==1) {
    //                 $('#duplicate_error').show();
    //                 $('#submitBtn').attr('disabled',true);
    //             }else{
    //                 $('#duplicate_error').hide();
    //                 $('#submitBtn').attr('disabled',false);
    //             }
    //         }
    //     });
    // }

    $(".alert-success").delay(2000).slideUp(300);
</script>
@endsection
