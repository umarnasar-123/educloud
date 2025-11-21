@extends('layout.finance_main')
@section('title','Edit Report Class')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Report Class</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('reportclass-list')}}">Report Class List</a></li>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('reportclass-update')}}">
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
                                            <label>Select Head Title Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                $get_headtitle_by_companycode = DB::table('acc_report_head_title')->select('*')->where('assign_company',$data->assign_company)->get();
                                                @endphp                        
                                                <select name="assign_head_title" id="check_assign_head_title" class="form-control select2" required>
                                                <option value="">Select</option>
                                                @foreach ($get_headtitle_by_companycode as $item)
                                                <option value="{{ $item->define_head_title_code }}" @if ($data->assign_head_title==$item->define_head_title_code) selected @endif>{{ $item->define_head_title_code . ' (' . $item->define_head_title .')' }}</option>
                                                @endforeach       
                                                </select>
                                            </div>
                                            <div class="text-danger" id="assign_head_title_error" ></div>
                                            @if( $errors->first('assign_head_title') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('assign_head_title') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head Title</label>
                                            <div class="input-group mb-3">
                                                @php
                                                $get_reporthead_title=DB::select("select * from acc_report_head_title where define_head_title_code='".$data->assign_head_title."'");
                                                if ($get_reporthead_title) {
                                                $reporthead_title=$get_reporthead_title[0]->define_head_title;
                                                } else {
                                                    $reporthead_title="";
                                                }
                                           @endphp
                                               <input type="text" id="assign_head_title_show" class="form-control" value="{{ $reporthead_title }}" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Define Class Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_define_class_code" name="define_class_code" value="{{ $data->define_class_code }}" placeholder="Define Class Code" required>
                                            </div>
                                            <div class="text-danger" id="acc_title_error" ></div>
                                            @if( $errors->first('define_class_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('define_class_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Define Class</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_define_class" name="define_class" placeholder="Define Class" value="{{ $data->define_class }}" required>
                                            </div>
                                            <div class="text-danger" id="acc_title_error" ></div>
                                            @if( $errors->first('define_class') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('define_class') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="summarized_or_annexure_report" id="inlineRadio1" value="summarized" @if ($data->summarized_or_annexure_report=="SUMMARIZED") checked @endif>
                                                <label class="form-check-label" for="inlineRadio1">Summarized Report</label>
                                              </div>
                                              <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="summarized_or_annexure_report" id="inlineRadio2" value="annexure" @if ($data->summarized_or_annexure_report=="ANNEXURE") checked @endif>
                                                <label class="form-check-label" for="inlineRadio2">Annexure Report</label>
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
            var assign_head_title = $('#check_assign_head_title').val();
            var define_class_code = $('#check_define_class_code').val();
            var define_class = $('#check_define_class').val();
            var summarized_or_annexure_report= $('input[name="summarized_or_annexure_report"]:checked').val();
            $.ajax({
                url: "{{url('/acc/reportclass/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'assign_head_title':assign_head_title,
                    'define_class_code':define_class_code,
                    'define_class':define_class,
                    'summarized_or_annexure_report':summarized_or_annexure_report,
                },
                success: function (data) {
                    $('#company_title').val(data.response.company_title);
                    $("#check_assign_head_title").html(data.response.headtitle_dropdown);
                    $('#assign_head_title_show').val('');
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

        //Get Report Head Title (title) by code and check duplicate
   
        $("#check_assign_head_title").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var assign_head_title = $(this).val();
            var company_code = $('#check_company_code').val();
            var define_class_code = $('#check_define_class_code').val();
            var define_class = $('#check_define_class').val();
            var summarized_or_annexure_report= $('input[name="summarized_or_annexure_report"]:checked').val();
            $.ajax({
                url: "{{url('/acc/reportclass/get-reportheadtitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'assign_head_title':assign_head_title,
                    'define_class_code':define_class_code,
                    'define_class':define_class,
                    'summarized_or_annexure_report':summarized_or_annexure_report,
                },
                success: function (data) {
                    $('#assign_head_title_show').val(data.response.reporthead_title);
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

    </script>

<script>
    //Check Head Chart of Account ID
    $("#check_define_class_code").on("keyup",function (){
        checkreportheaddefine_class_code();
    })

    //Check Head Chart of Account Title
    $("#check_define_class").on("keyup",function (){
        checkreportheaddefine_class_code();
    })

    // Radio Button Check Duplicate 
    $('input[type=radio][name=summarized_or_annexure_report]').change(function() {
        checkreportheaddefine_class_code();
    });
    
    function checkreportheaddefine_class_code(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var assign_head_title = $('#check_assign_head_title').val();
        var company_code = $('#check_company_code').val();
        var define_class_code = $('#check_define_class_code').val();
        var define_class = $('#check_define_class').val();
        var summarized_or_annexure_report= $('input[name="summarized_or_annexure_report"]:checked').val();
        $.ajax({
            url: "{{url('/acc/reportclass/check-reportclassdata')}}",
            method: "POST",
            data: {
                    'company_code':company_code,
                    'assign_head_title':assign_head_title,
                    'define_class_code':define_class_code,
                    'summarized_or_annexure_report':summarized_or_annexure_report,
                    'define_class':define_class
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