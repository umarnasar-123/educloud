@extends('layout.finance_main')
@section('title','Create Group Of Items')

@section('main')

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">Create Group Of Items</h4>
    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{route('groupofitems-list')}}">Group Of Items List</a></li>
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

        @if (session()->has('errors_show'))
        <div class="alert alert-danger">
            {{ session()->get('errors_show') }}
        </div>
        @endif

        @if (session()->has('errors_show2'))
        <div class="alert alert-danger">
            {{ session()->get('errors_show2') }}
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
                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('groupofitems-store')}}">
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
                                            <label>Select Head Of Item Code</label>
                                            <div class="input-group mb-3">
                                                <select name="head_of_item_code" id="check_head_of_item_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                {{-- @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach --}}
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('head_of_item_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('head_of_item_code') }}
                                                    </div>
                                                @endif
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Head Of Item</label>
                                            <div class="input-group mb-3">
                                               <input type="text" id="head_of_item_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Select Head Of Item Type Code</label>
                                            <div class="input-group mb-3">
                                                <select name="head_of_item_type_code" id="check_head_of_item_type_code" class="form-control select2" required>
                                                <option value="">Select</option>
                                                {{-- @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}">{{ $item->company_code . ' (' . $item->company_name .')' }}</option>
                                                @endforeach --}}
                                                </select>
                                            </div>
                                            <div class="text-danger" id="company_code_error" ></div>
                                            @if( $errors->first('head_of_item_type_code'))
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
                                               <input type="text" id="head_of_item_type_title" class="form-control" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Group Of Items Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_group_of_item_code" name="group_of_item_code" placeholder="Group Of Items Code It will be created auto" disabled>
                                            </div>
                                            {{-- @if( $errors->first('group_of_item_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('group_of_item_code') }}
                                                    </div>
                                            @endif --}}
                                        </div>
                                    </div>

                                    <div class="col-md-5" >
                                        <div class="form-group" id="">
                                            <label>Group Of Items</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="check_group_of_item" name="group_of_item" placeholder="Group Of Items" required>
                                            </div>
                                            <div class="text-danger" id="acc_title_error" ></div>
                                            @if( $errors->first('group_of_item') )
                                                    <div class="text-danger">
                                                        {{ $errors->first('group_of_item') }}
                                                    </div>
                                            @endif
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
                            <th>Head Of Items</th>
                            <th>Head Of Items Type</th>
                            <th>Group Of Items Code</th>
                            <th>Group Of Items</th>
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
                                <td>{{$row->head_of_item_code}} ({{$row->head_of_item}})</td>
                                <td>{{$row->head_of_item_type_code}} ({{$row->head_of_item_type}})</td>
                                <td>{{$row->group_of_item_code}}</td>
                                <td>{{$row->group_of_item}}</td>
                                <td>{{$row->created_at}}</td>
                                <td>{{ $row->status }}</td>
                                {{-- <td><a href="{{route('groupofitems-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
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
            var company_code = $('#check_company_code').val();
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            // var group_of_item_code = $('#check_group_of_item_code').val();
            var group_of_item = $('#check_group_of_item').val();
            $.ajax({
                url: "{{url('/acc/payable/groupofitems/get-companytitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    // 'group_of_item_code':group_of_item_code,
                    'group_of_item':group_of_item,
                },
                success: function (data) {
                $('#company_title').val(data.response.company_title);
                $('#head_of_item_title').val('');
                $("#check_head_of_item_code").html(data.response.head_of_item_dropdown);
                $("#check_head_of_item_type_code").html(data.response.head_of_item_type_dropdown);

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
            var company_code = $('#check_company_code').val();
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            // var group_of_item_code = $('#check_group_of_item_code').val();
            var group_of_item = $('#check_group_of_item').val();
            $.ajax({
                url: "{{url('/acc/payable/groupofitems/get-headofitemtitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    // 'group_of_item_code':group_of_item_code,
                    'group_of_item':group_of_item,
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

        //Get Head of Item Type title by id and check duplicate
        $("#check_head_of_item_type_code").change(function (e) { 
         e.preventDefault();
         $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            // var group_of_item_code = $('#check_group_of_item_code').val();
            var group_of_item = $('#check_group_of_item').val();
            $.ajax({
                url: "{{url('/acc/payable/groupofitems/get-headofitemtypetitlebyid')}}",
                method: "POST",
                data: {
                    'company_code':company_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    // 'group_of_item_code':group_of_item_code,
                    'group_of_item':group_of_item,
                },
                success: function (data) {
                $('#head_of_item_type_title').val(data.response.head_of_item_type_title);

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
    // $("#check_group_of_item_code").on("keyup",function (){
    //     checkduplicatedata();
    // })

    //Check Head Chart of Account Title
    $("#check_group_of_item").on("keyup",function (){
        checkduplicatedata();
    })
    
    function checkduplicatedata(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
            var company_code = $('#check_company_code').val();
            var head_of_item_code = $('#check_head_of_item_code').val();
            var head_of_item_type_code = $('#check_head_of_item_type_code').val();
            // var group_of_item_code = $('#check_group_of_item_code').val();
            var group_of_item = $('#check_group_of_item').val();
        $.ajax({
            url: "{{url('/acc/payable/groupofitems/check-groupofitemsdata')}}",
            method: "POST",
            data: {
                    'company_code':company_code,
                    'head_of_item_code':head_of_item_code,
                    'head_of_item_type_code':head_of_item_type_code,
                    // 'group_of_item_code':group_of_item_code,
                    'group_of_item':group_of_item,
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