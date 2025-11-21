@extends('layout.finance_main')
@section('title','Edit Head Of Budget Account')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Head Of Budget Account</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('headofbudgetingaccount-list')}}">Head Of Account Budget List</a></li>
                <li class="breadcrumb-item">Edit Head Of Budget Accounts</li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('headofbudgetingaccount-update')}}">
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
                                            <label>Define Head of Budget Account Code</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="check_head_budget_acc_code" name="head_budget_acc_code" value="{{ $data->head_budget_acc_code }}" class="form-control" disabled>
                                            </div>
                                        </div>
                                        {{-- @if( $errors->first('head_budget_acc_code') )
                                                 <div class="text-danger">
                                                     {{ $errors->first('head_budget_acc_code') }}
                                                 </div>
                                             @endif --}}
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Define Head of Budget Account</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="check_head_budget_acc" name="head_budget_acc" class="form-control" value="{{ $data->head_budget_acc }}">
                                            </div>
                                        </div>
                                        @if( $errors->first('head_budget_acc') )
                                        <div class="text-danger">
                                            {{ $errors->first('head_budget_acc') }}
                                        </div>
                                        @endif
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
    new DataTable('#example');</script>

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
            var head_budget_acc_code = $('#check_head_budget_acc_code').val();
            var head_budget_acc = $('#check_head_budget_acc').val();
            $.ajax({
                url: "{{url('/acc/headofbudgetingaccount/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'head_budget_acc_code':head_budget_acc_code,
                    'head_budget_acc':head_budget_acc,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);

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


        // $('#check_head_budget_acc_code').keyup(function (e) {
        //     checkduplicatedata();
        // });

        // $('#check_head_budget_acc').keyup(function (e) {
        //     checkduplicatedata();
        // });

        // function checkduplicatedata() {

        //          $.ajaxSetup({
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         }
        //     });
        //     var company_code = $('#check_company_code').val();
        //     var head_budget_acc_code = $('#check_head_budget_acc_code').val();
        //     var head_budget_acc = $('#check_head_budget_acc').val();
        //     $.ajax({
        //         url: "{{url('/acc/headofbudgetingaccount/check-duplicatedata')}}",
        //         method: "POST",
        //         data: {
        //             'company_code':company_code,
        //             'head_budget_acc_code':head_budget_acc_code,
        //             'head_budget_acc':head_budget_acc,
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
