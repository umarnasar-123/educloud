@extends('layout.finance_main')
@section('title','Assign No Range Vt Auto Voucher ID List')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Assign No Range Vt Auto Voucher ID</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('vt_assignnumberrange-list')}}">Assign No Range Vt Auto Voucher ID List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('vt_assignnumberrange-store')}}">
                                @CSRF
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
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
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
                                               <input type="text" id="company_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Voucher Code</label>
                                            <div class="input-group mb-3">
                                                <select name="voucher_code" id="check_voucher_code" class="form-control select2" required>
                                                <option value="">Select Voucher Type</option>
                                               
                                                </select>
                                            </div>
                                            <div class="text-danger" id="voucher_code_error" ></div>
                                            @if( $errors->first('voucher_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('voucher_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Voucher Type</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="voucher_type_title" id="voucher_type_title" class="form-control" disabled>
                                            </div>
                                            
                                        </div>
                                    </div>


                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Range From</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="range_from" id="check_range_from" class="form-control">
                                               @if( $errors->first('range_from') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('range_from') }}
                                                    </div>
                                                @endif
                                            </div>
                                            
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Range To</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="range_to" id="check_range_to" class="form-control">
                                               @if( $errors->first('range_to') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('range_to') }}
                                                    </div>
                                                @endif
                                            </div>
                                            
                                        </div>
                                    </div>


                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Financial Year Code</label>
                                            <div class="input-group mb-3">
                                                {{-- @php
                                                    $financial_year_list=DB::table('acc_financial_year')->where('status','Active')->get();
                                                @endphp                         --}}
                                                <select name="financial_year_code" id="check_financial_year_code" class="form-control select2" required>
                                                <option value="">Select Financial Year</option>
                                                {{-- @foreach ($financial_year_list as $item)
                                                <option value="{{ $item->financial_year_code }}">{{ $item->financial_year_code . ' (' . $item->financial_year .')' }}</option>
                                                @endforeach        --}}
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
                                               <input type="text" name="financial_year_title" id="financial_year_title" class="form-control" disabled>
                                            </div>
                                            
                                        </div>
                                    </div>

                                </div> <!-- Row -->

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                            </form>
                        </div>

                        <table id="example23"
                        class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                     <thead>
                        <tr>
                            <th>SNO</th>
                            <th>Company Code</th>
                            <th>Voucher Code</th>
                            <th>Range From</th>
                            <th>Range To</th>
                            <th>Financial Year</th>
                            <th>Created at</th>
                            <th>Status</th>

                        </tr>
                        </thead>
                        <tbody>

                        @foreach ( $data_list as $key => $data )
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{ $data->company_code }}</td>
                                <td>{{ $data->voucher_code }} ({{ $data->vt_name }})</td>
                                <td>{{ $data->range_from }}</td>
                                <td>{{ $data->range_to }}</td>
                                <td>{{$data->financial_year_code}} ({{ $data->financial_year }})</td>
                                <td>{{$data->created_at}}</td>
                                <td>{{ $data->status }}</td>
                            </tr>
                        @endforeach

                     </tbody>
                 </table>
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
            var financial_year_code = $('#check_financial_year_code').val();
            var voucher_code = $('#check_voucher_code').val();
            var company_code = $('#check_company_code').val();
            var range_from = $('#check_range_from').val();
            var range_to = $('#check_range_to').val();
            $.ajax({
                url: "{{url('/acc/vt/assignnumberrange/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'voucher_code':voucher_code,
                    'financial_year_code':financial_year_code,
                    'range_from':range_from,
                    'range_to':range_to,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
                    $("#check_financial_year_code").html(data.response.financial_year_dropdown);
                    $("#check_voucher_code").html(data.response.voucher_type_dropdown);
                    $('#financial_year_title').val('');
                    $('#voucher_type_title').val('');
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
            var voucher_code = $('#check_voucher_code').val();
            var company_code = $('#check_company_code').val();
            var range_from = $('#check_range_from').val();
            var range_to = $('#check_range_to').val();
            $.ajax({
                url: "{{url('/acc/vt/assignnumberrange/get-financialyeartitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'voucher_code':voucher_code,
                    'financial_year_code':financial_year_code,
                    'range_from':range_from,
                    'range_to':range_to,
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


        $("#check_voucher_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var financial_year_code = $('#check_financial_year_code').val();
            var voucher_code = $('#check_voucher_code').val();
            var company_code = $('#check_company_code').val();
            var range_from = $('#check_range_from').val();
            var range_to = $('#check_range_to').val();
            $.ajax({
                url: "{{url('/acc/vt/assignnumberrange/get-vouchertypetitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'voucher_code':voucher_code,
                    'financial_year_code':financial_year_code,
                    'range_from':range_from,
                    'range_to':range_to,
                },
                success: function (data) {
                    $('#voucher_type_title').val(data.response.voucher_title);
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



        $("#check_range_from").change(function (e) { 
         e.preventDefault();

            checkduplicatedata_forvt_assignnumberrange();
        });

         $("#check_range_to").change(function (e) { 
         e.preventDefault();
            checkduplicatedata_forvt_assignnumberrange();
        });

        function checkduplicatedata_forvt_assignnumberrange() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var financial_year_code = $('#check_financial_year_code').val();
            var voucher_code = $('#check_voucher_code').val();
            var company_code = $('#check_company_code').val();
            var range_from = $('#check_range_from').val();
            var range_to = $('#check_range_to').val();
            $.ajax({
                url: "{{url('/acc/vt/assignnumberrange/check-duplicatedata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'financial_year_code':financial_year_code,
                    'voucher_code':voucher_code,
                    'range_from':range_from,
                    'range_to':range_to,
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