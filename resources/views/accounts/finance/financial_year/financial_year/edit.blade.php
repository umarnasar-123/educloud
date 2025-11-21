@extends('layout.finance_main')
@section('title','Edit Financial Year')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Financial Year</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('financial_year-list')}}">Financial Year List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('financial_year-update')}}">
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
                                               <input type="text" name="financial_year_code" id="check_financial_year_code" value="{{ $data->financial_year_code }}" class="form-control" required>
                                            </div>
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
                                               <input type="text" name="financial_year" id="check_financial_year" class="form-control" value="{{ $data->financial_year }}" required>
                                            </div>
                                            @if( $errors->first('financial_year') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('financial_year') }}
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
            var financial_year = $('#check_financial_year').val();
            var financial_year_code = $('#check_financial_year_code').val();
            var company_code = $('#check_company_code').val();
            $.ajax({
                url: "{{url('/acc/financialyear/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'financial_year_code':financial_year_code,
                    'financial_year':financial_year
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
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


        $('#check_financial_year_code').keyup(function (e) { 
            checkduplicatedata_forfinancial_year();
        });

        $('#check_financial_year').keyup(function (e) { 
            checkduplicatedata_forfinancial_year();
        });

        function checkduplicatedata_forfinancial_year() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var financial_year = $('#check_financial_year').val();
            var financial_year_code = $('#check_financial_year_code').val();
            var company_code = $('#check_company_code').val();
            $.ajax({
                url: "{{url('/acc/financialyear/check-duplicatedata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'financial_year_code':financial_year_code,
                    'financial_year':financial_year,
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