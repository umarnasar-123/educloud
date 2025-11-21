@extends('layout.finance_main')
@section('title','Edit Assign Particulars to Report Class')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Assign Particulars to Report Class</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('assignparticularstoreportclass-list')}}">Edit Assign Particulars to Report Class List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('assignparticularstoreportclass-update')}}">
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
                                            <label>Select Report Class Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                  $get_reportclass_by_companycode = DB::table('acc_report_class')->select('*')->where('assign_company',$data->company)->get();
                                                @endphp                        
                                                <select name="report_class" id="check_report_class" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($get_reportclass_by_companycode as $item)
                                                <option value="{{ $item->define_class_code }}" @if ($data->report_class==$item->define_class_code) selected @endif>{{ $item->define_class_code . ' (' . $item->define_class .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="report_class_error" ></div>
                                            @if( $errors->first('report_class') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('report_class') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Report Class</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $get_reportclass_title=DB::select("select * from acc_report_class where define_class_code='".$data->report_class."'");
                                                    if ($get_reportclass_title) {
                                                        $reportclass_title=$get_reportclass_title[0]->define_class;
                                                    } else {
                                                        $reportclass_title="";
                                                    }
                                                @endphp
                                               <input type="text" id="report_class_show" class="form-control" value="{{ $reportclass_title }}" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Assign Particulars</label>
                                            <div class="input-group mb-3">
                                               <input type="text" name="assign_particulars" id="check_assign_particulars" value="{{ $data->assign_particulars }}" class="form-control" required>
                                            </div>
                                        </div>
                                    </div> --}}
                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Assign Particulars Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    // $assign_particulars_list=DB::table('acc_particulars_for_report_class')->where('status','Active')->get();
                                                    $get_Particulars_by_companycode = DB::table('acc_particulars_for_report_class')->select('*')->where('company',$data->company)->get();

                                                @endphp                        
                                                <select name="assign_particulars" id="check_assign_particulars" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($get_Particulars_by_companycode as $item)
                                                <option value="{{ $item->particulars_code }}" @if ($data->assign_particulars==$item->particulars_code) selected @endif>{{ $item->particulars_code . ' (' . $item->particulars_class .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="assign_particulars_error" ></div>
                                            @if( $errors->first('assign_particulars') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('assign_particulars') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Assign Particulars</label>
                                            <div class="input-group mb-3">
                                                @php
                                                $get_assignparticulars_title=DB::select("select * from acc_particulars_for_report_class where particulars_code='".$data->assign_particulars."'");
                                                if ($get_assignparticulars_title) {
                                                    $assignparticulars_title=$get_assignparticulars_title[0]->particulars_class;
                                                } else {
                                                    $assignparticulars_title="";
                                                }
                                            @endphp
                                           <input type="text" id="assign_particulars_show" class="form-control" value="{{ $assignparticulars_title }}" disabled>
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
            var report_class = $('#check_report_class').val();
            var assign_particulars = $('#check_assign_particulars').val();
            $.ajax({
                url: "{{url('/acc/assignparticularstoreportclass/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'report_class':report_class,
                    'assign_particulars':assign_particulars,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
                    $("#check_report_class").html(data.response.reportclass_dropdown);
                    $('#report_class_show').val('');
                    $("#check_assign_particulars").html(data.response.particulars_dropdown);
                    $('#assign_particulars_show').val('');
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
        $("#check_report_class").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var report_class = $(this).val();
            var company_code = $('#check_company_code').val();
            var assign_particulars = $('#check_assign_particulars').val();
            $.ajax({
                url: "{{url('/acc/assignparticularstoreportclass/get-reportclassdata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'report_class':report_class,
                    'assign_particulars':assign_particulars,
                },
                success: function (data) {
                    $('#report_class_show').val(data.response.reportclass_title);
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

        //NEW CHANGES
        //Get Assign Particulars by id and check duplicate
        $("#check_assign_particulars").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var report_class = $('#check_report_class').val();
            var company_code = $('#check_company_code').val();
            var assign_particulars = $('#check_assign_particulars').val();
            $.ajax({
                url: "{{url('/acc/assignparticularstoreportclass/get-asignparticularsdata')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'report_class':report_class,
                    'assign_particulars':assign_particulars,
                },
                success: function (data) {
                    $('#assign_particulars_show').val(data.response.assignparticulars_title);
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
        //NEW CHANGES
            
        $(".alert-success").delay(2000).slideUp(300);

    </script>
@endsection