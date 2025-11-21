@extends('layout.finance_main')
@section('title','Create Report Class')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Create Report Class</h4>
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('reportclass-store')}}">
                                @CSRF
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
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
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
                                               <input type="text" id="company_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Head Title Code</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $report_head_title_list=DB::table('acc_report_head_title')->where('status','Active')->get();
                                                @endphp                        
                                                <select name="assign_head_title" id="check_assign_head_title" class="form-control select2" required>
                                                <option value="">Select</option>
                                                {{-- @foreach ($report_head_title_list as $item)
                                                <option value="{{ $item->define_head_title_code }}">{{ $item->define_head_title_code . ' (' . $item->define_head_title .')' }}</option>
                                                @endforeach --}}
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
                                               <input type="text" id="assign_head_title_show" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Define Class Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_define_class_code" name="define_class_code" placeholder="Define Class Code" required>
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
                                                <input type="text" class="form-control" id="check_define_class" name="define_class" placeholder="Define Class" required>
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
                                                <input class="form-check-input" type="radio" name="summarized_or_annexure_report" id="inlineRadio1" checked value="summarized">
                                                <label class="form-check-label" for="inlineRadio1">Summarized Report</label>
                                              </div>
                                              <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="summarized_or_annexure_report" id="inlineRadio2" value="annexure">
                                                <label class="form-check-label" for="inlineRadio2">Annexure Report</label>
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
                            <th>Assign Company</th>
                            <th>Assign Head Title</th>
                            <th>Define Class Code</th>
                            <th>Define Class</th>
                            <th>Created at</th>
                            <th>Status</th>
                            {{-- <th>Edit</th> --}}

                        </tr>
                        </thead>
                        <tbody>

                        @foreach ( $data_list as $key => $row )
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$row->assign_company}}</td>
                                <td>{{$row->assign_head_title}}</td>
                                <td>{{$row->define_class_code}}</td>
                                <td>{{$row->define_class}}</td>
                                <td>{{$row->created_at}}</td>
                                <td>{{ $row->status }}</td>
                                {{-- <td><a href="{{route('reportclass-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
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

        //Get Account title by id and check duplicate
        // $("#check_chart_of_acc_id").change(function (e) { 
        //  e.preventDefault();
        //  $.ajaxSetup({
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         }
        //     });
        //     var account_id = $(this).val();
        //     var company_code = $('#check_company_code').val();
        //     $.ajax({
        //         url: "{{url('/acc/assigntocompany/get-accounttitlebyid')}}",
        //         method: "POST",
        //         data: {
        //             'account_id':account_id,
        //             'company_code':company_code
        //         },
        //         success: function (data) {
        //             $('#chart_of_acc_title').val(data.response.acc_title);
        //             if(data.response.duplicate_error==1) {
        //                 $('#duplicate_error').show();
        //                 $('#submitBtn').attr('disabled',true);
        //             }else{
        //                 $('#duplicate_error').hide();
        //                 $('#submitBtn').attr('disabled',false);
        //             }
        //         }
        //     });
        // })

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
                // if(data.response.errortitle==200){
                //     $('#acc_title_error').html('Duplicate data');
                //     $('#submitBtn').attr('disabled',true);
                // }
                // if(data.response.errortitle==201){
                //     $('#acc_title_error').html('');
                //     $('#submitBtn').attr('disabled',false);
                // }
                // if(data.response.errorid==200){
                //     $('#acc_id_error').html('Duplicate data');
                //     $('#submitBtn').attr('disabled',true);
                // }
                // if(data.response.errorid==201){
                //     $('#acc_id_error').html('');
                //     $('#submitBtn').attr('disabled',false);
                // }

                // if(data.response.errorid==200 || data.response.errortitle==200) {
                //     $('#submitBtn').attr('disabled',true);
                // }
                
            }
        });
    }

    $(".alert-success").delay(2000).slideUp(300);
</script>
@endsection