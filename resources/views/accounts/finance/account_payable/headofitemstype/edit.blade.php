@extends('layout.finance_main')
@section('title','Edit Head Of Item Type')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Edit Head Of Item Type</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('headofitemstype-list')}}">Head Of Item Type List</a></li>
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

        <div class="card">

            <div class="card-body p-b-0">
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active"  role="tabpanel">
                        <div class="p-20">
                            <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                Duplicate Data!
                            </div>
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('headofitemstype-update')}}">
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

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Select Head Of Item Code :</label>
                                            <div class="input-group mb-3">
                                                @php
                                                    $headofitem_list = DB::table('acc_head_of_items')->where('assign_company',$data->assign_company)
                                                        ->where('status', 'Active')
                                                        ->get();
                                                @endphp
                                                <select name="head_of_item_code" id="check_head_of_item_code"
                                                    class="form-control select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @foreach ($headofitem_list as $item)
                                                        <option value="{{ $item->head_of_item_code }}" @if ($data->head_of_item_code==$item->head_of_item_code) selected @endif>
                                                            {{ $item->head_of_item_code . ' (' . $item->head_of_item . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->first('head_of_item_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_of_item_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group" id="">
                                            <label>Head Of Item</label>
                                            <div class="input-group mb-3">
                                                @php
                                                     $get_headofitem_title=DB::select("select * from acc_head_of_items where head_of_item_code='".$data->head_of_item_code."'");
                                                    if ($get_headofitem_title) {
                                                        $headofitem_title=$get_headofitem_title[0]->head_of_item;
                                                    } else {
                                                        $headofitem_title="";
                                                    }
                                                @endphp
                                                <input type="text" id="head_of_item_title" class="form-control" value="{{ $headofitem_title }}"
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head Of Item Type Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_head_of_item_type_code" name="head_of_item_type_code" value="{{ $data->head_of_item_type_code }}"  placeholder="Head Of Item Type Code">
                                            </div>
                                            
                                            @if($errors->first('head_of_item_type_code') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_item_type_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head Of Item Type</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_head_of_item_type" name="head_of_item_type" placeholder="Head Of Item Type" value="{{ $data->head_of_item_type }}" required>
                                            </div>
                                            <div class="text-danger" id="acc_title_error" ></div>
                                            @if( $errors->first('head_of_item_type') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_item_type') }}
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
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            var head_of_item_type = $('#check_head_of_item_type').val();
            var company_code = $('#check_company_code').val();
            $.ajax({
                url: "{{url('/acc/payable/headofitemstype/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    'head_of_item_type':head_of_item_type,
                },
                success: function (data) {
                $('#company_title').val(data.response.company_title);
                $('#head_of_item_title').val('');
                $("#check_head_of_item_code").html(data.response.head_of_item_dropdown);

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

        //Get Head of Item title by id and check duplicate
        $("#check_head_of_item_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            var head_of_item_type = $('#check_head_of_item_type').val();
            var company_code = $('#check_company_code').val();
            $.ajax({
                url: "{{url('/acc/payable/headofitemstype/get-headofitemtitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    'head_of_item_type':head_of_item_type,
                },
                success: function (data) {
                $('#head_of_item_title').val(data.response.head_of_item_title);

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

    //Check data
    $("#check_head_of_item_type_code").on("keyup",function (){
        checkduplicatedata(edit_request=1);
    })

    //Check data
    $("#check_head_of_item_type").on("keyup",function (){
        checkduplicatedata(edit_request=0);
    })
    
    function checkduplicatedata(edit_request){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var edit_request = edit_request;
        var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            var head_of_item_type = $('#check_head_of_item_type').val();
            var company_code = $('#check_company_code').val();
        $.ajax({
            url: "{{url('/acc/payable/headofitemstype/check-headofitemstypedata')}}",
            method: "POST",
            data: {
                'edit_request':edit_request,
                'company_code':company_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    'head_of_item_type':head_of_item_type,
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