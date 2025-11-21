@extends('layout.finance_main')
@section('title','Edit Financial Year Month Range ')

@section('main')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
    /* Set the width of the date picker */
    div#ui-datepicker-div {
    width: 350px;
}
</style>
<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Financial Year Month Range </h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('month_range_financial_year-list')}}">Financial Year Month Range List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('month_range_financial_year-update')}}" autocomplete="off">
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
                                                <select name="company_code" id="check_company_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}" @if ($data->company_code==$item->company_code) selected @endif>{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('company_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('company_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Company Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                     $get_company_title=DB::select("select * from acc_companies where company_code='".$data->company_code."'");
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
                                            <label>Financial Year Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $financial_year_list=DB::table('acc_financial_year')->where('company_code',$data->company_code)->where('status','Active')->get();
                                                @endphp                        
                                                <select name="financial_year_code" id="check_financial_year_code" class="form-control select2" required>
                                                <option value="">Select Financial Year</option>
                                                @foreach ($financial_year_list as $item)
                                                <option value="{{ $item->financial_year_code }}" @if ($data->financial_year_code==$item->financial_year_code) selected @endif>{{ $item->financial_year_code . ' (' . $item->financial_year .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="financial_year_error" ></div>
                                            @if( $errors->first('financial_year_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('financial_year_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Financial Year</label>
                                            <div class="input-group mb-3">
                                                @php
                                                     $get_financial_year_title=DB::select("select * from acc_financial_year where financial_year_code='".$data->financial_year_code."'");
                                                    if ($get_financial_year_title) {
                                                            $financial_year_title=$get_financial_year_title[0]->financial_year;
                                                        } else {
                                                        $financial_year_title="";
                                                        }
                                                @endphp
                                               <input type="text" name="financial_year_title" id="financial_year_title" class="form-control" value="{{ $financial_year_title }}" disabled>
                                            </div>
                                            
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Month Range From</label>
                                            <div class="input-group mb-3">
                                               <input type="date" name="month_range_from" id="check_month_range_from" class="form-control" value="{{ $data->month_range_from }}">
                                               @if( $errors->first('month_range_from') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('month_range_from') }}
                                                    </div>
                                                @endif
                                            </div>
                                            
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Month Range To</label>
                                            <div class="input-group mb-3">
                                               <input type="date" name="month_range_to" id="check_month_range_to" class="form-control" value="{{ $data->month_range_to }}">
                                               @if( $errors->first('month_range_to') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('month_range_to') }}
                                                    </div>
                                                @endif
                                            </div>
                                            
                                        </div>
                                    </div> --}}
                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Month Range From</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="month_range_from" id="check_month_range_from" class="form-control date-input" value="{{ $data->month_range_from }}">
                                               <div class="input-group-append">
                                                <span class="input-group-text" id="calendar-icon2"><i class="fas fa-calendar"></i></span>
                                            </div>
                                               @if( $errors->first('month_range_from') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('month_range_from') }}
                                                    </div>
                                                @endif
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Month Range To</label>
                                            <div class="input-group mb-3">
                                                <input type="text" name="month_range_to" id="check_month_range_to" class="form-control date-input" value="{{ $data->month_range_to }}">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="calendar-icon"><i class="fas fa-calendar"></i></span>
                                                </div>
                                            </div>
                                    
                                            @if($errors->first('month_range_to'))
                                                <div class="text-danger">
                                                    {{ $errors->first('month_range_to') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-1">
                                        <div class="form-group" id="">
                                            <label>Status</label>
                                            <input type="checkbox" class="form-control" id="status" name="status" value="Active" @if ($data->status=="Active") checked @endif>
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


<!-- Include jQuery UI -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    $(document).ready(function () {
        // Initialize the date picker
        $("#check_month_range_to").datepicker({
            dateFormat: "d-M-y",
            changeMonth: true, // Allow month selection
            changeYear: true,  // Allow year selection
        });

        // Trigger the date picker on icon click
        $("#calendar-icon").click(function () {
            $("#check_month_range_to").datepicker("show");
        });


        // Initialize the date picker
        $("#check_month_range_from").datepicker({
            dateFormat: "d-M-y",
            changeMonth: true, // Allow month selection
            changeYear: true,  // Allow year selection
        });

        // Trigger the date picker on icon click
        $("#calendar-icon2").click(function () {
            $("#check_month_range_from").datepicker("show");
        });
    });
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
            var financial_year_code = $('#check_financial_year_code').val();
            var company_code = $('#check_company_code').val();
            var month_range_from = $('#check_month_range_from').val();
            var month_range_to = $('#check_month_range_to').val();
            $.ajax({
                url: "{{url('/acc/financialyear/monthrange/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'financial_year_code':financial_year_code,
                    'month_range_from':month_range_from,
                    'month_range_to':month_range_to,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
                    $("#check_financial_year_code").html(data.response.financial_year_dropdown);
                    $('#financial_year_title').val('');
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

        $("#check_financial_year_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var financial_year_code = $('#check_financial_year_code').val();
            var company_code = $('#check_company_code').val();
            var month_range_from = $('#check_month_range_from').val();
            var month_range_to = $('#check_month_range_to').val();
            $.ajax({
                url: "{{url('/acc/financialyear/monthrange/get-financialyeartitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'financial_year_code':financial_year_code,
                    'month_range_from':month_range_from,
                    'month_range_to':month_range_to,
                },
                success: function (data) {
                    $('#financial_year_title').val(data.response.financial_year_title);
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



        $("#check_month_range_from").change(function (e) { 
         e.preventDefault();

            checkduplicatedata_formonth_range_financial_year();
        });

         $("#check_month_range_to").change(function (e) { 
         e.preventDefault();
            checkduplicatedata_formonth_range_financial_year();
        });

        function checkduplicatedata_formonth_range_financial_year() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var financial_year_code = $('#check_financial_year_code').val();
            var company_code = $('#check_company_code').val();
            var month_range_from = $('#check_month_range_from').val();
            var month_range_to = $('#check_month_range_to').val();
            $.ajax({
                url: "{{url('/acc/financialyear/monthrange/check-duplicatedata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'financial_year_code':financial_year_code,
                    'month_range_from':month_range_from,
                    'month_range_to':month_range_to,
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